<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;500&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';</script>

    <style>
        :root {
            --color-background: #FAFBFC;
            --color-foreground: #1E293B;
            --color-border: #E2E8F0;
            --color-input: #FFFFFF;
            --color-ring: #0EA5E9;
            --color-card: #FFFFFF;
            --color-card-foreground: #1E293B;
            --color-popover: #FFFFFF;
            --color-popover-foreground: #1E293B;
            --color-muted: #F1F5F9;
            --color-muted-foreground: #64748B;
            --color-primary: #1E3A8A;
            --color-primary-foreground: #FFFFFF;
            --color-secondary: #64748B;
            --color-secondary-foreground: #FFFFFF;
            --color-destructive: #DC2626;
            --color-destructive-foreground: #FFFFFF;
            --color-accent: #0EA5E9;
            --color-accent-foreground: #FFFFFF;
            --color-success: #059669;
            --color-success-foreground: #FFFFFF;
            --color-warning: #D97706;
            --color-warning-foreground: #FFFFFF;
            --color-error: #DC2626;
            --color-error-foreground: #FFFFFF;
            --color-surface: #FFFFFF;
            --color-text-primary: #1E293B;
            --color-text-secondary: #64748B;
        }
        
        .elevation-1 {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .elevation-2 {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .transition-smooth {
            transition: all 200ms ease-out;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-[#FAFBFC]">
        <!-- Mobile Header -->
        <div class="lg:hidden fixed top-0 left-0 right-0 bg-white border-b border-[#E2E8F0] z-50 h-16">
            <div class="flex items-center justify-between px-4 h-full">
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="text-[#1E293B] hover:text-[#1E293B]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-[#1E3A8A] rounded-lg flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">A</span>
                    </div>
                    <span class="font-semibold text-[#1E293B]">ANEP</span>
                </div>
                <div class="relative">
                    <button class="text-[#1E293B] hover:text-[#1E293B] relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 19a1.5 1.5 0 1 0 3 0a1.5 1.5 0 1 0-3 0"></path>
                        </svg>
                        @if(isset($headerData) && isset($headerData['notifications']) && collect($headerData['notifications'])->where('isRead', false)->count() > 0)
                            <span class="absolute -top-1 -right-1 bg-[#DC2626] text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium">
                                {{ collect($headerData['notifications'])->where('isRead', false)->count() > 9 ? '9+' : collect($headerData['notifications'])->where('isRead', false)->count() }}
                            </span>
                        @endif
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Overlay -->
        <div x-show="mobileSidebarOpen" 
             x-transition 
             class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40"
             @click="mobileSidebarOpen = false">
        </div>

        <!-- Main Layout Container -->
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside x-data="sidebarData()" 
                   class="fixed top-0 left-0 h-full bg-white border-r border-[#E2E8F0] transition-all duration-300 z-50 lg:block"
                   :class="{
                       'lg:w-20': isCollapsed && !mobileSidebarOpen,
                       'lg:w-60': !isCollapsed && !mobileSidebarOpen,
                       'fixed top-0 left-0 h-full w-60': mobileSidebarOpen,
                       'fixed top-0 left-0 h-full w-60 -translate-x-full lg:translate-x-0': !mobileSidebarOpen
                   }">
                <div class="flex flex-col h-full">
                    <!-- Logo Section -->
                    <div class="flex items-center justify-between p-6 border-b border-[#E2E8F0]">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-[#1E3A8A] rounded-xl flex items-center justify-center">
                                <span class="text-white font-bold text-lg">A</span>
                            </div>
                            <div x-show="!isCollapsed">
                                <h1 class="font-semibold text-lg text-[#1E293B]">ANEP</h1>
                                <p class="text-xs text-[#64748B]">Governance Platform</p>
                            </div>
                        </div>
                        <button @click="toggleCollapse()" 
                                class="hidden lg:flex text-[#64748B] hover:text-[#1E293B]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!isCollapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                <path x-show="isCollapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Committee Selector -->
                    <div x-show="!isCollapsed" class="p-4 border-b border-[#E2E8F0]">
                        <div class="relative">
                            <select x-model="selectedCommittee" 
                                    @change="selectCommittee($event.target.value)"
                                    class="w-full bg-[#F1F5F9] border border-[#E2E8F0] rounded-lg px-3 py-2 text-sm text-[#1E293B] focus:outline-none focus:ring-2 focus:ring-[#0EA5E9] appearance-none">
                                <option value="audit">Comité d'Audit</option>
                                <option value="governance">Comité de Gouvernance</option>
                                <option value="strategic">Comité des Orientations Stratégiques</option>
                                <option value="board">Conseil d'Administration</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-[#64748B] pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Navigation Items -->
                    <nav class="flex-1 p-4 space-y-2">
                        <template x-for="item in navigationItems" :key="item.path">
                            <div class="relative group">
                                <a :href="item.path" 
                                   :class="{
                                       'bg-[#1E3A8A] text-white elevation-1': isActive(item.path),
                                       'text-[#64748B] hover:text-[#1E293B] hover:bg-[#F1F5F9]': !isActive(item.path)
                                   }"
                                   class="w-full flex items-center space-x-3 px-3 py-3 rounded-lg transition-smooth">
                                    <!-- BarChart3 Icon -->
                                    <template x-if="item.icon === 'BarChart3'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"></path>
                                        </svg>
                                    </template>
                                    <!-- Users Icon -->
                                    <template x-if="item.icon === 'Users'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m22 21-2-2"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 16a4 4 0 0 0 4-4"></path>
                                        </svg>
                                    </template>
                                    <!-- FileText Icon -->
                                    <template x-if="item.icon === 'FileText'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </template>
                                    <!-- Calendar Icon -->
                                    <template x-if="item.icon === 'Calendar'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </template>
                                    <!-- CheckSquare Icon -->
                                    <template x-if="item.icon === 'CheckSquare'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3 3L22 4"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                        </svg>
                                    </template>
                                    <span x-show="!isCollapsed" class="font-medium text-sm" x-text="item.label"></span>
                                </a>
                                
                                <!-- Tooltip for collapsed state -->
                                <div x-show="isCollapsed" 
                                     class="absolute left-full ml-2 px-2 py-1 bg-[#1E293B] text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap z-50">
                                    <span x-text="item.tooltip"></span>
                                </div>
                            </div>
                        </template>
                    </nav>

                    <!-- User Section -->
                    <div class="p-4 border-t border-[#E2E8F0]">
                        <!-- Notification Center for expanded state -->
                        <div x-show="!isCollapsed" class="mb-3">
                            <button @click="toggleNotifications()" 
                                    class="w-full flex items-center space-x-3 px-3 py-2 rounded-lg text-[#64748B] hover:text-[#1E293B] hover:bg-[#F1F5F9] transition-smooth relative">
                                <!-- React-style notification icon (filled bell, exact SVG) -->
                                <span class="relative">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C8.13 2 5 5.13 5 9v5.07c0 .53-.21 1.04-.59 1.41L3.29 17.6A1 1 0 004 19h16a1 1 0 00.71-1.7l-1.12-1.12a2 2 0 01-.59-1.41V9c0-3.87-3.13-7-7-7zm0 18a2 2 0 002-2H10a2 2 0 002 2z" />
                                    </svg>
                                    @if(isset($headerData['notifications']) && collect($headerData['notifications'])->where('isRead', false)->count() > 0)
                                        <span class="absolute -top-1 -right-1 bg-[#DC2626] text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium">
                                            {{ collect($headerData['notifications'])->where('isRead', false)->count() > 9 ? '9+' : collect($headerData['notifications'])->where('isRead', false)->count() }}
                                        </span>
                                    @endif
                                </span>
                                <span class="font-medium text-sm">Notifications</span>
                            </button>
                        </div>

                        <!-- User Info for expanded state -->
                        <div x-show="!isCollapsed" class="mb-3">
                            <div class="flex items-center space-x-3 px-3 py-2">
                                <div class="w-8 h-8 bg-[#1E3A8A] rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold text-sm">
                                        {{ isset($headerData['user']['name']) ? strtoupper(substr($headerData['user']['name'],0,1)) : 'U' }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-sm text-[#1E293B]">
                                        {{ isset($headerData['user']['name']) ? $headerData['user']['name'] : 'Utilisateur' }}
                                    </p>
                                    <p class="text-xs text-[#64748B]">
                                        {{ isset($headerData['user']['role']) ? ucfirst($headerData['user']['role']) : '' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Logout Button for expanded state -->
                        <div x-show="!isCollapsed">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full flex items-center space-x-3 px-3 py-2 rounded-lg transition-smooth text-[#64748B] hover:text-[#DC2626] hover:bg-[#FEF2F2]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span class="font-medium text-sm">Déconnexion</span>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Logout Icon for collapsed state -->
                        <div x-show="isCollapsed" class="mt-3 flex justify-center">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-10 h-10 flex items-center justify-center rounded-lg transition-smooth text-[#64748B] hover:text-[#DC2626] hover:bg-[#FEF2F2]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 pt-16 lg:pt-0 transition-all duration-300 lg:ml-60" :class="{'lg:ml-20': isCollapsed, 'lg:ml-60': !isCollapsed}">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
    function sidebarData() {
        return {
            isCollapsed: false,
            mobileSidebarOpen: false,
            selectedCommittee: 'audit',
            navigationItems: [
                {
                    label: 'Tableau de Bord',
                    path: '/dashboard',
                    icon: 'BarChart3',
                    tooltip: 'Vue d\'ensemble stratégique et métriques de gouvernance'
                },
                {
                    label: 'Espaces Comités',
                    path: '/committees',
                    icon: 'Users',
                    tooltip: 'Espaces dédiés par comité avec fonctionnalités adaptées'
                },
                {
                    label: 'Gestion Documents',
                    path: '/documents',
                    icon: 'FileText',
                    tooltip: 'Hub centralisé pour tous les documents de gouvernance'
                },
                {
                    label: 'Réunions',
                    path: '/meetings',
                    icon: 'Calendar',
                    tooltip: 'Gestion complète du cycle de vie des réunions'
                },
                {
                    label: 'Suivi Actions',
                    path: '/action-items',
                    icon: 'CheckSquare',
                    tooltip: 'Suivi des décisions et responsabilités'
                }
            ],
            
            toggleCollapse() {
                this.isCollapsed = !this.isCollapsed;
            },
            
            toggleNotifications() {
                // Ouvrir le centre de notifications
                console.log('Ouvrir notifications');
            },
            
            selectCommittee(committee) {
                this.selectedCommittee = committee;
                // Appel AJAX pour changer de comité
                fetch('{{ route("committee.select") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ committee_id: committee })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Comité sélectionné:', committee);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                });
            },
            
            isActive(path) {
                if (path === '/committee-workspaces') {
                    return window.location.pathname.startsWith('/committee-workspaces');
                }
                return window.location.pathname === path || window.location.pathname.startsWith(path + '/');
            }
        };
    }
    </script>
    
    @stack('scripts')
</body>
</html>