<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meeting extends Model
{
    protected $fillable = [
        'title',
        'date',
        'time',
        'duration',
        'location',
        'status',
        'type',
        'committee_id',
        'agenda',
        'minutes',
        'preparation_status',
        'participants_count'
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'string',
        'duration' => 'integer',
        'participants_count' => 'integer',
    ];

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function actionItems(): HasMany
    {
        return $this->hasMany(ActionItem::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(MeetingParticipant::class);
    }

    public function meetingDocuments(): HasMany
    {
        return $this->hasMany(MeetingDocument::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'confirmed' => 'bg-green-100 text-green-800 border-green-200',
            'draft' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'cancelled' => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200'
        };
    }

    public function getPreparationStatusColorAttribute(): string
    {
        return match($this->preparation_status) {
            'complete' => 'text-green-600',
            'in-progress' => 'text-yellow-600',
            'pending' => 'text-red-600',
            default => 'text-gray-600'
        };
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->date->format('d/m/Y');
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->time ? $this->time->format('H:i') : '';
    }
}
