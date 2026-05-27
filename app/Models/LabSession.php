<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabSession extends Model
{
    protected $fillable = [
        'topic',
        'conversation_language',
        'status',
        'current_round',
        'consecutive_low_urgency_rounds',
        'termination_reason',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
    ];

    public function agents(): HasMany
    {
        return $this->hasMany(Agent::class);
    }

    public function publicMessages(): HasMany
    {
        return $this->hasMany(PublicMessage::class)->orderBy('id');
    }

    public function internalLogs(): HasMany
    {
        return $this->hasMany(InternalLog::class)->orderBy('round_number');
    }

    public function isRunning(): bool
    {
        return $this->status === 'running';
    }

    public function isFinished(): bool
    {
        return in_array($this->status, ['completed', 'deadlocked']);
    }
}
