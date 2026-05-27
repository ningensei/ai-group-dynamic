<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalLog extends Model
{
    protected $fillable = [
        'lab_session_id',
        'agent_id',
        'round_number',
        'raw_urgency_score',
        'fatigue_penalty_applied',
        'silence_bonus_applied',
        'modified_urgency_score',
        'private_reasoning',
        'was_selected_speaker',
        'turns_since_last_spoke_snapshot',
    ];

    protected $casts = [
        'was_selected_speaker' => 'boolean',
    ];

    public function labSession(): BelongsTo
    {
        return $this->belongsTo(LabSession::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}
