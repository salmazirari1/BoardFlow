<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingDocument extends Model
{
    protected $fillable = [
        'meeting_id',
        'name',
        'file_path',
        'file_size',
        'file_type',
        'document_type',
        'status',
        'uploaded_by'
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'final' => 'text-blue-600',
            'draft' => 'text-gray-600',
            default => 'text-gray-600'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'final' => 'Final',
            'draft' => 'Brouillon',
            default => 'Inconnu'
        };
    }

    public function getDocumentTypeIconAttribute(): string
    {
        return match($this->document_type) {
            'agenda' => 'FileText',
            'report' => 'FileText',
            'presentation' => 'Presentation',
            'minutes' => 'FileText',
            default => 'File'
        };
    }
}
