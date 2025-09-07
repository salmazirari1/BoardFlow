@php
    use App\Models\UserNotification;
    
    $user = auth()->user();
    $filter = request()->get('filter', 'all');
    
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

    function getNotificationIcon($type) {
        $icons = [
            'document' => 'FileText',
            'meeting' => 'Calendar',
            'action' => 'CheckSquare',
            'approval' => 'Clock',
            'system' => 'Settings'
        ];
        return $icons[$type] ?? 'Bell';
    }

    function getPriorityColor($priority) {
        $colors = [
            'high' => 'text-red-600',
            'medium' => 'text-amber-600',
            'low' => 'text-slate-500'
        ];
        return $colors[$priority] ?? 'text-slate-500';
    }

    function formatTimestamp($timestamp) {
        $date = new DateTime($timestamp);
        $now = new DateTime();
        $diff = $now->diff($date);
        
        if ($diff->i < 60) {
            return 'Il y a ' . $diff->i . ' min';
        } elseif ($diff->h < 24) {
            return 'Il y a ' . $diff->h . 'h';
        } else {
            return $date->format('d/m H:i');
        }
    }
@endphp

<div class="relative" id="notificationCenter">
    <!-- Notification Trigger -->
    <button 
        type="button"
        onclick="toggleNotificationPanel()"
        class="relative inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-10 w-10 text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-all duration-200"
    >
        <!-- Bell Icon (Lucide) -->
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
        </svg>
        @if($unreadCount > 0)
            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Notification Panel -->
    <div id="notificationPanel" class="hidden absolute top-full right-0 mt-2 w-96 bg-white border border-slate-200 rounded-lg shadow-[0_4px_12px_rgba(0,0,0,0.15)] z-50">
        <!-- Header -->
        <div class="flex items-center justify-between p-4 border-b border-slate-200">
            <div>
                <h3 class="font-semibold text-lg text-slate-800">
                    Notifications
                </h3>
                <p class="text-xs text-slate-500">
                    {{ $unreadCount }} non lues sur {{ count($notifications) }}
                </p>
            </div>
            @if($unreadCount > 0)
                <button 
                    type="button"
                    onclick="markAllAsRead()"
                    class="text-sm text-sky-500 hover:text-white hover:bg-sky-500 px-2 py-1 rounded transition-all duration-200"
                >
                    Tout marquer lu
                </button>
            @endif
        </div>

        <!-- Filter Tabs -->
        <div class="flex border-b border-slate-200">
            <button 
                type="button"
                onclick="filterNotifications('all')"
                class="flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-blue-800 border-b-2 border-blue-800 bg-blue-800/5"
                id="filter-all"
            >
                Toutes ({{ count($notifications) }})
            </button>
            <button 
                type="button"
                onclick="filterNotifications('unread')"
                class="flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-slate-500 hover:text-slate-800"
                id="filter-unread"
            >
                Non lues ({{ $unreadCount }})
            </button>
            <button 
                type="button"
                onclick="filterNotifications('high')"
                class="flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-slate-500 hover:text-slate-800"
                id="filter-high"
            >
                Priorité ({{ $highPriorityCount }})
            </button>
        </div>

        <!-- Notifications List -->
        <div class="max-h-96 overflow-y-auto">
            <div class="space-y-1 p-2" id="notificationsList">
                                 @foreach($notifications as $notification)
                     <div class="notification-item p-4 rounded-lg transition-all duration-200 cursor-pointer border {{ $notification['isRead'] ? 'hover:bg-slate-50 border-slate-200 bg-white' : 'bg-blue-50 hover:bg-blue-100 border-blue-200 border-l-4 border-l-blue-600' }}" 
                          data-id="{{ $notification['id'] }}" 
                          data-type="{{ $notification['type'] }}"
                          data-priority="{{ $notification['priority'] }}"
                          data-read="{{ $notification['isRead'] ? 'true' : 'false' }}"
                          onclick="markAsRead({{ $notification['id'] }})">
                                                 <div class="flex items-start space-x-3">
                             <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 {{ $notification['isRead'] ? 'bg-slate-100' : 'bg-blue-100' }}">
                                                                 <!-- Lucide Icons -->
                                 @if($notification['type'] === 'document')
                                     <svg class="w-5 h-5 {{ $notification['isRead'] ? 'text-slate-500' : 'text-blue-700' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14,2 14,8 20,8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10,9 9,9 8,9"></polyline>
                                    </svg>
                                @elseif($notification['type'] === 'meeting')
                                    <svg class="w-4 h-4 {{ $notification['isRead'] ? 'text-slate-500' : 'text-blue-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                @elseif($notification['type'] === 'action')
                                    <svg class="w-4 h-4 {{ $notification['isRead'] ? 'text-slate-500' : 'text-blue-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <polyline points="9,11 12,14 22,4"></polyline>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                    </svg>
                                @elseif($notification['type'] === 'approval')
                                    <svg class="w-4 h-4 {{ $notification['isRead'] ? 'text-slate-500' : 'text-blue-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12,6 12,12 16,14"></polyline>
                                    </svg>
                                @elseif($notification['type'] === 'system')
                                    <svg class="w-4 h-4 {{ $notification['isRead'] ? 'text-slate-500' : 'text-blue-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4 {{ $notification['isRead'] ? 'text-slate-500' : 'text-blue-800' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                                    </svg>
                                @endif
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <p class="font-medium text-sm {{ $notification['isRead'] ? 'text-slate-500' : 'text-slate-800' }}">
                                        {{ $notification['title'] }}
                                    </p>
                                                                         <div class="flex items-center space-x-1">
                                         @if($notification['priority'] === 'high')
                                             <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                             </svg>
                                         @elseif($notification['priority'] === 'medium')
                                             <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                 <circle cx="12" cy="12" r="10"></circle>
                                                 <polyline points="12,6 12,12 16,14"></polyline>
                                             </svg>
                                         @else
                                             <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                 <circle cx="12" cy="12" r="10"></circle>
                                                 <polyline points="12,6 12,12 16,14"></polyline>
                                             </svg>
                                         @endif
                                         @if(!$notification['isRead'])
                                             <div class="w-2 h-2 bg-blue-800 rounded-full"></div>
                                         @endif
                                     </div>
                                </div>
                                
                                <p class="text-xs text-slate-500 mb-2 line-clamp-2">
                                    {{ $notification['message'] }}
                                </p>
                                
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-slate-400">
                                        {{ formatTimestamp($notification['timestamp']) }}
                                    </span>
                                    @if($notification['committee'])
                                        <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">
                                            {{ ucfirst($notification['committee']) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t border-slate-200">
            <button 
                type="button"
                onclick="viewAllNotifications()"
                class="w-full text-sm text-sky-500 hover:text-white hover:bg-sky-500 py-2 rounded transition-all duration-200"
            >
                Voir toutes les notifications
            </button>
        </div>
    </div>
</div>

<script>
let currentFilter = 'all';

function toggleNotificationPanel() {
    const panel = document.getElementById('notificationPanel');
    panel.classList.toggle('hidden');
}

function filterNotifications(filter) {
    currentFilter = filter;
    
    // Update filter buttons
    const buttons = ['filter-all', 'filter-unread', 'filter-high'];
    buttons.forEach(btnId => {
        const btn = document.getElementById(btnId);
        if (btnId === `filter-${filter}`) {
            btn.className = 'flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-blue-800 border-b-2 border-blue-800 bg-blue-800/5';
        } else {
            btn.className = 'flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-slate-500 hover:text-slate-800';
        }
    });
    
    // Filter notifications
    const items = document.querySelectorAll('.notification-item');
    items.forEach(item => {
        const isRead = item.getAttribute('data-read') === 'true';
        const priority = item.getAttribute('data-priority');
        
        let show = false;
        if (filter === 'all') {
            show = true;
        } else if (filter === 'unread' && !isRead) {
            show = true;
        } else if (filter === 'high' && priority === 'high') {
            show = true;
        }
        
        item.style.display = show ? 'block' : 'none';
    });
}

function markAsRead(notificationId) {
    // Make AJAX call to mark as read
    fetch('{{ route("notifications.mark-read") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            notification_id: notificationId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mark as read visually
            const item = document.querySelector(`[data-id="${notificationId}"]`);
            if (item) {
                item.classList.remove('bg-blue-50', 'hover:bg-blue-100', 'border-blue-200', 'border-l-4', 'border-l-blue-600');
                item.classList.add('bg-white', 'hover:bg-slate-50', 'border-slate-200');
                item.setAttribute('data-read', 'true');
                
                const icon = item.querySelector('.w-10.h-10 svg');
                if (icon) {
                    icon.classList.remove('text-blue-700');
                    icon.classList.add('text-slate-500');
                }
                
                const iconBg = item.querySelector('.w-10.h-10');
                if (iconBg) {
                    iconBg.classList.remove('bg-blue-100');
                    iconBg.classList.add('bg-slate-100');
                }
                
                const title = item.querySelector('p.font-medium');
                if (title) {
                    title.classList.remove('text-slate-800');
                    title.classList.add('text-slate-500');
                }
                
                const unreadDot = item.querySelector('.w-2.h-2.bg-blue-800');
                if (unreadDot) {
                    unreadDot.remove();
                }
            }
            
            // Update unread count
            updateUnreadCount();
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
    });
}

function markAllAsRead() {
    // Make AJAX call to mark all as read
    fetch('{{ route("notifications.mark-all-read") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mark all as read visually
            const items = document.querySelectorAll('.notification-item');
            items.forEach(item => {
                if (item.getAttribute('data-read') === 'false') {
                    item.classList.remove('bg-blue-50', 'hover:bg-blue-100', 'border-blue-200', 'border-l-4', 'border-l-blue-600');
                    item.classList.add('bg-white', 'hover:bg-slate-50', 'border-slate-200');
                    item.setAttribute('data-read', 'true');
                    
                    const icon = item.querySelector('.w-10.h-10 svg');
                    if (icon) {
                        icon.classList.remove('text-blue-700');
                        icon.classList.add('text-slate-500');
                    }
                    
                    const iconBg = item.querySelector('.w-10.h-10');
                    if (iconBg) {
                        iconBg.classList.remove('bg-blue-100');
                        iconBg.classList.add('bg-slate-100');
                    }
                    
                    const title = item.querySelector('p.font-medium');
                    if (title) {
                        title.classList.remove('text-slate-800');
                        title.classList.add('text-slate-500');
                    }
                    
                    const unreadDot = item.querySelector('.w-2.h-2.bg-blue-800');
                    if (unreadDot) {
                        unreadDot.remove();
                    }
                }
            });
            
            // Update unread count
            updateUnreadCount();
        }
    })
    .catch(error => {
        console.error('Error marking all notifications as read:', error);
    });
}

function updateUnreadCount() {
    const unreadItems = document.querySelectorAll('.notification-item[data-read="false"]');
    const count = unreadItems.length;
    
    let badge = document.querySelector('#notificationCenter .absolute');
    if (count > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium';
            document.querySelector('#notificationCenter button').appendChild(badge);
        }
        badge.textContent = count > 9 ? '9+' : count;
    } else if (badge) {
        badge.remove();
    }
}

function viewAllNotifications() {
    // Close panel and navigate to notifications page
    document.getElementById('notificationPanel').classList.add('hidden');
    // window.location.href = '/notifications'; // Uncomment when notifications page exists
    console.log('Navigate to all notifications page');
}

// Close panel when clicking outside
document.addEventListener('click', function(event) {
    const center = document.getElementById('notificationCenter');
    const panel = document.getElementById('notificationPanel');
    
    if (!center.contains(event.target) && !panel.classList.contains('hidden')) {
        panel.classList.add('hidden');
    }
});
</script> 