@extends('layouts.app')

@section('content')



@php
    $typeColors = [
        'audit' => 'text-blue-600 bg-blue-100',
        'governance' => 'text-green-600 bg-green-100',
        'strategic' => 'text-purple-600 bg-purple-100',
        'board' => 'text-amber-600 bg-amber-100',
    ];
    $typeIcons = [
        'audit' => 'M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z', // shield
        'governance' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z', // settings (exemple)
        'strategic' => 'M12 2v20M2 12h20', // target (exemple)
        'board' => 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z', // crown (exemple)
    ];
    
    // Données du header pour éviter l'erreur
    $headerData = [
        'committees' => [
            [
                'value' => 'audit',
                'label' => 'Comité d\'Audit',
                'icon' => 'Shield',
                'description' => 'Contrôle et supervision financière',
                'color' => 'text-blue-600',
                'bg_color' => 'bg-blue-100',
                'iconPath' => 'M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z'
            ],
            [
                'value' => 'governance',
                'label' => 'Comité de Gouvernance',
                'icon' => 'Settings',
                'description' => 'Politiques et procédures',
                'color' => 'text-green-600',
                'bg_color' => 'bg-green-100',
                'iconPath' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z'
            ],
            [
                'value' => 'strategic',
                'label' => 'Comité des Orientations Stratégiques',
                'icon' => 'Target',
                'description' => 'Vision et stratégie long terme',
                'color' => 'text-purple-600',
                'bg_color' => 'bg-purple-100',
                'iconPath' => 'M12 2v20M2 12h20'
            ],
            [
                'value' => 'board',
                'label' => 'Conseil d\'Administration',
                'icon' => 'Crown',
                'description' => 'Direction exécutive',
                'color' => 'text-amber-600',
                'bg_color' => 'bg-amber-100',
                'iconPath' => 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z'
            ]
        ],
        'notifications' => [
            [
                'id' => 1,
                'type' => 'document',
                'title' => 'Nouveau document ajouté',
                'message' => 'Rapport d\'audit Q4 2024 disponible pour révision',
                'timestamp' => now()->subHours(2),
                'isRead' => false,
                'priority' => 'high',
                'committee' => 'audit'
            ],
            [
                'id' => 2,
                'type' => 'meeting',
                'title' => 'Réunion programmée',
                'message' => 'Comité de Gouvernance - 25 juillet 2025 à 14h00',
                'timestamp' => now()->subHours(3),
                'isRead' => false,
                'priority' => 'medium',
                'committee' => 'governance'
            ],
            [
                'id' => 3,
                'type' => 'action',
                'title' => 'Action en retard',
                'message' => 'Révision des politiques de sécurité - Échéance dépassée',
                'timestamp' => now()->subHours(4),
                'isRead' => false,
                'priority' => 'high',
                'committee' => 'board'
            ],
            [
                'id' => 4,
                'type' => 'approval',
                'title' => 'Approbation requise',
                'message' => 'Budget 2025 en attente de validation',
                'timestamp' => now()->subHours(5),
                'isRead' => true,
                'priority' => 'medium',
                'committee' => 'strategic'
            ],
            [
                'id' => 5,
                'type' => 'system',
                'title' => 'Mise à jour système',
                'message' => 'Maintenance programmée le 22 juillet de 02h00 à 04h00',
                'timestamp' => now()->subHours(6),
                'isRead' => true,
                'priority' => 'low',
                'committee' => null
            ]
        ],
        'user' => [
            'name' => auth()->user()->name ?? 'Utilisateur',
            'role' => 'admin',
            'avatar' => null
        ]
    ];
    
    // Variables temporaires pour éviter les erreurs
    $committees = collect([]);
    $actions = collect([]);
    $documents = collect([]);
    $meetings = collect([]);
@endphp
<div class="flex flex-col gap-8 p-0 bg-gray-50 min-h-screen">
    <!-- NOUVEAU HEADER AVEC DESIGN REACT EXACT -->
    <header class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center space-x-4">
                <div>
                    <h1 class="font-bold text-2xl text-gray-900">
                        Tableau de Bord Exécutif
                    </h1>
                    <p class="text-sm text-gray-600">
                        Vue d'ensemble stratégique et métriques de gouvernance
                    </p>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Committee Selector -->
                <div x-data="committeeSelector()" class="relative w-80" @click.away="open = false">
                    <button @click="open = !open" class="w-full flex items-center justify-between p-3 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="selectedCommittee.bg_color">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" :class="selectedCommittee.color" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path :d="selectedCommittee.iconPath"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <p class="font-medium text-sm text-gray-900" x-text="selectedCommittee.label"></p>
                                <p class="text-xs text-gray-500" x-text="selectedCommittee.description"></p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    
                    <div x-show="open" x-transition class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-300 rounded-lg shadow-lg z-50">
                        <div class="p-2 space-y-1">
                            <template x-for="committee in committees" :key="committee.value">
                                <button @click="selectCommittee(committee)" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-colors text-left hover:bg-gray-50" :class="committee.value === selectedCommittee.value ? 'bg-blue-50 border border-blue-200' : ''">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="committee.bg_color">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" :class="committee.color" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path :d="committee.iconPath"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-medium text-sm text-gray-900" x-text="committee.label"></p>
                                        <p class="text-xs text-gray-500" x-text="committee.description"></p>
                                    </div>
                                    <template x-if="committee.value === selectedCommittee.value">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </template>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

            <!-- Notification Center -->
            <div class="relative" x-data="notificationCenter()" @click.away="isOpen = false">
                <button @click="togglePanel" class="relative p-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 19a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0"></path>
                    </svg>
                    <template x-if="unreadCount() > 0">
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                            <span x-text="unreadCount() > 9 ? '9+' : unreadCount()"></span>
                        </span>
                    </template>
                </button>
                <!-- Notification Panel -->
                <div x-show="isOpen" x-transition class="absolute top-full right-0 mt-2 w-96 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                    <!-- Header -->
                    <div class="flex items-center justify-between p-4 border-b border-gray-200">
                        <div>
                            <h3 class="font-semibold text-lg text-gray-900">Notifications</h3>
                            <p class="text-xs text-gray-500" x-text="`${unreadCount()} non lues sur ${notifications.length}`"></p>
                        </div>
                        <template x-if="unreadCount() > 0">
                            <button @click="markAllAsRead" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Tout marquer lu</button>
                        </template>
                    </div>
                    <!-- Filter Tabs -->
                    <div class="flex border-b border-gray-200">
                        <button @click="filter = 'all'" :class="filter === 'all' ? 'text-blue-600 border-blue-600 bg-blue-50' : 'text-gray-500'" class="flex-1 px-4 py-3 text-sm font-medium border-b-2">Toutes (<span x-text="notifications.length"></span>)</button>
                        <button @click="filter = 'unread'" :class="filter === 'unread' ? 'text-blue-600 border-blue-600 bg-blue-50' : 'text-gray-500'" class="flex-1 px-4 py-3 text-sm font-medium border-b-2">Non lues (<span x-text="unreadCount()"></span>)</button>
                        <button @click="filter = 'priority'" :class="filter === 'priority' ? 'text-blue-600 border-blue-600 bg-blue-50' : 'text-gray-500'" class="flex-1 px-4 py-3 text-sm font-medium border-b-2">Priorité (<span x-text="notifications.filter(n => n.priority === 'high').length"></span>)</button>
                    </div>
        <!-- Notifications List -->
        <div class="max-h-96 overflow-y-auto">
            <template x-if="filteredNotifications().length === 0">
                <div class="p-8 text-center">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 19a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0"></path>
                    </svg>
                    <p class="text-sm text-gray-500">Aucune notification</p>
                </div>
            </template>
            <template x-for="notification in filteredNotifications()" :key="notification.id">
                <div @click="markAsRead(notification.id)" class="p-3 rounded-lg hover:bg-gray-50 cursor-pointer transition-all duration-200" :class="{'border-l-2 border-blue-600 bg-blue-50': !notification.isRead}">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" :class="!notification.isRead ? 'bg-blue-100' : 'bg-gray-100'">
                            <!-- Document Icon -->
                            <template x-if="notification.type === 'document'">
                                <svg class="w-4 h-4" :class="!notification.isRead ? 'text-blue-600' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </template>
                            <!-- Meeting Icon -->
                            <template x-if="notification.type === 'meeting'">
                                <svg class="w-4 h-4" :class="!notification.isRead ? 'text-blue-600' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </template>
                            <!-- Action Icon -->
                            <template x-if="notification.type === 'action'">
                                <svg class="w-4 h-4" :class="!notification.isRead ? 'text-blue-600' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </template>
                            <!-- Approval Icon -->
                            <template x-if="notification.type === 'approval'">
                                <svg class="w-4 h-4" :class="!notification.isRead ? 'text-blue-600' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </template>
                            <!-- System Icon -->
                            <template x-if="notification.type === 'system'">
                                <svg class="w-4 h-4" :class="!notification.isRead ? 'text-blue-600' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </template>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <p class="font-medium text-sm" :class="!notification.isRead ? 'text-gray-900' : 'text-gray-600'" x-text="notification.title"></p>
                                <div class="flex items-center space-x-1">
                                    <svg class="w-3 h-3" :class="priorityColor(notification.priority)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    <template x-if="!notification.isRead">
                                        <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                                    </template>
                                </div>
                            </div>
                            <p class="text-xs text-gray-600 mb-2 line-clamp-2" x-text="notification.message"></p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500" x-text="formatTimestamp(notification.timestamp)"></span>
                                <template x-if="notification.committee">
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600 capitalize" x-text="notification.committee"></span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <!-- Footer -->
        <div class="p-3 border-t border-gray-200">
            <button class="w-full text-blue-600 hover:text-blue-700 text-sm font-medium transition-colors">
                Voir toutes les notifications
            </button>
        </div>
    </div>
</div>
               

                <!-- User Role Indicator -->
                <div x-data="{ open: false }" class="relative" @click.away="open = false">
                    <button @click="open = !open" class="flex items-center space-x-3 p-3 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div class="relative">
                            <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full flex items-center justify-center bg-red-500 border-2 border-white">
                                <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-sm text-gray-900 truncate">
                                {{ $headerData['user']['name'] }}
                            </p>
                            <p class="text-xs text-gray-500 truncate">
                                Administrateur
                            </p>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="absolute right-0 top-full mt-2 w-48 bg-white border border-gray-300 rounded-lg shadow-lg z-50">
                        <div class="p-2 space-y-1">
                            @if(auth()->user() && auth()->user()->isAdmin())
                                <a href="/admin/access-requests" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-colors text-left hover:bg-gray-50">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v4a1 1 0 001 1h3m10-5h2a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2" />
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
                                    <span class="text-sm text-gray-900">Déconnexion</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Quick Action Toolbar - Exact React Style -->
    <div class="w-full max-w-7xl mx-auto mb-6">
        <div class="bg-white border border-gray-200 rounded-lg p-4" x-data="quickActionToolbar()">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                    <h3 class="font-semibold text-lg text-slate-800">Actions Rapides</h3>
                    <span class="text-xs text-slate-500 bg-slate-100 px-2 py-1 rounded-full">
                        Raccourcis: Ctrl+A, M, N, O, E, B
                    </span>
                </div>
                <button
                    @click="isExpanded = !isExpanded"
                    class="flex items-center space-x-2 px-3 py-1.5 border border-slate-200 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                >
                    <span x-text="isExpanded ? 'Réduire' : 'Développer'"></span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isExpanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>

            <div class="grid transition-all duration-300" :class="isExpanded ? 'grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3' : 'grid-cols-3 md:grid-cols-6 gap-2'">
                <template x-for="action in actions" :key="action.id">
                    <div class="relative group">
                        <button
                            @click="handleAction(action.id)"
                            class="w-full flex flex-col items-center space-y-2 p-3 h-auto hover:bg-slate-50 transition-all duration-200 rounded-lg relative"
                            :class="isExpanded ? 'min-h-[80px]' : 'min-h-[60px]'"
                        >
                            <div class="relative">
                                <!-- CheckCircle Icon -->
                                <template x-if="action.icon === 'CheckCircle'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </template>
                                <!-- Calendar Icon -->
                                <template x-if="action.icon === 'Calendar'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </template>
                                <!-- Plus Icon -->
                                <template x-if="action.icon === 'Plus'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </template>
                                <!-- Download Icon -->
                                <template x-if="action.icon === 'Download'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </template>
                                <!-- Edit Icon -->
                                <template x-if="action.icon === 'Edit'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </template>
                                <!-- Bell Icon -->
                                <template x-if="action.icon === 'Bell'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                                    </svg>
                                </template>
                                <!-- AlertTriangle Icon -->
                                <template x-if="action.icon === 'AlertTriangle'">
                                    <svg class="w-6 h-6" :class="action.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </template>
                                
                                <!-- Count Badge -->
                                <template x-if="action.count">
                                    <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium" x-text="action.count > 9 ? '9+' : action.count"></span>
                                </template>
                            </div>
                            <template x-if="isExpanded">
                                <span class="text-xs font-medium text-center leading-tight text-slate-800" x-text="action.label"></span>
                            </template>
                        </button>

                        <!-- Tooltip for collapsed state -->
                        <template x-if="!isExpanded">
                            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 bg-slate-800 text-white px-2 py-1 rounded-md text-xs opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-50">
                                <span x-text="action.label"></span>
                                <template x-if="action.shortcut">
                                    <span class="ml-2 text-slate-300" x-text="'(' + action.shortcut + ')'"></span>
                                </template>
                            </div>
                        </template>

                        <!-- Keyboard shortcut indicator -->
                        <template x-if="isExpanded && action.shortcut">
                            <div class="absolute top-1 right-1 bg-slate-100 text-slate-500 px-1 py-0.5 rounded text-xs font-mono" x-text="action.shortcut.replace('Ctrl+', '⌘')"></div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Keyboard shortcuts help -->
            <template x-if="isExpanded">
                <div class="mt-4 pt-4 border-t border-slate-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                <line x1="8" y1="21" x2="16" y2="21"></line>
                                <line x1="12" y1="17" x2="12" y2="21"></line>
                            </svg>
                            <span class="text-xs text-slate-500">Raccourcis clavier disponibles</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-slate-500">Navigation: 1-4 (Comités), J/K (Actions)</span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
    <!-- MAIN DASHBOARD CONTENT -->
    <div class="w-full max-w-7xl mx-auto">
        <!-- Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Committee Activity Summary - Style React exact -->
            <div class="lg:row-span-2">
                <div class="bg-white border border-gray-200 rounded-lg p-6 h-full" x-data="committeeActivity()">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-semibold text-lg text-slate-800">
                            Activité des Comités
                        </h3>
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>

                    <div class="space-y-4">
                        <template x-for="committee in committees" :key="committee.id">
                            <div 
                                @click="selectCommittee(committee.id)"
                                class="p-4 rounded-lg border transition-all duration-200 cursor-pointer"
                                :class="selectedCommittee === committee.id 
                                    ? 'border-blue-800 bg-blue-800/5' 
                                    : 'border-slate-200 hover:border-blue-800/50 hover:bg-slate-100/50'"
                            >
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div 
                                            class="w-10 h-10 rounded-lg flex items-center justify-center"
                                            :class="selectedCommittee === committee.id 
                                                ? 'bg-blue-800 text-white' 
                                                : 'bg-slate-100'"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path :d="committee.iconPath"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-sm text-slate-800" x-text="committee.name"></h4>
                                            <p class="text-xs text-slate-500" x-text="committee.description"></p>
                                        </div>
                                    </div>
                                    <div 
                                        class="px-2 py-1 rounded-full text-xs font-medium"
                                        :class="committee.status === 'active' 
                                            ? 'text-emerald-600 bg-emerald-600/10' 
                                            : committee.status === 'pending' 
                                            ? 'text-amber-600 bg-amber-600/10' 
                                            : committee.status === 'overdue'
                                            ? 'text-red-600 bg-red-600/10'
                                            : 'text-slate-500 bg-slate-500/10'"
                                        x-text="committee.statusLabel"
                                    ></div>
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <div class="text-center">
                                        <div class="flex items-center justify-center space-x-1 mb-1">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <span class="font-bold text-lg text-slate-800" x-text="committee.meetings.upcoming"></span>
                                        </div>
                                        <p class="text-xs text-slate-500">Réunions</p>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="flex items-center justify-center space-x-1 mb-1">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <polyline points="9 11 12 14 22 4"></polyline>
                                                <path d="M21 4L12 13l-5-5"></path>
                                            </svg>
                                            <span class="font-bold text-lg text-amber-600" x-text="committee.actions.pending"></span>
                                        </div>
                                        <p class="text-xs text-slate-500">Actions</p>
                                    </div>
                                    
                                    <div class="text-center">
                                        <div class="flex items-center justify-center space-x-1 mb-1">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                                <polyline points="10 9 9 9 8 9"></polyline>
                                            </svg>
                                            <span class="font-bold text-lg text-sky-500" x-text="committee.documents.pending"></span>
                                        </div>
                                        <p class="text-xs text-slate-500">Documents</p>
                                    </div>
                                </div>

                                <template x-if="committee.lastActivity">
                                    <div class="mt-3 pt-3 border-t border-slate-200">
                                        <p class="text-xs text-slate-500">
                                            Dernière activité: <span x-text="committee.lastActivity"></span>
                                        </p>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Personal Action Items - Style React exact -->
            <div class="lg:row-span-2">
                <div class="bg-white border border-gray-200 rounded-lg p-6 h-full flex flex-col" x-data="personalActions()">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-semibold text-lg text-slate-800">
                            Mes Actions Prioritaires
                        </h3>
                        <div class="flex bg-slate-100 rounded-lg p-1">
                            <template x-for="tab in tabs" :key="tab.key">
                                <button
                                    @click="activeFilter = tab.key"
                                    class="px-3 py-1 rounded-md text-xs font-medium transition-all duration-200"
                                    :class="activeFilter === tab.key 
                                        ? 'bg-blue-800 text-white' 
                                        : 'text-slate-500 hover:text-slate-800'"
                                >
                                    <span x-text="tab.label"></span> (<span x-text="getFilteredCount(tab.key)"></span>)
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto space-y-3">
                        <template x-for="item in filteredActions" :key="item.id">
                            <div 
                                class="p-4 rounded-lg border transition-all duration-200"
                                :class="item.status === 'overdue' 
                                    ? 'border-red-200 bg-red-50' 
                                    : item.priority === 'high' 
                                    ? 'border-amber-200 bg-amber-50' 
                                    : 'border-slate-200 hover:border-blue-800/50'"
                            >
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-start space-x-3 flex-1">
                                        <div 
                                            class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                                            :class="item.status === 'completed' ? 'bg-emerald-100' : 'bg-slate-100'"
                                        >
                                            <!-- CheckCircle icon pour completed -->
                                            <template x-if="item.status === 'completed'">
                                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </template>
                                            <!-- AlertTriangle icon pour high priority -->
                                            <template x-if="item.status !== 'completed' && item.priority === 'high'">
                                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                            </template>
                                            <!-- Clock icon pour medium priority -->
                                            <template x-if="item.status !== 'completed' && item.priority === 'medium'">
                                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12,6 12,12 16,14"></polyline>
                                                </svg>
                                            </template>
                                            <!-- Minus icon pour low priority -->
                                            <template x-if="item.status !== 'completed' && item.priority === 'low'">
                                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                </svg>
                                            </template>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-semibold text-sm text-slate-800 mb-1" x-text="item.title"></h4>
                                            <p class="text-xs text-slate-600 mb-2 line-clamp-2" x-text="item.description"></p>
                                            <div class="flex items-center space-x-4 text-xs">
                                                <span class="flex items-center space-x-1">
                                                    <!-- Building icon -->
                                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                    </svg>
                                                    <span class="text-slate-500" x-text="item.committee"></span>
                                                </span>
                                                <span class="flex items-center space-x-1">
                                                    <!-- User icon -->
                                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                    <span class="text-slate-500" x-text="item.assignee"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-col items-end space-y-2">
                                        <div 
                                            class="px-2 py-1 rounded-full text-xs font-medium"
                                            :class="getStatusColor(item.status)"
                                            x-text="item.statusLabel"
                                        ></div>
                                        <template x-if="item.status !== 'completed'">
                                            <button
                                                @click="markCompleted(item.id)"
                                                class="text-green-600 hover:text-white hover:bg-green-600 p-1 rounded transition-all duration-200"
                                            >
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                </svg>
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div 
                                        class="text-xs font-medium"
                                        :class="item.status === 'overdue' ? 'text-red-600' : 'text-gray-500'"
                                        x-text="formatDeadline(item.deadline)"
                                    ></div>
                                    <div class="flex items-center space-x-1">
                                        <div class="w-16 bg-gray-200 rounded-full h-1">
                                            <div 
                                                class="h-1 rounded-full transition-all duration-200"
                                                :class="item.status === 'completed' ? 'bg-emerald-600' : 
                                                        item.status === 'in-progress' ? 'bg-sky-500' : 'bg-amber-600'"
                                                :style="`width: ${item.progress}%`"
                                            ></div>
                                        </div>
                                        <span class="text-xs text-slate-500" x-text="item.progress + '%'"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <button
                            @click="viewAll()"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors flex items-center justify-center space-x-2"
                        >
                            <span>Voir toutes les actions</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Documents & Meetings Section - Style React exact -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Document Activity -->
            <div>
                <div class="bg-white border border-gray-200 rounded-lg p-6 h-full flex flex-col" x-data="documentActivity()">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-semibold text-lg text-slate-800">
                            Activité Documentaire
                        </h3>
                        <div class="flex bg-slate-100 rounded-lg p-1">
                            <template x-for="tab in docTabs" :key="tab.key">
                                <button
                                    @click="activeDocFilter = tab.key"
                                    class="px-3 py-1 rounded-md text-xs font-medium transition-all duration-200"
                                    :class="activeDocFilter === tab.key 
                                        ? 'bg-blue-800 text-white' 
                                        : 'text-slate-500 hover:text-slate-800'"
                                >
                                    <span x-text="tab.label"></span> (<span x-text="getDocFilteredCount(tab.key)"></span>)
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto space-y-3">
                        <template x-for="document in filteredDocuments" :key="document.id">
                            <div 
                                class="p-4 rounded-lg border transition-all duration-200"
                                :class="document.status === 'pending_approval' 
                                    ? 'border-amber-200 bg-amber-50' 
                                    : 'border-slate-200 hover:border-blue-800/50'"
                            >
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4.5 h-4.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-semibold text-sm text-slate-800 mb-1 truncate" x-text="document.title"></h4>
                                                <div class="flex items-center space-x-3 text-xs text-slate-500">
                                                    <span class="flex items-center space-x-1">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                        </svg>
                                                        <span x-text="document.committee"></span>
                                                    </span>
                                                    <span class="flex items-center space-x-1">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                        <span x-text="document.author"></span>
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <template x-if="document.status === 'pending_approval'">
                                                <div class="flex items-center space-x-1 ml-2">
                                                    <button
                                                        @click="approveDocument(document.id)"
                                                        class="text-emerald-600 hover:text-white hover:bg-emerald-600 p-1 rounded transition-all duration-200"
                                                    >
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <polyline points="20 6 9 17 4 12"></polyline>
                                                        </svg>
                                                    </button>
                                                    <button
                                                        @click="rejectDocument(document.id)"
                                                        class="text-red-600 hover:text-white hover:bg-red-600 p-1 rounded transition-all duration-200"
                                                    >
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-2">
                                                <!-- Upload icon -->
                                                <template x-if="document.lastAction === 'uploaded'">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-sky-500 bg-sky-500/10">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <!-- Edit icon -->
                                                <template x-if="document.lastAction === 'updated'">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-amber-600 bg-amber-600/10">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <!-- CheckCircle icon -->
                                                <template x-if="document.lastAction === 'approved'">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-emerald-600 bg-emerald-600/10">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <!-- Eye icon -->
                                                <template x-if="document.lastAction === 'reviewed'">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-slate-500 bg-slate-500/10">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <!-- Share icon -->
                                                <template x-if="document.lastAction === 'shared'">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-blue-800 bg-blue-800/10">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <!-- Download icon -->
                                                <template x-if="document.lastAction === 'downloaded'">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-slate-500 bg-slate-500/10">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                        </svg>
                                                    </div>
                                                </template>
                                                <span class="text-xs text-slate-500" x-text="document.actionLabel"></span>
                                            </div>
                                            
                                            <div class="flex items-center space-x-3">
                                                <span class="text-xs text-slate-500" x-text="formatTimestamp(document.timestamp)"></span>
                                                <template x-if="document.size">
                                                    <span class="text-xs text-slate-500" x-text="document.size"></span>
                                                </template>
                                            </div>
                                        </div>

                                        <template x-if="document.tags && document.tags.length > 0">
                                            <div class="flex items-center space-x-1 mt-2">
                                                <template x-for="tag in document.tags.slice(0, 3)" :key="tag">
                                                    <span class="px-2 py-1 bg-slate-100 rounded text-xs text-slate-600" x-text="tag"></span>
                                                </template>
                                                <template x-if="document.tags.length > 3">
                                                    <span class="text-xs text-slate-500" x-text="`+${document.tags.length - 3}`"></span>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <button
                            @click="viewAllDocuments()"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors flex items-center justify-center space-x-2"
                        >
                            <span>Voir tous les documents</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Upcoming Meetings Calendar -->
            <div>
                <div class="bg-white border border-gray-200 rounded-lg p-6 h-full flex flex-col" x-data="meetingsCalendar()">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-semibold text-lg text-slate-800">
                            Réunions Programmées
                        </h3>
                        <div class="flex items-center space-x-2">
                            <div class="flex bg-slate-100 rounded-lg p-1">
                                <button
                                    @click="meetingView = 'list'"
                                    class="px-3 py-1 rounded-md text-xs font-medium transition-all duration-200"
                                    :class="meetingView === 'list' 
                                        ? 'bg-blue-800 text-white' 
                                        : 'text-slate-500 hover:text-slate-800'"
                                >
                                    Liste
                                </button>
                                <button
                                    @click="meetingView = 'calendar'"
                                    class="px-3 py-1 rounded-md text-xs font-medium transition-all duration-200"
                                    :class="meetingView === 'calendar' 
                                        ? 'bg-blue-800 text-white' 
                                        : 'text-slate-500 hover:text-slate-800'"
                                >
                                    Calendrier
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto">
                        <template x-if="meetingView === 'list'">
                            <div class="space-y-3">
                                <template x-for="meeting in upcomingMeetings" :key="meeting.id">
                                    <div class="p-4 rounded-lg border border-slate-200 hover:border-blue-800/50 transition-all duration-200">
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex items-start space-x-3 flex-1">
                                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-4.5 h-4.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                                    </svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-semibold text-sm text-slate-800 mb-1" x-text="meeting.title"></h4>
                                                    <div class="flex items-center space-x-3 text-xs text-slate-500 mb-2">
                                                        <span class="flex items-center space-x-1" :class="getCommitteeColor(meeting.committee)">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                            </svg>
                                                            <span x-text="meeting.committeeName"></span>
                                                        </span>
                                                        <span class="flex items-center space-x-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            </svg>
                                                            <span x-text="meeting.location"></span>
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center space-x-4 text-xs">
                                                        <span class="flex items-center space-x-1">
                                                            <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <circle cx="12" cy="12" r="10"></circle>
                                                                <polyline points="12 6 12 12 16 14"></polyline>
                                                            </svg>
                                                            <span class="text-gray-500" x-text="formatMeetingTime(meeting.datetime)"></span>
                                                        </span>
                                                        <span class="flex items-center space-x-1">
                                                            <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                                            </svg>
                                                            <span class="text-gray-500" x-text="meeting.attendees + ' participants'"></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="flex flex-col items-end space-y-2">
                                                <div 
                                                    class="px-2 py-1 rounded-full text-xs font-medium"
                                                    :class="getPreparationStatusStyle(meeting.preparationStatus)"
                                                    x-text="getPreparationStatusLabel(meeting.preparationStatus)"
                                                ></div>
                                                <span class="text-xs text-gray-500" x-text="getDaysUntilMeeting(meeting.datetime)"></span>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-2">
                                                <div class="flex items-center space-x-1">
                                                    <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    <span class="text-xs text-gray-500" x-text="meeting.documentsCount + ' documents'"></span>
                                                </div>
                                                <div class="flex items-center space-x-1">
                                                    <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <polyline points="9 11 12 14 22 4"></polyline>
                                                        <path d="M21 4L12 13l-5-5"></path>
                                                    </svg>
                                                    <span class="text-xs text-gray-500" x-text="meeting.agendaItems + ' points'"></span>
                                                </div>
                                            </div>
                                            
                                            <div class="flex items-center space-x-1">
                                                <button
                                                    @click="prepareMeeting(meeting.id)"
                                                    class="text-blue-600 hover:text-white hover:bg-blue-600 p-1 rounded transition-all duration-200"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button
                                                    @click="joinMeeting(meeting.id)"
                                                    class="text-green-600 hover:text-white hover:bg-green-600 p-1 rounded transition-all duration-200"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <template x-if="meeting.preparationTasks && meeting.preparationTasks.length > 0">
                                            <div class="mt-3 pt-3 border-t border-slate-200">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-xs text-slate-500" x-text="`Préparation: ${meeting.preparationTasks.filter(t => t.completed).length}/${meeting.preparationTasks.length} tâches`"></span>
                                                    <div class="w-16 bg-slate-200 rounded-full h-1">
                                                        <div 
                                                            class="h-1 bg-sky-500 rounded-full transition-all duration-200"
                                                            :style="`width: ${(meeting.preparationTasks.filter(t => t.completed).length / meeting.preparationTasks.length) * 100}%`"
                                                        ></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-if="meetingView === 'calendar'">
                            <div class="h-full flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <p class="text-sm text-slate-500 mb-4">Vue calendrier en développement</p>
                                    <button
                                        @click="meetingView = 'list'"
                                        class="px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                    >
                                        Retour à la liste
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-200">
                        <button
                            @click="openFullCalendar()"
                            class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors flex items-center justify-center space-x-2"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span>Ouvrir le calendrier complet</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <!-- System Status Section - React Style -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <!-- System Status Indicator -->
            <div class="bg-white border border-gray-200 rounded-lg p-4 cursor-pointer hover:border-blue-800/50 transition-all duration-200" x-data="systemStatusIndicator()" @click="handleStatusClick()">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <!-- Operational icon -->
                        <template x-if="systemStatus.overall === 'operational'">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </template>
                        <!-- Degraded icon -->
                        <template x-if="systemStatus.overall === 'degraded'">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </template>
                        <!-- Outage icon -->
                        <template x-if="systemStatus.overall === 'outage'">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </template>
                        <!-- Maintenance icon -->
                        <template x-if="systemStatus.overall === 'maintenance'">
                            <svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </template>
                        <h4 class="font-semibold text-sm text-slate-800">État du Système</h4>
                    </div>
                    <div class="px-2 py-1 rounded-full text-xs font-medium" :class="getStatusColor(systemStatus.overall) + ' bg-current/10'" x-text="getStatusLabel(systemStatus.overall)"></div>
                </div>

                <div class="space-y-2 mb-4">
                    <template x-for="service in systemStatus.services.slice(0, 3)" :key="service.name">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <!-- Service Operational icon -->
                                <template x-if="service.status === 'operational'">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </template>
                                <!-- Service Degraded icon -->
                                <template x-if="service.status === 'degraded'">
                                    <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </template>
                                <!-- Service Outage icon -->
                                <template x-if="service.status === 'outage'">
                                    <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </template>
                                <!-- Service Maintenance icon -->
                                <template x-if="service.status === 'maintenance'">
                                    <svg class="w-3 h-3 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </template>
                                <span class="text-xs text-slate-800" x-text="service.name"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs text-slate-500" x-text="formatUptime(service.uptime)"></span>
                                <span class="text-xs text-slate-500" x-text="formatResponseTime(service.responseTime)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-200">
                    <div class="flex items-center space-x-3">
                        <template x-for="(status, key) in systemStatus.integrations" :key="key">
                            <div class="flex items-center space-x-1">
                                <!-- Integration Active icon -->
                                <template x-if="status">
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </template>
                                <!-- Integration Inactive icon -->
                                <template x-if="!status">
                                    <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </template>
                                <span class="text-xs text-slate-500 capitalize" x-text="key"></span>
                            </div>
                        </template>
                    </div>
                    <span class="text-xs text-slate-500" x-text="'MAJ: ' + formatTime(systemStatus.lastUpdate)"></span>
                </div>
            </div>

            <!-- Integrations Status -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-sm text-gray-900">Intégrations</h4>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-900">Calendrier Outlook</span>
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-900">Active Directory</span>
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-900">Serveur Email</span>
                        <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-sm text-gray-900">Statistiques Rapides</h4>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-900">Utilisateurs actifs</span>
                        <span class="text-xs text-blue-600 font-semibold">127</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-900">Documents traités</span>
                        <span class="text-xs text-green-600 font-semibold">89</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-900">Actions en cours</span>
                        <span class="text-xs text-yellow-600 font-semibold">23</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Les autres sections du dashboard suivront ici -->
</div>

<script>

// Variable globale pour le comité sélectionné
window.selectedCommittee = 'audit';

// Fonction pour mettre à jour le dashboard selon le comité sélectionné
function updateDashboardForCommittee(committeeId) {
    // Mettre à jour toutes les sections du dashboard
    console.log('Mise à jour du dashboard pour le comité:', committeeId);
    
    // Mettre à jour l'indicateur visuel du comité sélectionné
    updateCommitteeIndicator(committeeId);
    
    // Déclencher un événement personnalisé pour notifier les autres composants
    window.dispatchEvent(new CustomEvent('committeeChanged', { 
        detail: { committeeId: committeeId } 
    }));
}

// Fonction pour mettre à jour l'indicateur visuel du comité
function updateCommitteeIndicator(committeeId) {
    const committeeNames = {
        'audit': 'Comité d\'Audit',
        'governance': 'Comité de Gouvernance', 
        'strategic': 'Comité des Orientations Stratégiques',
        'board': 'Conseil d\'Administration'
    };
    
    // Mettre à jour le titre de la page si il existe
    const pageTitle = document.querySelector('h1');
    if (pageTitle && pageTitle.textContent.includes('Dashboard')) {
        pageTitle.innerHTML = `Dashboard - ${committeeNames[committeeId] || 'Comité'}`;
    }
    
    // Mettre à jour les sections qui affichent le comité
    const committeeElements = document.querySelectorAll('[data-committee]');
    committeeElements.forEach(element => {
        element.textContent = committeeNames[committeeId] || 'Comité';
    });
}

// Fonction Alpine.js pour le Committee Selector
function committeeSelector() {
    const committees = [
        {
            value: 'audit',
            label: 'Comité d\'Audit',
            icon: 'Shield',
            description: 'Contrôle et supervision financière',
            color: 'text-blue-600',
            bg_color: 'bg-blue-100',
            iconPath: 'M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z'
        },
        {
            value: 'governance',
            label: 'Comité de Gouvernance',
            icon: 'Settings',
            description: 'Politiques et procédures',
            color: 'text-green-600',
            bg_color: 'bg-green-100',
            iconPath: 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z'
        },
        {
            value: 'strategic',
                            label: 'Comité des Orientations Stratégiques',
            icon: 'Target',
            description: 'Vision et stratégie long terme',
            color: 'text-purple-600',
            bg_color: 'bg-purple-100',
            iconPath: 'M12 2v20M2 12h20'
        },
        {
            value: 'board',
            label: 'Conseil d\'Administration',
            icon: 'Crown',
            description: 'Direction exécutive',
            color: 'text-amber-600',
            bg_color: 'bg-amber-100',
            iconPath: 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z'
        }
    ];
    
    return {
        open: false,
        committees: committees,
        selectedCommittee: committees.length > 0 ? committees[0] : null, // Comité d'Audit par défaut
        selectCommittee(committee) {
            this.selectedCommittee = committee;
            this.open = false;
            window.selectedCommittee = committee.value;
            
            // Appel AJAX pour sélectionner le comité côté serveur
            fetch('{{ route("committee.select") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ committee_id: committee.value })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Comité sélectionné:', committee.label);
                    // Mettre à jour toutes les sections du dashboard
                    updateDashboardForCommittee(committee.value);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        }
    };
}

// Fonction Alpine.js pour le Notification Center
function notificationCenter() {
    // Données de notifications améliorées
    const notifications = [
        {
            id: 1,
            type: 'document',
            title: 'Nouveau document ajouté',
            message: 'Rapport d\'audit Q4 2024 disponible pour révision',
            timestamp: '2025-07-20T19:30:00Z',
            isRead: false,
            priority: 'high',
            committee: 'audit'
        },
        {
            id: 2,
            type: 'meeting',
            title: 'Réunion programmée',
            message: 'Comité de Gouvernance - 25 juillet 2025 à 14h00',
            timestamp: '2025-07-20T16:45:00Z',
            isRead: false,
            priority: 'medium',
            committee: 'governance'
        },
        {
            id: 3,
            type: 'action',
            title: 'Action en retard',
            message: 'Révision des politiques de sécurité - Échéance dépassée',
            timestamp: '2025-07-20T18:45:00Z',
            isRead: false,
            priority: 'high',
            committee: 'board'
        },
        {
            id: 4,
            type: 'approval',
            title: 'Approbation requise',
            message: 'Budget 2025 en attente de validation',
            timestamp: '2025-07-20T17:20:00Z',
            isRead: true,
            priority: 'medium',
            committee: 'strategic'
        },
        {
            id: 5,
            type: 'system',
            title: 'Mise à jour système',
            message: 'Maintenance programmée le 22 juillet de 02h00 à 04h00',
            timestamp: '2025-07-20T16:00:00Z',
            isRead: true,
            priority: 'low',
            committee: null
        }
    ];
    
    return {
        isOpen: false,
        filter: 'all',
        notifications: notifications,
        togglePanel() { 
            this.isOpen = !this.isOpen; 
        },
        unreadCount() { 
            return this.notifications.filter(n => !n.isRead).length; 
        },
        filteredNotifications() {
            if (this.filter === 'all') return this.notifications;
            if (this.filter === 'unread') return this.notifications.filter(n => !n.isRead);
            if (this.filter === 'priority') return this.notifications.filter(n => n.priority === 'high');
            return this.notifications;
        },
        markAllAsRead() {
            this.notifications.forEach(n => n.isRead = true);
            // Appel AJAX pour marquer tout comme lu côté serveur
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
                    console.log('Toutes les notifications marquées comme lues');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        },
        markAsRead(id) {
            const notif = this.notifications.find(n => n.id === id);
            if (notif) notif.isRead = true;
            // Appel AJAX pour marquer comme lu côté serveur
            fetch(`{{ route("notifications.mark-read", ["id" => ":id"]) }}`.replace(':id', id), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Notification marquée comme lue');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        },
        priorityColor(priority) {
            return {
                high: 'text-red-500',
                medium: 'text-yellow-500',
                low: 'text-gray-400'
            }[priority] || 'text-gray-400';
        },
        formatTimestamp(ts) {
            // Conversion du timestamp Laravel en date JavaScript
            const date = new Date(ts);
            const now = new Date();
            const diff = Math.floor((now - date) / 60000); // différence en minutes
            
            if (diff < 60) return `Il y a ${diff} min`;
            if (diff < 1440) return `Il y a ${Math.floor(diff/60)}h`;
            return date.toLocaleDateString('fr-FR', { 
                day: '2-digit', 
                month: 'short', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        }
    };
}

// Fonctionnalités du header
function markAllAsRead() {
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
            // Recharger la page ou mettre à jour l'interface
            location.reload();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}

function markNotificationAsRead(id) {
    fetch(`{{ route("notifications.mark-read", ["id" => ":id"]) }}`.replace(':id', id), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour l'interface
            const notification = document.querySelector(`[data-notification-id="${id}"]`);
            if (notification) {
                notification.classList.remove('bg-muted/50');
                const unreadDot = notification.querySelector('.unread-dot');
                if (unreadDot) {
                    unreadDot.remove();
                }
            }
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}

function selectCommittee(committeeId) {
    window.selectedCommittee = committeeId;
    
    fetch('{{ route("committee.select") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ committee_id: committeeId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Comité sélectionné:', committeeId);
            // Mettre à jour toutes les sections du dashboard
            updateDashboardForCommittee(committeeId);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}

function changeUserRole(roleId) {
    fetch('{{ route("user.change-role") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ role_id: roleId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour l'interface ou recharger la page
            location.reload();
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
    });
}

// Fonctions Alpine.js pour les composants du dashboard
function committeeActivity() {
    return {
        selectedCommittee: window.selectedCommittee || 'audit',
        committees: [
            {
                id: 'audit',
                name: 'Comité d\'Audit',
                description: 'Contrôle et supervision financière',
                status: 'active',
                statusLabel: 'Actif',
                iconPath: 'M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z',
                meetings: { upcoming: 2, total: 12 },
                actions: { pending: 5, completed: 18 },
                documents: { pending: 3, total: 45 },
                lastActivity: 'Il y a 2 heures'
            },
            {
                id: 'governance',
                name: 'Comité de Gouvernance',
                description: 'Politiques et procédures',
                status: 'active',
                statusLabel: 'Actif',
                iconPath: 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z',
                meetings: { upcoming: 1, total: 8 },
                actions: { pending: 3, completed: 22 },
                documents: { pending: 1, total: 38 },
                lastActivity: 'Il y a 4 heures'
            },
            {
                id: 'strategic',
                name: 'Comité des Orientations Stratégiques',
                description: 'Vision et stratégie long terme',
                status: 'pending',
                statusLabel: 'En attente',
                iconPath: 'M12 2v20M2 12h20',
                meetings: { upcoming: 3, total: 6 },
                actions: { pending: 8, completed: 15 },
                documents: { pending: 5, total: 28 },
                lastActivity: 'Il y a 1 jour'
            },
            {
                id: 'board',
                name: 'Conseil d\'Administration',
                description: 'Direction exécutive',
                status: 'active',
                statusLabel: 'Actif',
                iconPath: 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z',
                meetings: { upcoming: 1, total: 4 },
                actions: { pending: 2, completed: 25 },
                documents: { pending: 2, total: 52 },
                lastActivity: 'Il y a 30 minutes'
            }
        ],
        selectCommittee(committeeId) {
            this.selectedCommittee = committeeId;
            window.selectedCommittee = committeeId;
            console.log('Committee selected:', committeeId);
            
            // Appel AJAX pour sélectionner le comité côté serveur
            fetch('{{ route("committee.select") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ committee_id: committeeId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Comité sélectionné:', committeeId);
                    updateDashboardForCommittee(committeeId);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
        },
        
        init() {
            // Écouter les changements de comité depuis le sélecteur principal
            window.addEventListener('committeeChanged', (event) => {
                this.selectedCommittee = event.detail.committeeId;
            });
        }
    };
}

function personalActions() {
    return {
        activeFilter: 'all',
        tabs: [
            { key: 'all', label: 'Toutes' },
            { key: 'urgent', label: 'Urgent' },
            { key: 'pending', label: 'En attente' }
        ],
        actions: [
            {
                id: 1,
                title: 'Révision du rapport d\'audit Q4 2024',
                description: 'Examiner les conclusions et recommandations du rapport trimestriel',
                committee: 'Audit',
                assignee: 'Marie Dubois',
                priority: 'high',
                status: 'pending',
                statusLabel: 'En attente',
                deadline: '2025-07-22T17:00:00Z',
                progress: 25
            },
            {
                id: 2,
                title: 'Approbation budget formation 2025',
                description: 'Valider l\'allocation budgétaire pour les programmes de formation',
                committee: 'Gouvernance',
                assignee: 'Marie Dubois',
                priority: 'medium',
                status: 'in-progress',
                statusLabel: 'En cours',
                deadline: '2025-07-25T12:00:00Z',
                progress: 60
            },
            {
                id: 3,
                title: 'Mise à jour politique sécurité',
                description: 'Réviser les procédures de sécurité informatique',
                committee: 'Conseil',
                assignee: 'Marie Dubois',
                priority: 'high',
                status: 'overdue',
                statusLabel: 'En retard',
                deadline: '2025-07-18T15:00:00Z',
                progress: 10
            }
        ],
        get filteredActions() {
            if (this.activeFilter === 'urgent') {
                return this.actions.filter(item => item.priority === 'high' || item.status === 'overdue');
            }
            if (this.activeFilter === 'pending') {
                return this.actions.filter(item => item.status === 'pending');
            }
            return this.actions;
        },
        getFilteredCount(filter) {
            if (filter === 'urgent') {
                return this.actions.filter(item => item.priority === 'high' || item.status === 'overdue').length;
            }
            if (filter === 'pending') {
                return this.actions.filter(item => item.status === 'pending').length;
            }
            return this.actions.length;
        },
        getPriorityColor(priority) {
            const colors = {
                high: 'text-red-600',
                medium: 'text-amber-600',
                low: 'text-slate-500'
            };
            return colors[priority] || 'text-slate-500';
        },
        getStatusColor(status) {
            const colors = {
                pending: 'text-amber-600 bg-amber-600/10',
                'in-progress': 'text-sky-500 bg-sky-500/10',
                completed: 'text-emerald-600 bg-emerald-600/10',
                overdue: 'text-red-600 bg-red-600/10'
            };
            return colors[status] || 'text-slate-500 bg-slate-500/10';
        },
        formatDeadline(deadline) {
            const date = new Date(deadline);
            const now = new Date();
            const diffInDays = Math.ceil((date - now) / (1000 * 60 * 60 * 24));
            
            if (diffInDays < 0) {
                return `En retard de ${Math.abs(diffInDays)} jour(s)`;
            } else if (diffInDays === 0) {
                return 'Échéance aujourd\'hui';
            } else if (diffInDays === 1) {
                return 'Échéance demain';
            } else {
                return `Dans ${diffInDays} jour(s)`;
            }
        },
        markCompleted(itemId) {
            const item = this.actions.find(a => a.id === itemId);
            if (item) {
                item.status = 'completed';
                item.statusLabel = 'Terminé';
                item.progress = 100;
            }
            console.log('Action marked as completed:', itemId);
        },
        viewAll() {
            console.log('Navigate to action items page');
            // Redirection vers la page des actions
        }
    };
}

function documentActivity() {
    return {
        activeDocFilter: 'all',
        docTabs: [
            { key: 'all', label: 'Tous' },
            { key: 'pending', label: 'À approuver' },
            { key: 'recent', label: '24h' }
        ],
        documents: [
            {
                id: 1,
                title: 'Rapport d\'audit financier Q4 2024',
                committee: 'Audit',
                author: 'Jean Martin',
                status: 'pending_approval',
                lastAction: 'uploaded',
                actionLabel: 'Téléchargé par Jean Martin',
                timestamp: '2025-07-20T19:30:00Z',
                size: '2.4 MB',
                tags: ['audit', 'financier', 'Q4', 'rapport']
            },
            {
                id: 2,
                title: 'Procès-verbal réunion gouvernance - 15 juillet',
                committee: 'Gouvernance',
                author: 'Sophie Laurent',
                status: 'approved',
                lastAction: 'approved',
                actionLabel: 'Approuvé par Marie Dubois',
                timestamp: '2025-07-20T16:45:00Z',
                size: '1.8 MB',
                tags: ['pv', 'gouvernance', 'juillet']
            }
        ],
        get filteredDocuments() {
            if (this.activeDocFilter === 'pending') {
                return this.documents.filter(doc => doc.status === 'pending_approval');
            }
            if (this.activeDocFilter === 'recent') {
                return this.documents.filter(doc => new Date() - new Date(doc.timestamp) < 24 * 60 * 60 * 1000);
            }
            return this.documents;
        },
        getDocFilteredCount(filter) {
            if (filter === 'pending') {
                return this.documents.filter(doc => doc.status === 'pending_approval').length;
            }
            if (filter === 'recent') {
                return this.documents.filter(doc => new Date() - new Date(doc.timestamp) < 24 * 60 * 60 * 1000).length;
            }
            return this.documents.length;
        },
        formatTimestamp(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diffInMinutes = Math.floor((now - date) / (1000 * 60));
            
            if (diffInMinutes < 60) {
                return `Il y a ${diffInMinutes} min`;
            } else if (diffInMinutes < 1440) {
                return `Il y a ${Math.floor(diffInMinutes / 60)}h`;
            } else {
                return date.toLocaleDateString('fr-FR', { 
                    day: 'numeric', 
                    month: 'short',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        },
        getActionColor(action) {
            const colors = {
                uploaded: 'text-sky-500',
                updated: 'text-amber-600',
                approved: 'text-emerald-600',
                reviewed: 'text-slate-500',
                shared: 'text-blue-800',
                downloaded: 'text-slate-500'
            };
            return colors[action] || 'text-slate-500';
        },
        approveDocument(docId) {
            console.log('Document approved:', docId);
            
            // Demander un commentaire optionnel
            const comment = prompt('Commentaire d\'approbation (optionnel):');
            
            fetch(`/documents/${docId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ comment: comment })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour l'interface
                    this.updateDocumentStatus(docId, 'approved');
                    this.showNotification('Document approuvé avec succès', 'success');
                } else {
                    this.showNotification('Erreur lors de l\'approbation', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors de l\'approbation', 'error');
            });
        },
        
        rejectDocument(docId) {
            console.log('Document rejected:', docId);
            
            // Demander une raison obligatoire
            const reason = prompt('Raison du rejet (obligatoire):');
            if (!reason || reason.trim() === '') {
                this.showNotification('La raison du rejet est obligatoire', 'error');
                return;
            }
            
            fetch(`/documents/${docId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason: reason })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour l'interface
                    this.updateDocumentStatus(docId, 'rejected');
                    this.showNotification('Document rejeté avec succès', 'success');
                } else {
                    this.showNotification('Erreur lors du rejet', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors du rejet', 'error');
            });
        },
        
        updateDocumentStatus(docId, newStatus) {
            // Mettre à jour le statut dans la liste des documents
            const docIndex = this.documents.findIndex(doc => doc.id === docId);
            if (docIndex !== -1) {
                this.documents[docIndex].status = newStatus;
            }
        },
        
        showNotification(message, type = 'info') {
            // Créer une notification temporaire
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-500 text-white' : 
                type === 'error' ? 'bg-red-500 text-white' : 
                'bg-blue-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Supprimer après 3 secondes
            setTimeout(() => {
                notification.remove();
            }, 3000);
        },
        viewAllDocuments() {
            console.log('Navigate to documents page');
            // Redirection vers la page des documents
        }
    };
}

function meetingsCalendar() {
    return {
        meetingView: 'list',
        meetings: [
            {
                id: 1,
                title: 'Réunion Comité d\'Audit',
                committee: 'audit',
                committeeName: 'Comité d\'Audit',
                datetime: '2025-07-22T14:00:00Z',
                location: 'Salle de conférence A',
                attendees: 8,
                documentsCount: 5,
                agendaItems: 6,
                preparationStatus: 'ready',
                preparationTasks: [
                    { id: 1, title: 'Révision documents', completed: true },
                    { id: 2, title: 'Préparation présentation', completed: true },
                    { id: 3, title: 'Convocation envoyée', completed: true }
                ]
            },
            {
                id: 2,
                title: 'Conseil d\'Administration Mensuel',
                committee: 'board',
                committeeName: 'Conseil d\'Administration',
                datetime: '2025-07-25T10:00:00Z',
                location: 'Salle du conseil',
                attendees: 12,
                documentsCount: 8,
                agendaItems: 10,
                preparationStatus: 'partial',
                preparationTasks: [
                    { id: 1, title: 'Rapport financier', completed: true },
                    { id: 2, title: 'Présentation stratégie', completed: false },
                    { id: 3, title: 'Documents légaux', completed: true },
                    { id: 4, title: 'Convocation', completed: false }
                ]
            }
        ],
        get upcomingMeetings() {
            return this.meetings
                .filter(meeting => new Date(meeting.datetime) > new Date())
                .sort((a, b) => new Date(a.datetime) - new Date(b.datetime))
                .slice(0, 6);
        },
        getCommitteeColor(committee) {
            const colors = {
                audit: 'text-blue-600',
                governance: 'text-emerald-600',
                strategic: 'text-purple-600',
                board: 'text-amber-600'
            };
            return colors[committee] || 'text-slate-500';
        },
        getPreparationStatusStyle(status) {
            const styles = {
                ready: 'text-emerald-600 bg-emerald-600/10',
                partial: 'text-amber-600 bg-amber-600/10',
                pending: 'text-red-600 bg-red-600/10'
            };
            return styles[status] || 'text-slate-500 bg-slate-500/10';
        },
        getPreparationStatusLabel(status) {
            const labels = {
                ready: 'Prêt',
                partial: 'En cours',
                pending: 'À préparer'
            };
            return labels[status] || 'Inconnu';
        },
        formatMeetingTime(datetime) {
            const date = new Date(datetime);
            return date.toLocaleDateString('fr-FR', { 
                weekday: 'short',
                day: 'numeric', 
                month: 'short',
                hour: '2-digit',
                minute: '2-digit'
            });
        },
        getDaysUntilMeeting(datetime) {
            const date = new Date(datetime);
            const now = new Date();
            const diffInDays = Math.ceil((date - now) / (1000 * 60 * 60 * 24));
            
            if (diffInDays === 0) return "Aujourd'hui";
            if (diffInDays === 1) return "Demain";
            if (diffInDays < 7) return `Dans ${diffInDays} jours`;
            return `Dans ${Math.ceil(diffInDays / 7)} semaine(s)`;
        },
        prepareMeeting(meetingId) {
            console.log('Prepare meeting:', meetingId);
            // Redirection vers la préparation de réunion
        },
        joinMeeting(meetingId) {
            console.log('Join meeting:', meetingId);
            // Lancer la réunion
        },
        openFullCalendar() {
            console.log('Navigate to calendar page');
            // Redirection vers le calendrier complet
        }
    };
}

// Fonction Alpine.js pour le Quick Action Toolbar
function quickActionToolbar() {
    return {
        isExpanded: false,
        actions: [
            {
                id: 'approve-documents',
                label: 'Approuver Documents',
                icon: 'CheckCircle',
                color: 'text-emerald-600', // success color
                shortcut: 'Ctrl+A',
                count: {{ $pendingDocumentsCount ?? 0 }}
            },
            {
                id: 'schedule-meeting',
                label: 'Programmer Réunion',
                icon: 'Calendar',
                color: 'text-blue-800', // primary color
                shortcut: 'Ctrl+M',
                count: {{ $upcomingMeetingsCount ?? 0 }}
            },
            {
                id: 'create-action',
                label: 'Nouvelle Action',
                icon: 'Plus',
                color: 'text-sky-500', // accent color
                shortcut: 'Ctrl+N',
                count: null
            },
            {
                id: 'overdue-actions',
                label: 'Actions en Retard',
                icon: 'AlertTriangle',
                color: 'text-red-600', // red color for overdue
                shortcut: 'Ctrl+O',
                count: {{ $overdueActionsCount ?? 0 }}
            },
            {
                id: 'export-report',
                label: 'Exporter Rapport',
                icon: 'Download',
                color: 'text-slate-500', // text-secondary
                shortcut: 'Ctrl+E',
                count: null
            },
            {
                id: 'notifications',
                label: 'Notifications',
                icon: 'Bell',
                color: 'text-red-600', // error color
                shortcut: 'Ctrl+B',
                count: 8
            }
        ],
        init() {
            // Keyboard shortcuts
            document.addEventListener('keydown', (event) => {
                if (event.ctrlKey || event.metaKey) {
                    const shortcutMap = {
                        'a': 'approve-documents',
                        'm': 'schedule-meeting',
                        'n': 'create-action',
                        'o': 'overdue-actions',
                        'e': 'export-report',
                        'b': 'notifications'
                    };
                    
                    const actionId = shortcutMap[event.key.toLowerCase()];
                    if (actionId) {
                        event.preventDefault();
                        this.handleAction(actionId);
                        
                        // Visual feedback
                        this.showShortcutFeedback(actionId);
                    }
                }
            });
        },
        
        showShortcutFeedback(actionId) {
            // Create a temporary visual feedback
            const action = this.actions.find(a => a.id === actionId);
            if (action) {
                // Find the button element and add a highlight effect
                const buttons = document.querySelectorAll('[x-data="quickActionToolbar()"] button');
                buttons.forEach(btn => {
                    if (btn.textContent.includes(action.label)) {
                        btn.classList.add('ring-2', 'ring-blue-500', 'ring-opacity-50');
                        setTimeout(() => {
                            btn.classList.remove('ring-2', 'ring-blue-500', 'ring-opacity-50');
                        }, 1000);
                    }
                });
            }
        },
        handleAction(actionId) {
            console.log('Quick action triggered:', actionId);
            switch (actionId) {
                case 'approve-documents':
                    window.location.href = '{{ route('documents.pending-approval') }}';
                    break;
                case 'schedule-meeting':
                    window.location.href = '{{ route('meetings.create') }}';
                    break;
                case 'create-action':
                    window.location.href = '{{ route('action-items.create') }}';
                    break;
                case 'overdue-actions':
                    window.location.href = '{{ route('action-items.index') }}?status=overdue';
                    break;
                case 'export-report':
                    window.location.href = '{{ route('documents.index') }}?export=true';
                    break;
                case 'notifications':
                    const notifBtn = document.querySelector('[x-data="notificationCenter()"] button');
                    if (notifBtn) { 
                        notifBtn.click(); 
                    } else { 
                        // Toggle notification panel
                        const notifPanel = document.querySelector('[x-data="notificationCenter()"]');
                        if (notifPanel && notifPanel._x_dataStack) {
                            notifPanel._x_dataStack[0].open = !notifPanel._x_dataStack[0].open;
                        }
                    }
                    break;
            }
        }
    };
}

// Fonction Alpine.js pour le System Status Indicator
function systemStatusIndicator() {
    return {
        systemStatus: {
            overall: 'operational',
            lastUpdate: new Date(),
            services: [
                {
                    name: 'Plateforme Principale',
                    status: 'operational',
                    uptime: 99.8,
                    responseTime: 245
                },
                {
                    name: 'Gestion Documents',
                    status: 'operational',
                    uptime: 99.9,
                    responseTime: 180
                },
                {
                    name: 'Calendrier Réunions',
                    status: 'degraded',
                    uptime: 98.5,
                    responseTime: 420
                },
                {
                    name: 'Notifications',
                    status: 'operational',
                    uptime: 99.7,
                    responseTime: 95
                }
            ],
            integrations: {
                calendar: true,
                email: false,
                ldap: true,
                backup: true
            }
        },
        init() {
            // Simulate real-time updates
            setInterval(() => {
                this.systemStatus.lastUpdate = new Date();
                this.systemStatus.services = this.systemStatus.services.map(service => ({
                    ...service,
                    responseTime: service.responseTime ? 
                        service.responseTime + Math.floor(Math.random() * 20) - 10 : 
                        null
                }));
            }, 30000); // Update every 30 seconds
        },
        getStatusColor(status) {
            const colors = {
                operational: 'text-emerald-600',
                degraded: 'text-amber-600',
                outage: 'text-red-600',
                maintenance: 'text-sky-500'
            };
            return colors[status] || 'text-slate-500';
        },
        getStatusLabel(status) {
            const labels = {
                operational: 'Opérationnel',
                degraded: 'Dégradé',
                outage: 'Panne',
                maintenance: 'Maintenance'
            };
            return labels[status] || 'Inconnu';
        },
        formatUptime(uptime) {
            return `${uptime.toFixed(1)}%`;
        },
        formatResponseTime(time) {
            if (!time) return 'N/A';
            return `${time}ms`;
        },
        formatTime(date) {
            return date.toLocaleTimeString('fr-FR', { 
                hour: '2-digit', 
                minute: '2-digit' 
            });
        },
        handleStatusClick() {
            console.log('System status clicked:', this.systemStatus);
            // Show detailed system status modal or navigate to status page
        }
    };
}
</script>
@endsection