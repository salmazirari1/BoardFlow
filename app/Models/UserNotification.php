<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'priority',
        'committee',
        'is_read',
        'data',
        'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeHighPriority($query)
    {
        return $query->where('priority', 'high');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByCommittee($query, $committee)
    {
        return $query->where('committee', $committee);
    }

    // Methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null
        ]);
    }

    // Static methods for creating notifications
    public static function createDocumentNotification($userId, $title, $message, $committee = null, $priority = 'medium', $data = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'document',
            'title' => $title,
            'message' => $message,
            'priority' => $priority,
            'committee' => $committee,
            'data' => $data
        ]);
    }

    public static function createMeetingNotification($userId, $title, $message, $committee = null, $priority = 'medium', $data = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'meeting',
            'title' => $title,
            'message' => $message,
            'priority' => $priority,
            'committee' => $committee,
            'data' => $data
        ]);
    }

    public static function createActionNotification($userId, $title, $message, $committee = null, $priority = 'medium', $data = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'action',
            'title' => $title,
            'message' => $message,
            'priority' => $priority,
            'committee' => $committee,
            'data' => $data
        ]);
    }

    public static function createApprovalNotification($userId, $title, $message, $committee = null, $priority = 'medium', $data = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'approval',
            'title' => $title,
            'message' => $message,
            'priority' => $priority,
            'committee' => $committee,
            'data' => $data
        ]);
    }

    public static function createSystemNotification($userId, $title, $message, $priority = 'low', $data = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'system',
            'title' => $title,
            'message' => $message,
            'priority' => $priority,
            'data' => $data
        ]);
    }
}
