<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class ActionItem extends Model
{
    protected $fillable = [
        'title',
        'description',
        'meeting_id',
        'committee_id',
        'workflow_stage',
        'status',
        'assigned_to',
        'created_by',
        'due_date',
        'priority',
        'progress',
        'comments_count',
        'attachments_count'
    ];

    protected $casts = [
        'due_date' => 'date',
        'progress' => 'integer',
        'comments_count' => 'integer',
        'attachments_count' => 'integer'
    ];

    // Relations
    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function committee(): BelongsTo
    {
        return $this->belongsTo(Committee::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ActionItemComment::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ActionItemAttachment::class);
    }

    // Accesseurs
    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'nouveau' => 'Nouveau',
            'en_cours' => 'En cours',
            'en_attente' => 'En attente',
            'terminé' => 'Terminé',
            'annulé' => 'Annulé'
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getPriorityLabelAttribute(): string
    {
        $labels = [
            'critique' => 'Critique',
            'élevée' => 'Élevée',
            'moyenne' => 'Moyenne',
            'faible' => 'Faible'
        ];
        return $labels[$this->priority] ?? $this->priority;
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'terminé';
    }

    public function getDaysUntilDueAttribute(): int
    {
        if (!$this->due_date) return 0;
        
        $today = Carbon::today();
        $due = Carbon::parse($this->due_date);
        return $today->diffInDays($due, false);
    }

    public function getDueDateColorAttribute(): string
    {
        if ($this->status === 'terminé') return 'text-green-600';
        
        $days = $this->days_until_due;
        if ($days < 0) return 'text-red-600';
        if ($days <= 3) return 'text-orange-600';
        if ($days <= 7) return 'text-yellow-600';
        return 'text-gray-600';
    }

    public function getStatusColorAttribute(): string
    {
        $colors = [
            'nouveau' => 'bg-blue-100 text-blue-800',
            'en_cours' => 'bg-yellow-100 text-yellow-800',
            'en_attente' => 'bg-orange-100 text-orange-800',
            'terminé' => 'bg-green-100 text-green-800',
            'annulé' => 'bg-gray-100 text-gray-800'
        ];
        return $colors[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getPriorityColorAttribute(): string
    {
        $colors = [
            'critique' => 'bg-red-100 text-red-800 border-red-200',
            'élevée' => 'bg-orange-100 text-orange-800 border-orange-200',
            'moyenne' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'faible' => 'bg-green-100 text-green-800 border-green-200'
        ];
        return $colors[$this->priority] ?? 'bg-gray-100 text-gray-800 border-gray-200';
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        if ($status && $status !== 'all') {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function scopeByPriority($query, $priority)
    {
        if ($priority && $priority !== 'all') {
            return $query->where('priority', $priority);
        }
        return $query;
    }

    public function scopeByCommittee($query, $committeeId)
    {
        if ($committeeId && $committeeId !== 'all') {
            return $query->where('committee_id', $committeeId);
        }
        return $query;
    }

    public function scopeByAssignee($query, $assigneeId)
    {
        if ($assigneeId && $assigneeId !== 'all') {
            return $query->where('assigned_to', $assigneeId);
        }
        return $query;
    }

    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', Carbon::today())
                    ->where('status', '!=', 'terminé');
    }

    // Méthodes
    public function updateProgress($progress)
    {
        $this->progress = max(0, min(100, $progress));
        
        if ($this->progress === 100) {
            $this->status = 'terminé';
        } elseif ($this->status === 'terminé') {
            $this->status = 'en_cours';
        }
        
        $this->save();
    }

    public function addComment($content, $userId)
    {
        $comment = $this->comments()->create([
            'user_id' => $userId,
            'content' => $content
        ]);
        
        $this->increment('comments_count');
        
        return $comment;
    }
}