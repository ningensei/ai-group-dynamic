<?php

namespace App\Livewire;

use App\Models\InternalLog;
use App\Models\LabSession;
use App\Services\GroupDynamicsService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.lab')]
#[Title('Simulation · AI Group Dynamics Lab')]
class SimulationView extends Component
{
    public LabSession $session;

    public bool $autoRun = false;

    public static array $roleColors = [
        'leader'          => 'blue',
        'conservative'    => 'emerald',
        'risk_taker'      => 'amber',
        'technical'       => 'violet',
        'devils_advocate' => 'rose',
    ];

    public function startSession(): void
    {
        set_time_limit(120);

        if ($this->session->status !== 'pending') {
            return;
        }
        app(GroupDynamicsService::class)->startSession($this->session);
        $this->session->refresh();
    }

    public function runRound(): void
    {
        set_time_limit(120);

        if (! $this->session->isRunning()) {
            $this->autoRun = false;
            return;
        }
        app(GroupDynamicsService::class)->runRound($this->session->fresh());
        $this->session->refresh();

        if ($this->session->isFinished()) {
            $this->autoRun = false;
        }
    }

    public function toggleAutoRun(): void
    {
        $this->autoRun = ! $this->autoRun;
    }

    public function render()
    {
        $currentRound = $this->session->current_round;

        $latestLogs = InternalLog::where('lab_session_id', $this->session->id)
            ->where('round_number', $currentRound)
            ->with('agent')
            ->get()
            ->keyBy('agent_id');

        return view('livewire.simulation-view', [
            'messages'    => $this->session->publicMessages()->with('agent')->get(),
            'agents'      => $this->session->agents()->orderBy('id')->get(),
            'latestLogs'  => $latestLogs,
        ]);
    }
}
