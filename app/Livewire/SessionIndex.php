<?php

namespace App\Livewire;

use App\Models\AgentTemplate;
use App\Models\LabSession;
use App\Services\GroupDynamicsService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.lab')]
#[Title('AI Group Dynamics Lab')]
class SessionIndex extends Component
{
    // ── Creation form state ────────────────────────────────────────────────
    public bool   $creating            = false;
    public string $topic               = '';
    public string $conversationLanguage = 'es';

    /**
     * Array of agent configurations for the new session.
     * Each entry: [template_id (int|null), name, role, color, system_prompt]
     */
    public array $selectedAgents = [];

    // ── Lifecycle ──────────────────────────────────────────────────────────

    public function openCreateForm(): void
    {
        $this->topic               = '';
        $this->conversationLanguage = 'es';

        // Pre-select the default 5 templates
        $this->selectedAgents = AgentTemplate::where('is_default', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($t) => [
                'template_id'   => $t->id,
                'name'          => $t->name,
                'role'          => $t->role,
                'color'         => $t->color,
                'system_prompt' => $t->system_prompt,
            ])
            ->toArray();

        $this->creating = true;
    }

    public function cancelCreate(): void
    {
        $this->creating = false;
        $this->reset(['topic', 'selectedAgents']);
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirect(route('login'), navigate: true);
    }

    // ── Agent selection ────────────────────────────────────────────────────

    public function toggleTemplate(int $templateId): void
    {
        $existingIdx = null;
        foreach ($this->selectedAgents as $i => $agent) {
            if (($agent['template_id'] ?? null) === $templateId) {
                $existingIdx = $i;
                break;
            }
        }

        if ($existingIdx !== null) {
            array_splice($this->selectedAgents, $existingIdx, 1);
            $this->selectedAgents = array_values($this->selectedAgents);
        } elseif (count($this->selectedAgents) < 5) {
            $template = AgentTemplate::find($templateId);
            $this->selectedAgents[] = [
                'template_id'   => $template->id,
                'name'          => $template->name,
                'role'          => $template->role,
                'color'         => $template->color,
                'system_prompt' => $template->system_prompt,
            ];
        }
    }

    public function removeAgent(int $index): void
    {
        array_splice($this->selectedAgents, $index, 1);
        $this->selectedAgents = array_values($this->selectedAgents);
    }

    public function addCustomAgent(): void
    {
        if (count($this->selectedAgents) >= 5) {
            return;
        }

        $this->selectedAgents[] = [
            'template_id'   => null,
            'name'          => '',
            'role'          => 'custom',
            'color'         => 'zinc',
            'system_prompt' => '',
        ];
    }

    // ── Session creation ───────────────────────────────────────────────────

    public function createSession(): void
    {
        $this->validate([
            'topic'               => 'required|string|min:5|max:200',
            'conversationLanguage' => 'required|in:' . implode(',', array_keys(GroupDynamicsService::SUPPORTED_LANGUAGES)),
            'selectedAgents'      => 'required|array|min:1|max:5',
            'selectedAgents.*.name'          => 'required|string|min:1|max:80',
            'selectedAgents.*.system_prompt' => 'required|string|min:20',
        ], [
            'topic.required'               => __('lab.topic_required'),
            'topic.min'                    => __('lab.topic_min'),
            'selectedAgents.required'      => __('lab.agents_required'),
            'selectedAgents.min'           => __('lab.agents_required'),
            'selectedAgents.*.name.required'          => __('lab.agent_name_required'),
            'selectedAgents.*.system_prompt.required' => __('lab.agent_prompt_required'),
            'selectedAgents.*.system_prompt.min'      => __('lab.agent_prompt_min'),
        ]);

        $session = app(GroupDynamicsService::class)->createSession(
            topic:               $this->topic,
            conversationLanguage: $this->conversationLanguage,
            agentConfigs:        $this->selectedAgents,
        );

        $this->redirect(route('sessions.show', $session), navigate: true);
    }

    // ── Render ─────────────────────────────────────────────────────────────

    public function render()
    {
        return view('livewire.session-index', [
            'sessions'  => LabSession::latest()->get(),
            'templates' => AgentTemplate::orderBy('sort_order')->get(),
        ]);
    }
}
