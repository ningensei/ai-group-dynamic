<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicMessage extends Model
{
    protected $fillable = [
        'lab_session_id',
        'agent_id',
        'round_number',
        'content',
        'proposal_tag',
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
