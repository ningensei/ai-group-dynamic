<?php

namespace App\Console\Commands;

use App\Models\LabSession;
use App\Services\GroupDynamicsService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('lab:run
    {session? : ID of an existing session to resume (omit to create a new one)}
    {--max-rounds=30 : Safety cap on the number of rounds}
    {--topic= : Custom debate topic (only used when creating a new session)}
    {--lang=es : Conversation language code: es, en, fr, pt, de (only used when creating a new session)}
')]
#[Description('Run a Group Dynamics Lab simulation from the CLI')]
class RunLabSimulation extends Command
{
    public function handle(GroupDynamicsService $service): int
    {
        $sessionId = $this->argument('session');
        $maxRounds = (int) $this->option('max-rounds');

        // Resolve or create the session
        if ($sessionId) {
            $session = LabSession::find($sessionId);
            if (! $session) {
                $this->error("Session #{$sessionId} not found.");
                return self::FAILURE;
            }
            $this->info("Resuming session #{$session->id}: {$session->topic}");
        } else {
            $topic = $this->option('topic') ?? 'Community Budget Allocation – €50,000';
            $lang  = $this->option('lang') ?? 'es';
            if (! array_key_exists($lang, \App\Services\GroupDynamicsService::SUPPORTED_LANGUAGES)) {
                $this->error("Unsupported language '{$lang}'. Supported: " . implode(', ', array_keys(\App\Services\GroupDynamicsService::SUPPORTED_LANGUAGES)));
                return self::FAILURE;
            }
            $session   = $service->createSession(topic: $topic, conversationLanguage: $lang);
            $langLabel = \App\Services\GroupDynamicsService::SUPPORTED_LANGUAGES[$lang];
            $this->info("Created session #{$session->id}: {$session->topic} [{$langLabel}]");
        }

        // Start the session if it's still pending
        if ($session->status === 'pending') {
            $service->startSession($session);
            $this->info('Session started. Agents initialised:');
            foreach ($session->agents as $agent) {
                $this->line("  [{$agent->role}] {$agent->display_name}");
            }
        }

        $this->newLine();
        $this->line(str_repeat('─', 70));

        $round = $session->current_round;

        while (true) {
            $session->refresh();

            if ($session->isFinished()) {
                break;
            }

            $round++;

            if ($round > $maxRounds) {
                $this->warn("Reached the --max-rounds cap ({$maxRounds}). Stopping.");
                break;
            }

            $this->comment("Round {$round}…");

            $message = $service->runRound($session);

            if (! $message) {
                break;
            }

            $session->refresh();

            // Print the public message
            $this->newLine();
            $this->line(
                "<fg=yellow>[Round {$message->round_number}]</> " .
                "<fg=cyan>{$message->agent->display_name}</>" .
                ($message->proposal_tag ? " <fg=gray>[{$message->proposal_tag}]</>" : '')
            );
            $this->line($message->content);

            // Print a compact urgency scoreboard from internal_logs
            $logs = $session->internalLogs()
                ->where('round_number', $message->round_number)
                ->with('agent')
                ->get();

            $this->newLine();
            $this->line('<fg=gray>  Urgency scores this round:</>');
            foreach ($logs as $log) {
                $speaker = $log->was_selected_speaker ? ' <-- SPEAKER' : '';
                $this->line(sprintf(
                    '  <fg=gray>%-30s raw=%-3d  fat=%-3d  sil=%-3d  mod=%-3d%s</>',
                    $log->agent->display_name,
                    $log->raw_urgency_score,
                    $log->fatigue_penalty_applied,
                    $log->silence_bonus_applied,
                    $log->modified_urgency_score,
                    $speaker
                ));
            }

            $this->line(str_repeat('─', 70));

            if ($session->isFinished()) {
                break;
            }

            // Small pause so we don't hammer the API
            sleep(1);
        }

        $session->refresh();

        $this->newLine();

        if ($session->isFinished()) {
            $statusColor = $session->status === 'completed' ? 'green' : 'red';
            $this->line("<fg={$statusColor};options=bold>Session {$session->status}.</>");
            $this->line("<fg=gray>Reason: {$session->termination_reason}</>");
        } else {
            $this->warn('Simulation stopped before a natural end (cap reached or interrupted).');
        }

        $this->newLine();
        $this->line("Public messages : " . $session->publicMessages()->count());
        $this->line("Internal log rows: " . $session->internalLogs()->count());

        return self::SUCCESS;
    }
}
