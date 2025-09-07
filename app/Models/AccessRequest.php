<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'position',
        'committees',
        'reason',
        'status',
        'admin_notes',
        'ip_address',
        'user_agent',
        'processed_at',
        'processed_by'
    ];

    protected $casts = [
        'committees' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * Get the admin who processed this request
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope for pending requests
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for approved requests
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for rejected requests
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Get committees as readable names
     */
    public function getCommitteesNamesAttribute()
    {
        $committeeNames = [
            'audit' => 'Comité d\'Audit',
            'governance' => 'Comité de Gouvernance',
            'strategic' => 'Comité des Orientations Stratégiques',
            'board' => 'Conseil d\'Administration'
        ];

        return collect($this->committees)->map(function ($committee) use ($committeeNames) {
            return $committeeNames[$committee] ?? $committee;
        })->implode(', ');
    }

    /**
     * Check if request is pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request is approved
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if request is rejected
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }
} 