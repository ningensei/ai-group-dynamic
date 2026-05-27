<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    protected $fillable = [
        'lab_session_id',
        'name',
        'role',
        'color',
        'display_name',
        'system_prompt',
        'current_urgency_score',
        'fatigue_penalty',
        'silence_bonus',
        'turns_since_last_spoke',
        'total_messages_sent',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Never serialize the system prompt in API responses or logs
    protected $hidden = ['system_prompt'];

    public function labSession(): BelongsTo
    {
        return $this->belongsTo(LabSession::class);
    }

    public function publicMessages(): HasMany
    {
        return $this->hasMany(PublicMessage::class)->orderBy('id');
    }

    public function internalLogs(): HasMany
    {
        return $this->hasMany(InternalLog::class)->orderBy('round_number');
    }

    public function getRoleColorAttribute(): string
    {
        return $this->color ?: 'zinc';
    }
}
