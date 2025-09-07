@props(['title', 'description', 'showCommitteeSelector' => false, 'showNotifications' => true, 'showUserRole' => true, 'headerData' => null])

<header class="bg-surface border-b border-border px-6 py-4">
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div>
                <h1 class="font-heading font-bold text-2xl text-text-primary">
                    {{ $title }}
                </h1>
                <p class="font-caption text-sm text-text-secondary">
                    {{ $description }}
                </p>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            @if($showCommitteeSelector && $headerData)
                <!-- Committee Selector -->
                <div class="relative" x-data="{ isOpen: false, selectedCommittee: '{{ $headerData['committees'][0]['value'] ?? '' }}' }" @click.away="isOpen = false">
                    @php $selectedCommittee = $headerData['committees'][0] ?? null; @endphp
                    @if($selectedCommittee)
                    <button @click="isOpen = !isOpen" class="w-full flex items-center justify-between p-3 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 {{ $selectedCommittee['bg_color'] }} rounded-lg flex items-center justify-center">
                                @if($selectedCommittee['icon'] === 'Shield')
                                    <svg class="w-4 h-4 {{ $selectedCommittee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                @elseif($selectedCommittee['icon'] === 'Settings')
                                    <svg class="w-4 h-4 {{ $selectedCommittee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94 1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                @elseif($selectedCommittee['icon'] === 'Target')
                                    <svg class="w-4 h-4 {{ $selectedCommittee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                @elseif($selectedCommittee['icon'] === 'Crown')
                                    <svg class="w-4 h-4 {{ $selectedCommittee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                    </svg>
                                @endif
                            </div>
                            <div class="text-left">
                                <p class="font-medium text-sm text-gray-900">{{ $selectedCommittee['label'] }}</p>
                                <p class="text-xs text-gray-500">{{ $selectedCommittee['description'] }}</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': isOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="isOpen" x-transition class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                        <div class="p-2 space-y-1">
                            @foreach($headerData['committees'] as $committee)
                                <button @click="selectedCommittee = '{{ $committee['value'] }}'; isOpen = false" class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 text-left">
                                    <div class="w-8 h-8 {{ $committee['bg_color'] }} rounded-lg flex items-center justify-center">
                                        @if($committee['icon'] === 'Shield')
                                            <svg class="w-4 h-4 {{ $committee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                        @elseif($committee['icon'] === 'Settings')
                                            <svg class="w-4 h-4 {{ $committee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94 1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        @elseif($committee['icon'] === 'Target')
                                            <svg class="w-4 h-4 {{ $committee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                            </svg>
                                        @elseif($committee['icon'] === 'Crown')
                                            <svg class="w-4 h-4 {{ $committee['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-sm text-gray-900">{{ $committee['label'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $committee['description'] }}</p>
                                    </div>
                                    @if($loop->first)
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            @endif

            @if($showNotifications && $headerData)
                <!-- Notification Center -->
                <div class="relative" x-data="{ isOpen: false }" @click.away="isOpen = false">
                    @php 
                        $unreadCount = isset($headerData['notifications']) ? collect($headerData['notifications'])->where('isRead', false)->count() : 0;
                        $totalCount = isset($headerData['notifications']) ? count($headerData['notifications']) : 0;
                    @endphp
                    <button @click="isOpen = !isOpen" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 19a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0"></path>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </button>
                    <div x-show="isOpen" x-transition class="absolute top-full right-0 mt-2 w-96 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                        <div class="flex items-center justify-between p-4 border-b border-gray-200">
                            <div>
                                <h3 class="font-semibold text-lg text-gray-900">Notifications</h3>
                                <p class="text-xs text-gray-500">{{ $unreadCount }} non lues sur {{ $totalCount }}</p>
                            </div>
                            @if($unreadCount > 0)
                                <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Tout marquer lu</button>
                            @endif
                        </div>
                        <div class="flex border-b border-gray-200">
                            <button class="flex-1 px-4 py-3 text-sm font-medium text-blue-600 border-b-2 border-blue-600 bg-blue-50">Toutes ({{ $totalCount }})</button>
                            <button class="flex-1 px-4 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">Non lues ({{ $unreadCount }})</button>
                            @php $highPriorityCount = isset($headerData['notifications']) ? collect($headerData['notifications'])->where('priority', 'high')->count() : 0; @endphp
                            <button class="flex-1 px-4 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">Priorité ({{ $highPriorityCount }})</button>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            @if(!isset($headerData['notifications']) || count($headerData['notifications']) === 0)
                                <div class="p-8 text-center">
                                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 19a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0"></path>
                                    </svg>
                                    <p class="text-sm text-gray-500">Aucune notification</p>
                                </div>
                            @else
                                <div class="space-y-1 p-2">
                                    @foreach(isset($headerData['notifications']) ? $headerData['notifications'] : [] as $notification)
                                        @php
                                            $priorityColors = [
                                                'high' => 'text-red-500',
                                                'medium' => 'text-yellow-500',
                                                'low' => 'text-gray-400'
                                            ];
                                            $priorityColor = $priorityColors[$notification['priority']] ?? 'text-gray-400';
                                            $isUnread = !$notification['isRead'];
                                            $borderClass = $isUnread ? 'border-l-2 border-blue-600 bg-blue-50' : '';
                                        @endphp
                                        <div class="p-3 rounded-lg hover:bg-gray-50 cursor-pointer {{ $borderClass }}">
                                            <div class="flex items-start space-x-3">
                                                <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $isUnread ? 'bg-blue-100' : 'bg-gray-100' }}">
                                                    @if($notification['type'] === 'document')
                                                        <svg class="w-4 h-4 {{ $isUnread ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                        </svg>
                                                    @elseif($notification['type'] === 'meeting')
                                                        <svg class="w-4 h-4 {{ $isUnread ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                    @elseif($notification['type'] === 'action')
                                                        <svg class="w-4 h-4 {{ $isUnread ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                                        </svg>
                                                    @elseif($notification['type'] === 'approval')
                                                        <svg class="w-4 h-4 {{ $isUnread ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    @elseif($notification['type'] === 'system')
                                                        <svg class="w-4 h-4 {{ $isUnread ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94 1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <p class="font-medium text-sm {{ $isUnread ? 'text-gray-900' : 'text-gray-600' }}">{{ $notification['title'] }}</p>
                                                        <div class="flex items-center space-x-1">
                                                            <svg class="w-3 h-3 {{ $priorityColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                            </svg>
                                                            @if($isUnread)
                                                                <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <p class="text-xs text-gray-600 mb-2 line-clamp-2">{{ $notification['message'] }}</p>
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-xs text-gray-500">{{ $notification['timestamp']->diffForHumans() }}</span>
                                                        @if($notification['committee'])
                                                            <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600">{{ $notification['committee'] }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="p-3 border-t border-gray-200">
                            <button class="w-full text-blue-600 hover:text-blue-700 text-sm font-medium">Voir toutes les notifications</button>
                        </div>
                    </div>
                </div>
            @endif

            @if($showUserRole && $headerData)
                <!-- User Role Indicator -->
                <div class="relative" x-data="{ isOpen: false }" @click.away="isOpen = false">
                    <div class="flex items-center space-x-3 p-3 bg-white border border-gray-300 rounded-lg">
                        <div class="relative">
                            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-red-600 rounded-full flex items-center justify-center border-2 border-white">
                                <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-gray-900 truncate">{{ $headerData['user']['name'] }}</p>
                            <p class="text-xs text-gray-500 truncate">Administrateur</p>
                        </div>
                        <button @click="isOpen = !isOpen" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>
                    </div>
                    <div x-show="isOpen" x-transition class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                        <div class="p-2 space-y-1">
                            @if(auth()->user() && auth()->user()->isAdmin())
                                <a href="/admin/access-requests" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-colors text-left hover:bg-gray-50">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v4a1 1 0 001 1h3m10-5h2a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2"></path>
                                    </svg>
                                    <span class="text-sm text-gray-900">Administration</span>
                                </a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-colors text-left hover:bg-gray-50">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span class="text-sm text-gray-900">Profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-colors text-left hover:bg-gray-50">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span class="text-sm text-gray-900">Se déconnecter</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</header> 