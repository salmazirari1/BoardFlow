@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/committee-workspaces.css') }}">
@endsection

@section('content')
<div class="min-h-screen bg-background">
    <!-- Desktop Header -->
    <div class="hidden lg:flex items-center justify-between bg-surface border-b border-border px-6 py-4">
        <div class="flex items-center space-x-4">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
            </div>
            <div>
                <h1 class="font-heading font-semibold text-xl text-text-primary">
                    Espaces Comités
                </h1>
                <p class="font-body text-sm text-text-secondary">
                    Interfaces dédiées par comité avec fonctionnalités adaptées
                </p>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            <!-- Notification Center -->
            <div class="relative" id="notification-center">
                <button onclick="toggleNotificationPanel()" class="relative inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-10 w-10 text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-all duration-200">
                    <!-- Bell Icon (Lucide) -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium">3</span>
                </button>

                <!-- Notification Panel -->
                <div class="absolute top-full right-0 mt-2 w-96 bg-white border border-slate-200 rounded-lg shadow-[0_4px_12px_rgba(0,0,0,0.15)] z-50 hidden" id="notification-panel">
                    <!-- Header -->
                    <div class="flex items-center justify-between p-4 border-b border-slate-200">
                        <div>
                            <h3 class="font-semibold text-lg text-slate-800">Notifications</h3>
                            <p class="text-xs text-slate-500">3 non lues sur 5</p>
                        </div>
                        <button onclick="markAllAsRead()" class="text-sm text-sky-500 hover:text-white hover:bg-sky-500 px-2 py-1 rounded transition-all duration-200">Tout marquer lu</button>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="flex border-b border-slate-200">
                        <button onclick="setNotificationFilter('all')" class="flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-blue-800 border-b-2 border-blue-800 bg-blue-800/5" id="filter-all">Toutes (5)</button>
                        <button onclick="setNotificationFilter('unread')" class="flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-slate-500 hover:text-slate-800" id="filter-unread">Non lues (3)</button>
                        <button onclick="setNotificationFilter('high')" class="flex-1 px-4 py-3 text-sm font-medium transition-all duration-200 text-slate-500 hover:text-slate-800" id="filter-high">Priorité (2)</button>
                    </div>

                    <!-- Notifications List -->
                    <div class="max-h-96 overflow-y-auto">
                        <div class="space-y-1 p-2">
                            <div onclick="markNotificationAsRead(1)" class="notification-item p-4 rounded-lg transition-all duration-200 cursor-pointer border bg-blue-50 hover:bg-blue-100 border-blue-200 border-l-4 border-l-blue-600" data-id="1" data-type="document" data-priority="high" data-read="false">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 bg-blue-100">
                                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14,2 14,8 20,8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <polyline points="10,9 9,9 8,9"></polyline>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <p class="font-medium text-sm text-slate-800">Nouveau document ajouté</p>
                                            <div class="flex items-center space-x-1">
                                                <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                <div class="w-2 h-2 bg-blue-800 rounded-full"></div>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-500 mb-2">Rapport d'audit Q4 2024 disponible pour révision</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-slate-400">Il y a 30 min</span>
                                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">audit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div onclick="markNotificationAsRead(2)" class="notification-item p-4 rounded-lg transition-all duration-200 cursor-pointer border bg-blue-50 hover:bg-blue-100 border-blue-200 border-l-4 border-l-blue-600" data-id="2" data-type="meeting" data-priority="medium" data-read="false">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 bg-blue-100">
                                        <svg class="w-4 h-4 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <p class="font-medium text-sm text-slate-800">Réunion programmée</p>
                                            <div class="flex items-center space-x-1">
                                                <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12,6 12,12 16,14"></polyline>
                                                </svg>
                                                <div class="w-2 h-2 bg-blue-800 rounded-full"></div>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-500 mb-2">Comité d'Audit - 25 juillet 2025 à 14h00</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-slate-400">Il y a 1h</span>
                                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">audit</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div onclick="markNotificationAsRead(3)" class="notification-item p-4 rounded-lg transition-all duration-200 cursor-pointer border bg-blue-50 hover:bg-blue-100 border-blue-200 border-l-4 border-l-blue-600" data-id="3" data-type="action" data-priority="high" data-read="false">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 bg-blue-100">
                                        <svg class="w-4 h-4 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <polyline points="9,11 12,14 22,4"></polyline>
                                            <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 01 2-2h11"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <p class="font-medium text-sm text-slate-800">Action en retard</p>
                                            <div class="flex items-center space-x-1">
                                                <svg class="w-3 h-3 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                </svg>
                                                <div class="w-2 h-2 bg-blue-800 rounded-full"></div>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-500 mb-2">Révision des politiques de sécurité - Échéance dépassée</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-slate-400">Il y a 2h</span>
                                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">board</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="p-4 border-t border-slate-200">
                        <button onclick="viewAllNotifications()" class="w-full text-sm text-sky-500 hover:text-white hover:bg-sky-500 py-2 rounded transition-all duration-200">Voir toutes les notifications</button>
                    </div>
                </div>
            </div>

            <!-- User Role Indicator -->
            <div class="relative" id="user-role-indicator">
                <button onclick="toggleUserMenu()" class="flex items-center space-x-3 p-3 bg-card border border-border rounded-lg hover:bg-muted transition-smooth">
                    <div class="relative">
                        <div class="w-10 h-10 bg-muted rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full flex items-center justify-center text-red-600 bg-surface border-2 border-surface">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="flex-1 min-w-0 text-left">
                        <p class="font-body font-medium text-sm text-text-primary truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="font-caption text-xs text-text-secondary truncate">
                            Administrateur
                        </p>
                    </div>

                    <svg class="w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                </button>

                <!-- User Menu -->
                <div class="absolute top-full right-0 mt-2 w-64 bg-popover border border-border rounded-lg shadow-lg z-50 hidden" id="user-menu">
                    <div class="p-2 space-y-1">
                        <div class="p-3 rounded-lg bg-primary text-primary-foreground">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-primary-foreground/20">
                                    <svg class="w-4 h-4 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-body font-medium text-sm text-primary-foreground">Administrateur</p>
                                    <p class="font-caption text-xs text-primary-foreground/80">Accès complet au système</p>
                                </div>
                                <svg class="w-4 h-4 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <button onclick="changeUserRole('committee_member')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-smooth text-left hover:bg-muted text-popover-foreground">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-muted">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-body font-medium text-sm text-text-primary">Membre de Comité</p>
                                <p class="font-caption text-xs text-text-secondary">Accès aux comités assignés</p>
                            </div>
                        </button>
                        
                        <button onclick="changeUserRole('staff')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-smooth text-left hover:bg-muted text-popover-foreground">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-muted">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-body font-medium text-sm text-text-primary">Personnel Administratif</p>
                                <p class="font-caption text-xs text-text-secondary">Gestion opérationnelle</p>
                            </div>
                        </button>
                        
                        <button onclick="changeUserRole('advisor')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-smooth text-left hover:bg-muted text-popover-foreground">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-muted">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-body font-medium text-sm text-text-primary">Conseiller Externe</p>
                                <p class="font-caption text-xs text-text-secondary">Consultation et audit</p>
                            </div>
                        </button>
                        
                        <div class="border-t border-border pt-2">
                            @if(Auth::user() && Auth::user()->isAdmin())
                                <a href="/admin/access-requests" class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-muted transition-smooth text-left text-popover-foreground">
                                    <svg class="w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v4a1 1 0 001 1h3m10-5h2a2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2" />
                                    </svg>
                                    <span class="font-body font-medium text-sm">Administration</span>
                                </a>
                            @endif
                            <button onclick="openProfile()" class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-muted transition-smooth text-left text-popover-foreground">
                                <svg class="w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span class="font-body font-medium text-sm">Profil</span>
                            </button>
                            <button onclick="logout()" class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-muted transition-smooth text-left text-popover-foreground">
                                <svg class="w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span class="font-body font-medium text-sm">Se déconnecter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Committee Header -->
    <div class="bg-surface border-b border-border">
        <div class="max-w-7xl mx-auto px-6 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <!-- Committee Info -->
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center" id="committee-icon">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-heading font-bold text-2xl text-text-primary" id="committee-title">
                            Comité d'Audit
                        </h1>
                        <p class="font-body text-sm text-text-secondary" id="committee-subtitle">
                            Contrôle et supervision financière
                        </p>
                    </div>
                </div>

                <!-- Committee Selector -->
                <div class="lg:w-80">
                    <div class="relative" id="committee-selector">
                        <button
                            onclick="toggleCommitteeDropdown()"
                            class="w-full flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-blue-600" id="selector-icon">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <p class="font-medium text-sm text-gray-900" id="selector-title">
                                        Comité d'Audit
                                    </p>
                                    <p class="text-xs text-gray-500" id="selector-subtitle">
                                        Contrôle et supervision financière
                                    </p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" id="selector-arrow">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg z-50 hidden" id="committee-dropdown">
                            <div class="p-2 space-y-1">
                                <button onclick="selectCommittee('audit')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-left bg-blue-600 text-white">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/20">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-white">Comité d'Audit</p>
                                        <p class="text-xs text-white/80">Contrôle et supervision financière</p>
                                    </div>
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                
                                <button onclick="selectCommittee('governance')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-left hover:bg-gray-50 text-gray-900">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-gray-900">Comité de Gouvernance</p>
                                        <p class="text-xs text-gray-500">Politiques et procédures</p>
                                    </div>
                                </button>
                                
                                <button onclick="selectCommittee('strategic')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-left hover:bg-gray-50 text-gray-900">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-gray-900">Comité des Orientations Stratégiques</p>
                                        <p class="text-xs text-gray-500">Vision et stratégie long terme</p>
                                    </div>
                                </button>
                                
                                <button onclick="selectCommittee('board')" class="w-full flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 text-left hover:bg-gray-50 text-gray-900">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-gray-100">
                                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-sm text-gray-900">Conseil d'Administration</p>
                                        <p class="text-xs text-gray-500">Direction exécutive</p>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-6 flex flex-wrap gap-3" id="quick-actions">
                <button onclick="quickAction('Nouveau Rapport')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg border border-border bg-background text-text-primary hover:bg-primary hover:text-primary-foreground transition-smooth">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Nouveau Rapport
                </button>
                <button onclick="quickAction('Analyse Risques')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg border border-border bg-background text-text-primary hover:bg-primary hover:text-primary-foreground transition-smooth">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Analyse Risques
                </button>
                <button onclick="quickAction('Conformité')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg border border-border bg-background text-text-primary hover:bg-primary hover:text-primary-foreground transition-smooth">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Conformité
                </button>
                <button onclick="quickAction('Plus d\'actions')" class="inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg bg-transparent text-text-secondary hover:text-text-primary transition-smooth">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                    </svg>
                    Plus d'actions
                </button>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="bg-surface border-b border-border">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex space-x-8 overflow-x-auto">
                <button onclick="switchTab('overview')" class="flex items-center space-x-2 py-4 px-2 border-b-2 border-primary text-primary whitespace-nowrap tab-button" data-tab="overview">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Vue d'ensemble</span>
                </button>
                <button onclick="switchTab('documents')" class="flex items-center space-x-2 py-4 px-2 border-b-2 border-transparent text-text-secondary hover:text-text-primary whitespace-nowrap tab-button" data-tab="documents">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Documents</span>
                </button>
                <button onclick="switchTab('workflow')" class="flex items-center space-x-2 py-4 px-2 border-b-2 border-transparent text-text-secondary hover:text-text-primary whitespace-nowrap tab-button" data-tab="workflow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    <span class="font-medium text-sm">Workflow</span>
                </button>
                <button onclick="switchTab('members')" class="flex items-center space-x-2 py-4 px-2 border-b-2 border-transparent text-text-secondary hover:text-text-primary whitespace-nowrap tab-button" data-tab="members">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">Membres</span>
                </button>
                <button onclick="switchTab('calendar')" class="flex items-center space-x-2 py-4 px-2 border-b-2 border-transparent text-text-secondary hover:text-text-primary whitespace-nowrap tab-button" data-tab="calendar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Calendrier</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        <!-- Vue d'ensemble -->
        <div id="tab-overview" class="tab-content">
            <div class="space-y-8">
                <!-- Committee Metrics -->
                <div id="committee-metrics">
                    <!-- Les métriques seront chargées dynamiquement -->
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Committee Documents -->
                    <div id="committee-documents-overview">
                        <!-- Les documents seront chargés dynamiquement -->
                    </div>

                    <!-- Workflow Stages -->
                    <div id="committee-workflow-overview">
                        <!-- Le workflow sera chargé dynamiquement -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div id="tab-documents" class="tab-content hidden">
                            <div id="committee-documents">
                <!-- Le contenu complet des documents sera chargé dynamiquement -->
            </div>
        </div>

        <!-- Workflow -->
        <div id="tab-workflow" class="tab-content hidden">
            <div id="committee-workflow-full">
                <!-- Le contenu complet du workflow sera chargé dynamiquement -->
            </div>
        </div>

        <!-- Members -->
        <div id="tab-members" class="tab-content hidden">
            <div id="committee-members">
                <!-- Les membres seront chargés dynamiquement -->
            </div>
        </div>

        <!-- Calendar -->
        <div id="tab-calendar" class="tab-content hidden">
            <div id="committee-calendar">
                <!-- Le calendrier sera chargé dynamiquement -->
            </div>
        </div>
    </main>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6 lg:bottom-8 lg:right-8">
        <button onclick="quickAction()" class="rounded-full shadow-lg hover:shadow-xl transition-all duration-300 bg-primary hover:bg-primary/90 text-white p-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"></path>
            </svg>
        </button>
    </div>

    <!-- Modal pour Ajouter Document -->
    <div id="add-document-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Ajouter un nouveau document</h2>
                <button onclick="closeAddDocumentModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form id="add-document-form" class="p-6 space-y-6">
                <!-- Titre -->
                <div>
                    <label for="document-title" class="block text-sm font-medium text-gray-700 mb-2">Titre du document *</label>
                    <input type="text" id="document-title" name="title" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: Rapport d'audit Q4 2024">
                </div>

                <!-- Description -->
                <div>
                    <label for="document-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="document-description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Description détaillée du document"></textarea>
                </div>

                <!-- Comité -->
                <div>
                    <label for="document-committee" class="block text-sm font-medium text-gray-700 mb-2">Comité *</label>
                    <select id="document-committee" name="committee" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner un comité</option>
                        <option value="audit">Comité d'Audit</option>
                        <option value="governance">Comité de Gouvernance</option>
                        <option value="strategic">Comité des Orientations Stratégiques</option>
                        <option value="board">Conseil d'Administration</option>
                    </select>
                </div>

                <!-- Statut -->
                <div>
                    <label for="document-status" class="block text-sm font-medium text-gray-700 mb-2">Statut *</label>
                    <select id="document-status" name="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner un statut</option>
                        <option value="Brouillon">Brouillon</option>
                        <option value="En révision">En révision</option>
                        <option value="Approuvé">Approuvé</option>
                        <option value="Rejeté">Rejeté</option>
                    </select>
                </div>

                <!-- Fichier -->
                <div>
                    <label for="document-file" class="block text-sm font-medium text-gray-700 mb-2">Fichier *</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors">
                        <input type="file" id="document-file" name="file" required class="hidden" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                        <div class="space-y-2">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="text-sm text-gray-600">
                                <label for="document-file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Téléverser un fichier</span>
                                </label>
                                <p class="pl-1">ou glisser-déposer</p>
                            </div>
                            <p class="text-xs text-gray-500">PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX jusqu'à 10MB</p>
                        </div>
                    </div>
                </div>

                <!-- Priorité -->
                <div>
                    <label for="document-priority" class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                    <select id="document-priority" name="priority"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="low">Faible</option>
                        <option value="medium" selected>Moyenne</option>
                        <option value="high">Élevée</option>
                    </select>
                </div>

                <!-- Date d'échéance -->
                <div>
                    <label for="document-deadline" class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                    <input type="date" id="document-deadline" name="deadline"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Tags -->
                <div>
                    <label for="document-tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                    <input type="text" id="document-tags" name="tags"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: audit, Q4, rapport (séparés par des virgules)">
                </div>
            </form>

            <!-- Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                <button onclick="closeAddDocumentModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </button>
                <button onclick="submitAddDocument()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Ajouter le document
                </button>
            </div>
        </div>
    </div>

    <!-- Modal pour Configurer Workflow -->
    <div id="configure-workflow-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Configurer le workflow</h2>
                <button onclick="closeConfigureWorkflowModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Étapes existantes -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-800 mb-4">Étapes actuelles</h3>
                        <div id="current-workflow-stages" class="space-y-3">
                            <!-- Les étapes seront chargées dynamiquement -->
                        </div>
                    </div>

                    <!-- Ajouter une étape -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-800 mb-4">Ajouter une étape</h3>
                        <form id="add-stage-form" class="space-y-4">
                            <div>
                                <label for="stage-name" class="block text-sm font-medium text-gray-700 mb-2">Nom de l'étape</label>
                                <input type="text" id="stage-name" name="name" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Ex: Révision initiale">
                            </div>
                            <div>
                                <label for="stage-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea id="stage-description" name="description" rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                          placeholder="Description de l'étape"></textarea>
                            </div>
                            <div>
                                <label for="stage-order" class="block text-sm font-medium text-gray-700 mb-2">Ordre</label>
                                <input type="number" id="stage-order" name="order" min="1" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <button type="button" onclick="submitAddWorkflowStage()" class="w-full px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Ajouter l'étape
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                <button onclick="closeConfigureWorkflowModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <!-- Modal pour Éditer Workflow Stage -->
    <div id="edit-workflow-stage-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Modifier l'étape de workflow</h2>
                <button onclick="closeEditWorkflowStageModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form id="edit-workflow-stage-form" class="p-6 space-y-6">
                <input type="hidden" id="edit-stage-index" name="stageIndex">
                
                <!-- Nom de l'étape -->
                <div>
                    <label for="edit-stage-name" class="block text-sm font-medium text-gray-700 mb-2">Nom de l'étape *</label>
                    <input type="text" id="edit-stage-name" name="name" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: Révision initiale">
                </div>

                <!-- Description -->
                <div>
                    <label for="edit-stage-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="edit-stage-description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Description de l'étape"></textarea>
                </div>

                <!-- Statut -->
                <div>
                    <label for="edit-stage-status" class="block text-sm font-medium text-gray-700 mb-2">Statut *</label>
                    <select id="edit-stage-status" name="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="pending">En attente</option>
                        <option value="active">Actif</option>
                        <option value="completed">Terminé</option>
                    </select>
                </div>

                <!-- Ordre -->
                <div>
                    <label for="edit-stage-order" class="block text-sm font-medium text-gray-700 mb-2">Ordre</label>
                    <input type="number" id="edit-stage-order" name="order" min="1" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Icône -->
                <div>
                    <label for="edit-stage-icon" class="block text-sm font-medium text-gray-700 mb-2">Icône</label>
                    <select id="edit-stage-icon" name="icon"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="document">Document</option>
                        <option value="check">Vérification</option>
                        <option value="approval">Approbation</option>
                        <option value="review">Révision</option>
                        <option value="complete">Terminé</option>
                    </select>
                </div>
            </form>

            <!-- Footer -->
            <div class="flex items-center justify-between p-6 border-t border-gray-200">
                <button onclick="deleteWorkflowStage()" class="px-4 py-2 text-sm font-medium text-red-600 bg-white border border-red-300 rounded-md hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Supprimer l'étape
                </button>
                <div class="flex space-x-3">
                    <button onclick="closeEditWorkflowStageModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Annuler
                    </button>
                    <button onclick="submitEditWorkflowStage()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour Ajouter Workflow Item -->
    <div id="add-workflow-item-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Ajouter un élément de workflow</h2>
                <button onclick="closeAddWorkflowItemModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form id="add-workflow-item-form" class="p-6 space-y-6">
                <!-- Titre -->
                <div>
                    <label for="workflow-item-title" class="block text-sm font-medium text-gray-700 mb-2">Titre *</label>
                    <input type="text" id="workflow-item-title" name="title" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: Réviser le rapport financier">
                </div>

                <!-- Description -->
                <div>
                    <label for="workflow-item-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="workflow-item-description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Description détaillée de la tâche"></textarea>
                </div>

                <!-- Étape -->
                <div>
                    <label for="workflow-item-stage" class="block text-sm font-medium text-gray-700 mb-2">Étape *</label>
                    <select id="workflow-item-stage" name="stage" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner une étape</option>
                        <!-- Les étapes seront chargées dynamiquement -->
                    </select>
                </div>

                <!-- Assigné à -->
                <div>
                    <label for="workflow-item-assignee" class="block text-sm font-medium text-gray-700 mb-2">Assigné à</label>
                    <select id="workflow-item-assignee" name="assignee"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner un membre</option>
                        <!-- Les membres seront chargés dynamiquement -->
                    </select>
                </div>

                <!-- Priorité -->
                <div>
                    <label for="workflow-item-priority" class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                    <select id="workflow-item-priority" name="priority"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="low">Faible</option>
                        <option value="medium" selected>Moyenne</option>
                        <option value="high">Élevée</option>
                    </select>
                </div>

                <!-- Date d'échéance -->
                <div>
                    <label for="workflow-item-deadline" class="block text-sm font-medium text-gray-700 mb-2">Date d'échéance</label>
                    <input type="date" id="workflow-item-deadline" name="deadline"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </form>

            <!-- Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                <button onclick="closeAddWorkflowItemModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </button>
                <button onclick="submitAddWorkflowItem()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Ajouter l'élément
                </button>
            </div>
        </div>
    </div>

    <!-- Modal pour Ajouter Membre -->
    <div id="add-member-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Inviter un nouveau membre</h2>
                <button onclick="closeAddMemberModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form id="add-member-form" class="p-6 space-y-6">
                <!-- Nom complet -->
                <div>
                    <label for="member-name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet *</label>
                    <input type="text" id="member-name" name="name" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: Jean Dupont">
                </div>

                <!-- Email -->
                <div>
                    <label for="member-email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" id="member-email" name="email" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="jean.dupont@anep.fr">
                </div>

                <!-- Rôle -->
                <div>
                    <label for="member-role" class="block text-sm font-medium text-gray-700 mb-2">Rôle *</label>
                    <input type="text" id="member-role" name="role" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: Auditeur Senior">
                </div>

                <!-- Permissions -->
                <div>
                    <label for="member-permissions" class="block text-sm font-medium text-gray-700 mb-2">Permissions *</label>
                    <select id="member-permissions" name="permissions" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Sélectionner les permissions</option>
                        <option value="full">Accès complet (Administrateur)</option>
                        <option value="member">Membre actif</option>
                        <option value="observer">Observateur (Lecture seule)</option>
                    </select>
                </div>

                <!-- Expertise -->
                <div>
                    <label for="member-expertise" class="block text-sm font-medium text-gray-700 mb-2">Expertise</label>
                    <textarea id="member-expertise" name="expertise" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Ex: Audit Financier, Conformité, Gestion des Risques (séparé par des virgules)"></textarea>
                </div>

                <!-- Avatar URL -->
                <div>
                    <label for="member-avatar" class="block text-sm font-medium text-gray-700 mb-2">URL de l'avatar</label>
                    <input type="url" id="member-avatar" name="avatar" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="https://images.unsplash.com/photo-...">
                    <p class="text-xs text-gray-500 mt-1">Laissez vide pour utiliser un avatar par défaut</p>
                </div>
            </form>

            <!-- Footer -->
            <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
                <button onclick="closeAddMemberModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Annuler
                </button>
                <button onclick="submitAddMember()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Inviter le membre
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour Ajouter un Événement -->
<div id="add-event-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Ajouter un nouvel événement</h2>
            <button onclick="closeAddEventModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Form -->
        <form id="add-event-form" class="p-6 space-y-6">
            <!-- Titre -->
            <div>
                <label for="event-title" class="block text-sm font-medium text-gray-700 mb-2">Titre de l'événement *</label>
                <input type="text" id="event-title" name="title" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Ex: Réunion d'audit Q4">
            </div>

            <!-- Description -->
            <div>
                <label for="event-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="event-description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Description détaillée de l'événement"></textarea>
            </div>

            <!-- Date et heure de début -->
            <div>
                <label for="event-start" class="block text-sm font-medium text-gray-700 mb-2">Date et heure de début *</label>
                <input type="datetime-local" id="event-start" name="start" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Date et heure de fin -->
            <div>
                <label for="event-end" class="block text-sm font-medium text-gray-700 mb-2">Date et heure de fin *</label>
                <input type="datetime-local" id="event-end" name="end" required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Type d'événement -->
            <div>
                <label for="event-type" class="block text-sm font-medium text-gray-700 mb-2">Type d'événement *</label>
                <select id="event-type" name="type" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Sélectionner le type</option>
                    <option value="meeting">Réunion</option>
                    <option value="presentation">Présentation</option>
                    <option value="training">Formation</option>
                    <option value="review">Révision</option>
                    <option value="planning">Planification</option>
                    <option value="approval">Approbation</option>
                </select>
            </div>

            <!-- Priorité -->
            <div>
                <label for="event-priority" class="block text-sm font-medium text-gray-700 mb-2">Priorité</label>
                <select id="event-priority" name="priority"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="low">Faible</option>
                    <option value="medium" selected>Moyenne</option>
                    <option value="high">Élevée</option>
                </select>
            </div>

            <!-- Lieu -->
            <div>
                <label for="event-location" class="block text-sm font-medium text-gray-700 mb-2">Lieu</label>
                <input type="text" id="event-location" name="location" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Ex: Salle de conférence A">
            </div>

            <!-- Participants -->
            <div>
                <label for="event-attendees" class="block text-sm font-medium text-gray-700 mb-2">Participants</label>
                <select id="event-attendees" name="attendees" multiple
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <!-- Les options seront remplies dynamiquement -->
                </select>
                <p class="text-xs text-gray-500 mt-1">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs participants</p>
            </div>
        </form>

        <!-- Footer -->
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
            <button onclick="closeAddEventModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Annuler
            </button>
            <button onclick="submitAddEvent()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Créer l'événement
            </button>
        </div>
    </div>
</div>

        <!-- Charger le script des espaces comités -->
        <script src="{{ asset('js/committee-workspaces-clean-fixed.js') }}"></script>

<!-- Script d'initialisation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== INITIALISATION DE LA PAGE ===');
    
    // Initialiser l'affichage avec le comité par défaut
    if (typeof selectedCommittee !== 'undefined') {
        console.log('Comité sélectionné au démarrage:', selectedCommittee);
        
        // Mettre à jour l'en-tête du comité
        updateCommitteeHeader();
        
        // Charger le contenu de l'onglet actif
        loadTabContent();
        
        console.log('=== INITIALISATION TERMINÉE ===');
    } else {
        console.error('selectedCommittee non défini');
    }
});
</script>
@endsection 