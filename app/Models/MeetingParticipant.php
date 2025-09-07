<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingParticipant extends Model
{
    protected $fillable = [
        'meeting_id',
        'user_id',
        'name',
        'email',
        'role',
        'status',
        'is_required',
        'avatar'
    ];

    protected $visible = [
        'id',
        'name',
        'email',
        'role',
        'status',
        'is_required',
        'user'
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'confirmed' => 'text-green-600',
            'pending' => 'text-yellow-600',
            'declined' => 'text-red-600',
            default => 'text-gray-600'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'confirmed' => 'Confirmé',
            'pending' => 'En attente',
            'declined' => 'Décliné',
            default => 'Inconnu'
        };
    }
}
