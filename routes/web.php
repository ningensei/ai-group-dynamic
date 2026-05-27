<?php

use App\Livewire\SessionIndex;
use App\Livewire\SimulationView;
use App\Models\LabSession;
use Illuminate\Support\Facades\Route;

// ── Lab routes (require login) ───────────────────────────────────────────────
Route::middleware('auth')->group(function () {

Route::get('/', SessionIndex::class)->name('sessions.index');
Route::get('/sessions/{session}', SimulationView::class)->name('sessions.show');

Route::get('/sessions/{session}/export', function (LabSession $session) {
    $data = [
        'session'        => $session->only(['id', 'topic', 'status', 'current_round', 'termination_reason', 'started_at', 'ended_at']),
        'public_messages' => $session->publicMessages()->with('agent:id,display_name,role')->get()
            ->map(fn ($m) => [
                'round'        => $m->round_number,
                'speaker'      => $m->agent->display_name,
                'role'         => $m->agent->role,
                'proposal_tag' => $m->proposal_tag,
                'content'      => $m->content,
                'created_at'   => $m->created_at,
            ]),
        'internal_logs' => $session->internalLogs()->with('agent:id,display_name,role')->get()
            ->map(fn ($l) => [
                'round'                 => $l->round_number,
                'agent'                 => $l->agent->display_name,
                'role'                  => $l->agent->role,
                'raw_urgency_score'     => $l->raw_urgency_score,
                'fatigue_penalty'       => $l->fatigue_penalty_applied,
                'silence_bonus'         => $l->silence_bonus_applied,
                'modified_urgency'      => $l->modified_urgency_score,
                'was_selected_speaker'  => $l->was_selected_speaker,
                'private_reasoning'     => $l->private_reasoning,
            ]),
    ];

    return response()->json($data, 200, [
        'Content-Disposition' => "attachment; filename=\"session-{$session->id}.json\"",
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
})->name('sessions.export');

}); // end auth middleware group

// ── Breeze auth routes ───────────────────────────────────────────────────────
require __DIR__.'/auth.php';
