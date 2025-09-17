<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Folder;
use App\Models\Committee;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = [
        'name', 'title', 'type', 'document_type', 'path', 'folder_id', 'committee_id',
        'size', 'status', 'version', 'author', 'description', 'tags',
        'user_id', 'last_action', 'approved_by', 'approved_at', 'approval_comment',
        'rejected_by', 'rejected_at', 'rejection_reason'
    ];

    protected $casts = [
        'tags' => 'array',
        'size' => 'integer',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return match($this->document_type) {
            'pv' => 'PV',
            'outil_gouvernance' => 'Outils de gouvernance',
            'dossier_comite' => 'Les dossiers des comités',
            default => 'Les dossiers des comités',
        };
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}