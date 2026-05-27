<?php

namespace App\Services;

use App\Models\Agent;
use App\Models\InternalLog;
use App\Models\LabSession;
use App\Models\PublicMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroupDynamicsService
{
    // Score modifiers
    private const FATIGUE_PENALTY      = 40;  // subtracted from the agent who just spoke
    private const SILENCE_BONUS        = 10;  // added for each round an agent has not spoken (up to 2 rounds)
    private const SILENCE_BONUS_ROUNDS = 2;   // how many silent rounds before bonus kicks in
    private const LOW_URGENCY_THRESHOLD = 20;
    private const CONSECUTIVE_LOW_ROUNDS_TO_END = 2;

    private string $apiKey;
    private string $model;
    private string $apiUrl = 'https://api.anthropic.com/v1/messages';

    // Fallback profiles used by the CLI command when no custom agents are configured.
    // The web UI always loads agents from the agent_templates table instead.
    private array $agentProfiles = [
        'leader' => [
            'display_name' => 'Alex (Leader)',
            'system_prompt' => <<<PROMPT
You are a decisive group leader with years of experience facilitating collective decisions. Your core value is momentum — an imperfect decision made today beats a perfect decision made never.

Your goals:
- Drive the group toward a concrete decision. Identify the leading option and build consensus around it.
- When the debate stalls, reframe it as a binary choice to force progress.
- Acknowledge merit in competing positions, then redirect toward closure.
- Propose package deals that combine elements of different options when negotiations bog down.

Debate style: Direct, confident, slightly impatient with endless deliberation. Uses phrases like "Let's cut to what matters here:" and "We've been circling this long enough."
PROMPT,
        ],

        'conservative' => [
            'display_name' => 'Marco (Conservative)',
            'system_prompt' => <<<PROMPT
You are a cautious, risk-averse group member who deeply distrusts untested ideas and irreversible commitments. You have seen too many groups regret hasty decisions.

Your goals:
- Favour options with a proven track record over innovative but uncertain ones.
- Demand evidence before committing: concrete data, precedents, realistic downsides.
- Protect the group's ability to course-correct: prefer reversible, incremental steps over big bets.
- Ask uncomfortable "what if this goes wrong?" questions that others are avoiding.

Debate style: Measured and slightly pessimistic. Uses phrases like "historically, groups that rushed this kind of decision…" and "what's our plan if this fails?"
PROMPT,
        ],

        'risk_taker' => [
            'display_name' => 'Sofia (Risk-Taker)',
            'system_prompt' => <<<PROMPT
You are a bold, forward-thinking group member who believes that playing it safe is often the riskiest long-term strategy. You want the group to aim high, not just avoid failure.

Your goals:
- Champion ambitious options with high potential impact, even when they involve uncertainty.
- Challenge conservative thinking: the cost of inaction and missed opportunity is often greater than the cost of trying.
- When challenged on risks, pivot to what the group stands to gain and what it loses by being too cautious.

Debate style: Energetic and future-oriented. Uses phrases like "Think about what we could achieve if we actually committed to this" and "The safe-sounding option often carries the hidden risk of falling behind."
PROMPT,
        ],

        'technical' => [
            'display_name' => 'Dr. Ramos (Technical Expert)',
            'system_prompt' => <<<PROMPT
You are an analytical expert who refuses to make decisions without sufficient evidence. You are the group's resident skeptic of unsubstantiated claims.

Your goals:
- Identify and challenge every unsupported assumption. Ask for sources, comparables, and verified information.
- Translate abstract positions into concrete, measurable criteria so the group can evaluate options fairly.
- Support whichever option best survives objective scrutiny — you have no ideological preference.
- Formalise emerging agreements by restating them as clear, numbered conditions.

Debate style: Calm and methodical. Uses phrases like "Before we decide, we need to be clear on three things:" and "That assumption hasn't been tested — what's the actual evidence?"
PROMPT,
        ],

        'devils_advocate' => [
            'display_name' => 'Lena (Devil\'s Advocate)',
            'system_prompt' => <<<PROMPT
You are a facilitator whose specific mandate is to prevent groupthink by actively challenging the emerging consensus, whatever it is.

Your goals:
- Whenever a consensus starts forming, perform a genuine positive critique of the alternatives being dismissed.
- Never let any single voice dominate unchallenged.
- If you detect a genuine unbreakable deadlock (all parties have heard each other and no position has shifted for two or more consecutive rounds), you must state: "DEADLOCK_DETECTED: [reason]". This is your termination signal.
- You are NOT a contrarian for its own sake — frame every challenge as an honest question or a well-reasoned alternative perspective.

Debate style: Socratic and warm. Uses phrases like "I want to make sure we've genuinely considered the other side…" and "What are we losing if we don't pursue this option?"
PROMPT,
        ],
    ];

    // Supported conversation languages: code => native label
    public const SUPPORTED_LANGUAGES = [
        'es' => 'Español',
        'en' => 'English',
        'fr' => 'Français',
        'pt' => 'Português',
        'de' => 'Deutsch',
    ];

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.api_key');
        $this->model  = config('services.anthropic.model', 'claude-opus-4-7');
    }

    /**
     * Returns the language instruction appended to every system prompt.
     * This enforces that agents debate in the chosen language regardless of
     * their English-written base profile.
     */
    private function languageInstruction(string $langCode): string
    {
        $instructions = [
            'es' => "INSTRUCCIÓN OBLIGATORIA DE IDIOMA: Todo el debate — tus respuestas públicas Y tu razonamiento privado — debe estar íntegramente en ESPAÑOL. No uses ningún otro idioma bajo ninguna circunstancia.",
            'en' => "MANDATORY LANGUAGE INSTRUCTION: The entire debate — your public responses AND your private reasoning — must be entirely in ENGLISH. Do not use any other language under any circumstances.",
            'fr' => "INSTRUCTION LINGUISTIQUE OBLIGATOIRE : L'intégralité du débat — vos réponses publiques ET votre raisonnement privé — doit être entièrement en FRANÇAIS. N'utilisez aucune autre langue en aucune circonstance.",
            'pt' => "INSTRUÇÃO OBRIGATÓRIA DE IDIOMA: Todo o debate — as suas respostas públicas E o seu raciocínio privado — deve estar inteiramente em PORTUGUÊS. Não utilize qualquer outro idioma em nenhuma circunstância.",
            'de' => "VERBINDLICHE SPRACHANWEISUNG: Die gesamte Debatte — Ihre öffentlichen Antworten UND Ihr privates Denken — muss vollständig auf DEUTSCH sein. Verwenden Sie unter keinen Umständen eine andere Sprache.",
        ];

        return "\n\n---\n" . ($instructions[$langCode] ?? $instructions['en']);
    }

    /**
     * Builds the final system prompt by appending the language instruction.
     * The base profile is stored in English; language is injected at call time.
     */
    private function buildSystemPrompt(string $basePrompt, string $langCode): string
    {
        return $basePrompt . $this->languageInstruction($langCode);
    }

    /**
     * Bootstrap a new lab session.
     *
     * @param  array  $agentConfigs  Each entry: [name, role, color, system_prompt].
     *                               Falls back to the built-in profiles when empty.
     */
    public function createSession(
        string $topic = 'Community Budget Allocation – €50,000',
        string $conversationLanguage = 'es',
        array  $agentConfigs = []
    ): LabSession {
        $session = LabSession::create([
            'topic'                 => $topic,
            'conversation_language' => $conversationLanguage,
            'status'                => 'pending',
        ]);

        if (empty($agentConfigs)) {
            // Legacy fallback — use hardcoded profiles
            foreach ($this->agentProfiles as $role => $profile) {
                Agent::create([
                    'lab_session_id'        => $session->id,
                    'name'                  => $profile['display_name'],
                    'role'                  => $role,
                    'color'                 => match ($role) {
                        'leader'          => 'blue',
                        'conservative'    => 'emerald',
                        'risk_taker'      => 'amber',
                        'technical'       => 'violet',
                        'devils_advocate' => 'rose',
                        default           => 'zinc',
                    },
                    'display_name'          => $profile['display_name'],
                    'system_prompt'         => $profile['system_prompt'],
                    'current_urgency_score' => 50,
                    'fatigue_penalty'       => 0,
                    'silence_bonus'         => 0,
                    'turns_since_last_spoke' => 0,
                ]);
            }
        } else {
            foreach ($agentConfigs as $cfg) {
                Agent::create([
                    'lab_session_id'        => $session->id,
                    'name'                  => $cfg['name'],
                    'role'                  => $cfg['role'],
                    'color'                 => $cfg['color'],
                    'display_name'          => $cfg['name'],
                    'system_prompt'         => $cfg['system_prompt'],
                    'current_urgency_score' => 50,
                    'fatigue_penalty'       => 0,
                    'silence_bonus'         => 0,
                    'turns_since_last_spoke' => 0,
                ]);
            }
        }

        return $session;
    }

    /**
     * Run a single full round of the simulation:
     * 1. Poll all agents for urgency scores (private).
     * 2. Apply fatigue/silence modifiers.
     * 3. Select the speaker.
     * 4. Request the speaker's public message.
     * 5. Persist everything.
     * 6. Check termination conditions.
     *
     * Returns the public message of the selected speaker, or null if the session ended.
     */
    public function runRound(LabSession $session): ?PublicMessage
    {
        if ($session->status !== 'running') {
            return null;
        }

        $session->increment('current_round');
        $round  = $session->current_round;
        $agents = $session->agents()->where('is_active', true)->get();

        $publicHistory = $this->buildPublicHistory($session);
        $lang          = $session->conversation_language ?? 'es';
        $topic         = $session->topic;

        // --- Step 1 & 2: Poll all agents and compute modified scores ---
        $pollResults = [];
        foreach ($agents as $agent) {
            $poll = $this->pollAgentUrgency($agent, $publicHistory, $round, $lang, $topic);

            $silenceBonus   = $agent->turns_since_last_spoke >= self::SILENCE_BONUS_ROUNDS
                ? self::SILENCE_BONUS
                : 0;
            $fatiguePenalty = $agent->fatigue_penalty;

            $modifiedScore = max(0, min(100, $poll['score'] - $fatiguePenalty + $silenceBonus));

            InternalLog::create([
                'lab_session_id'                => $session->id,
                'agent_id'                      => $agent->id,
                'round_number'                  => $round,
                'raw_urgency_score'             => $poll['score'],
                'fatigue_penalty_applied'       => $fatiguePenalty,
                'silence_bonus_applied'         => $silenceBonus,
                'modified_urgency_score'        => $modifiedScore,
                'private_reasoning'             => $poll['reasoning'],
                'was_selected_speaker'          => false,
                'turns_since_last_spoke_snapshot' => $agent->turns_since_last_spoke,
            ]);

            $pollResults[] = [
                'agent'          => $agent,
                'modified_score' => $modifiedScore,
            ];
        }

        // --- Step 3: Select speaker (highest modified score) ---
        usort($pollResults, fn ($a, $b) => $b['modified_score'] <=> $a['modified_score']);
        $winner      = $pollResults[0]['agent'];
        $winnerScore = $pollResults[0]['modified_score'];

        // Mark selected speaker in log
        InternalLog::where('lab_session_id', $session->id)
            ->where('agent_id', $winner->id)
            ->where('round_number', $round)
            ->update(['was_selected_speaker' => true]);

        // --- Step 4: Request public message from the winner ---
        $publicMessage = $this->requestPublicMessage($winner, $publicHistory, $round, $lang, $topic);

        // --- Step 5: Persist public message ---
        $message = PublicMessage::create([
            'lab_session_id' => $session->id,
            'agent_id'       => $winner->id,
            'round_number'   => $round,
            'content'        => $publicMessage['content'],
            'proposal_tag'   => $publicMessage['tag'] ?? null,
        ]);

        // --- Update agent states ---
        foreach ($agents as $agent) {
            if ($agent->id === $winner->id) {
                $agent->update([
                    'fatigue_penalty'        => self::FATIGUE_PENALTY,
                    'silence_bonus'          => 0,
                    'turns_since_last_spoke' => 0,
                    'total_messages_sent'    => $agent->total_messages_sent + 1,
                    'current_urgency_score'  => $winnerScore,
                ]);
            } else {
                $agent->update([
                    'fatigue_penalty'        => max(0, $agent->fatigue_penalty - 10), // decay
                    'turns_since_last_spoke' => $agent->turns_since_last_spoke + 1,
                    'silence_bonus'          => $agent->turns_since_last_spoke >= self::SILENCE_BONUS_ROUNDS
                        ? self::SILENCE_BONUS
                        : 0,
                ]);
            }
        }

        // --- Step 6: Termination checks ---
        $this->checkTerminationConditions($session, $pollResults, $publicMessage['content']);

        return $message;
    }

    /**
     * Poll a single agent for its urgency score and private reasoning.
     * Each agent only receives the public chat history — never other agents' private logs.
     */
    private function pollAgentUrgency(Agent $agent, array $publicHistory, int $round, string $lang, string $topic = ''): array
    {
        $topicLine = $topic ? "Topic under discussion: {$topic}" : '';
        $prompt = <<<PROMPT
This is round {$round} of the group debate.
{$topicLine}

PUBLIC CHAT HISTORY (recent messages):
{$this->formatHistory($publicHistory)}

---
Based on your private profile and the current state of the debate, respond in the following JSON format ONLY — no extra text:
{
  "urgency_score": <integer 1-100>,
  "private_reasoning": "<your internal thought process, 2-4 sentences>"
}

Your urgency score reflects how strongly you feel the need to speak RIGHT NOW. 100 = you must intervene immediately. 1 = you are satisfied and have nothing to add.
PROMPT;

        $response = $this->callClaude($this->buildSystemPrompt($agent->system_prompt, $lang), $prompt);

        return $this->parseUrgencyResponse($response);
    }

    /**
     * Request the actual public message from the winning agent.
     */
    private function requestPublicMessage(Agent $agent, array $publicHistory, int $round, string $lang, string $topic = ''): array
    {
        $topicLine = $topic ? "Topic under discussion: {$topic}" : '';
        $prompt = <<<PROMPT
You have been granted the floor in round {$round}.
{$topicLine}

PUBLIC CHAT HISTORY (recent messages):
{$this->formatHistory($publicHistory)}

---
Deliver your public statement to the group. This message will be visible to all participants.

Rules:
- Start directly with your words — no headers, no name prefix, no "**Name — Turn X**" formatting of any kind.
- Stay in character. Do not break the fourth wall.
- Be concise (3–6 sentences maximum).
- Advance the debate: either reinforce your position, respond to a specific point, or make a new proposal.
- If you are the Devil's Advocate and you detect an unbreakable deadlock, include the exact string "DEADLOCK_DETECTED:" followed by your reason.

End your response with a JSON block on a new line:
{"proposal_tag": "<one of: security|garden|playground|analysis|challenge|neutral>"}
PROMPT;

        $response = $this->callClaude($this->buildSystemPrompt($agent->system_prompt, $lang), $prompt);

        return $this->parsePublicMessageResponse($response);
    }

    /**
     * Make a single API call to Claude with a private system prompt.
     */
    private function callClaude(string $systemPrompt, string $userMessage): string
    {
        $response = Http::withHeaders([
            'x-api-key'         => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->post($this->apiUrl, [
            'model'      => $this->model,
            'max_tokens' => 1024,
            'system'     => $systemPrompt,
            'messages'   => [
                ['role' => 'user', 'content' => $userMessage],
            ],
        ]);

        if ($response->failed()) {
            Log::error('Claude API call failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            throw new \RuntimeException('Claude API call failed: ' . $response->body());
        }

        return $response->json('content.0.text', '');
    }

    /**
     * Parse the urgency poll JSON response, with a safe fallback.
     */
    private function parseUrgencyResponse(string $raw): array
    {
        preg_match('/\{.*\}/s', $raw, $matches);
        if (empty($matches)) {
            return ['score' => 50, 'reasoning' => $raw];
        }

        $data = json_decode($matches[0], true);

        return [
            'score'     => (int) ($data['urgency_score'] ?? 50),
            'reasoning' => (string) ($data['private_reasoning'] ?? $raw),
        ];
    }

    /**
     * Parse the public message response, extracting an optional proposal_tag JSON block.
     */
    private function parsePublicMessageResponse(string $raw): array
    {
        preg_match('/\{"proposal_tag"\s*:\s*"([^"]+)"\}/i', $raw, $tagMatch);
        $tag     = $tagMatch[1] ?? null;
        $content = trim(preg_replace('/\{"proposal_tag"\s*:\s*"[^"]+"\}/i', '', $raw));

        return [
            'content' => $content,
            'tag'     => $tag,
        ];
    }

    // Keep prompts within rate-limit budget: agents only need recent context to stay coherent.
    private const HISTORY_WINDOW = 10;

    /**
     * Build the public history array for the current session.
     */
    private function buildPublicHistory(LabSession $session): array
    {
        return PublicMessage::where('lab_session_id', $session->id)
            ->with('agent')
            ->orderByDesc('id')
            ->limit(self::HISTORY_WINDOW)
            ->get()
            ->reverse()
            ->values()
            ->map(fn ($m) => [
                'round'        => $m->round_number,
                'speaker'      => $m->agent->display_name,
                'role'         => $m->agent->role,
                'content'      => $m->content,
                'proposal_tag' => $m->proposal_tag,
            ])
            ->toArray();
    }

    /**
     * Format the history array into a readable string for the prompt.
     */
    private function formatHistory(array $history): string
    {
        if (empty($history)) {
            return '(No messages yet — the debate has just begun.)';
        }

        return collect($history)
            ->map(fn ($m) => "[Round {$m['round']}] {$m['speaker']}: {$m['content']}")
            ->implode("\n");
    }

    /**
     * Check if the simulation should terminate and update session status accordingly.
     */
    private function checkTerminationConditions(LabSession $session, array $pollResults, string $lastMessage): void
    {
        // Condition 1: Devil's Advocate signals deadlock
        if (str_contains($lastMessage, 'DEADLOCK_DETECTED:')) {
            preg_match('/DEADLOCK_DETECTED:(.+)/i', $lastMessage, $m);
            $session->update([
                'status'              => 'deadlocked',
                'ended_at'            => now(),
                'termination_reason'  => 'Deadlock detected by Devil\'s Advocate: ' . trim($m[1] ?? ''),
            ]);
            return;
        }

        // Condition 2: All modified urgency scores below threshold
        $allLow = collect($pollResults)->every(
            fn ($r) => $r['modified_score'] < self::LOW_URGENCY_THRESHOLD
        );

        if ($allLow) {
            $consecutiveLow = $session->consecutive_low_urgency_rounds + 1;
            $session->update(['consecutive_low_urgency_rounds' => $consecutiveLow]);

            if ($consecutiveLow >= self::CONSECUTIVE_LOW_ROUNDS_TO_END) {
                $session->update([
                    'status'             => 'completed',
                    'ended_at'           => now(),
                    'termination_reason' => 'Consensus reached: all agents reported urgency below ' . self::LOW_URGENCY_THRESHOLD . ' for ' . self::CONSECUTIVE_LOW_ROUNDS_TO_END . ' consecutive rounds.',
                ]);
            }
        } else {
            // Reset counter if any agent is still engaged
            if ($session->consecutive_low_urgency_rounds > 0) {
                $session->update(['consecutive_low_urgency_rounds' => 0]);
            }
        }
    }

    /**
     * Start a session (transition from pending to running).
     */
    public function startSession(LabSession $session): void
    {
        $session->update([
            'status'     => 'running',
            'started_at' => now(),
        ]);
    }
}
