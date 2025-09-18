<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserMessageMail;

class NotificationController extends Controller
{
    /**
     * Get notifications for the authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $user = auth()->user();
        $filter = $request->get('filter', 'all');
        
        $query = UserNotification::where('user_id', $user->id);
        
        switch ($filter) {
            case 'unread':
                $query->unread();
                break;
            case 'high':
                $query->highPriority();
                break;
            case 'all':
            default:
                // No additional filter
                break;
        }
        
        $notifications = $query->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'timestamp' => $notification->created_at->toISOString(),
                    'isRead' => $notification->is_read,
                    'priority' => $notification->priority,
                    'committee' => $notification->committee,
                    'data' => $notification->data
                ];
            });
        
        $unreadCount = UserNotification::where('user_id', $user->id)->unread()->count();
        $highPriorityCount = UserNotification::where('user_id', $user->id)->highPriority()->count();
        
        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'highPriorityCount' => $highPriorityCount,
            'totalCount' => $notifications->count()
        ]);
    }

    /**
     * Mark a notification as read
     */
    public function markAsRead(Request $request): JsonResponse
    {
        $user = auth()->user();
        $notificationId = $request->input('notification_id');
        
        $notification = UserNotification::where('user_id', $user->id)
            ->where('id', $notificationId)
            ->first();
        
        if (!$notification) {
            return response()->json(['error' => 'Notification not found'], 404);
        }
        
        $notification->markAsRead();
        
        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(): JsonResponse
    {
        $user = auth()->user();
        
        UserNotification::where('user_id', $user->id)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }

    /**
     * Get notification counts for the authenticated user
     */
    public function counts(): JsonResponse
    {
        $user = auth()->user();
        
        $unreadCount = UserNotification::where('user_id', $user->id)->unread()->count();
        $highPriorityCount = UserNotification::where('user_id', $user->id)->highPriority()->count();
        $totalCount = UserNotification::where('user_id', $user->id)->count();
        
        return response()->json([
            'unreadCount' => $unreadCount,
            'highPriorityCount' => $highPriorityCount,
            'totalCount' => $totalCount
        ]);
    }

    /**
     * Create a notification (for testing or admin use)
     */
    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'type' => 'required|in:document,meeting,action,approval,system',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'committee' => 'nullable|string',
            'user_id' => 'required|exists:users,id'
        ]);
        
        $notification = UserNotification::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'title' => $request->title,
            'message' => $request->message,
            'priority' => $request->priority,
            'committee' => $request->committee,
            'data' => $request->data ?? null
        ]);
        
        // Envoi d'email au destinataire si possible
        try {
            $targetUser = User::find($request->user_id);
            if ($targetUser && $targetUser->email) {
                $senderName = optional(auth()->user())->name;
                Mail::to($targetUser->email)->send(new UserMessageMail(
                    $request->title,
                    $request->message,
                    $senderName,
                    $request->committee
                ));
            }
        } catch (\Throwable $e) {
            // On loggue mais on ne bloque pas la réponse API
            \Log::error('Notification email send failed', [
                'user_id' => $request->user_id,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'notification' => $notification,
            'message' => 'Notification created successfully'
        ]);
    }
}