@extends('layouts.app')

@section('content')
@php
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
                'iconPath' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 110-16 8 8 0 010 16z'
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

<div class="flex flex-col gap-8 p-0 bg-[#f4f7fa] min-h-screen">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center space-x-4">
                <div>
                    <h1 class="font-bold text-2xl text-gray-900">
                        Paramètres du Profil
                    </h1>
                    <p class="text-sm text-gray-600">
                        Gérez vos informations personnelles et préférences
                    </p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Sidebar - Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-200 p-6 sticky top-8">
                    <h3 class="font-semibold text-lg text-gray-900 mb-4">Navigation</h3>
                    <nav class="space-y-2">
                        <a href="#profile-info" class="flex items-center space-x-3 p-3 rounded-lg bg-blue-50 text-blue-700 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span>Informations du profil</span>
                        </a>
                        <a href="#roles" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z"></path>
                            </svg>
                            <span>Gestion des rôles</span>
                        </a>
                        <a href="#security" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            <span>Sécurité</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Profile Information Section -->
                <section id="profile-info" class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Informations du Profil</h2>
                            <p class="text-gray-600">Mettez à jour vos informations personnelles</p>
                        </div>
                    </div>

                    @include('profile.partials.update-profile-information-form')
                </section>

                <!-- Roles Management Section -->
                <section id="roles" class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Gestion des Rôles</h2>
                            <p class="text-gray-600">Gérez vos rôles et permissions dans le système</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Current Role Display -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">Rôle actuel : {{ ucfirst(auth()->user()->role ?? 'admin') }}</h3>
                                    <p class="text-sm text-gray-600">Dernière modification : {{ auth()->user()->updated_at->format('d/m/Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Role Information -->
                        <div class="grid md:grid-cols-2 gap-4">
                            @php
                                $currentRole = auth()->user()->role ?? 'admin';
                                $roles = [
                                    'admin' => [
                                        'label' => 'Administrateur',
                                        'description' => 'Accès complet au système avec toutes les permissions',
                                        'permissions' => ['Gestion des utilisateurs', 'Gestion des comités', 'Administration système', 'Accès aux rapports'],
                                        'color' => 'text-red-600',
                                        'bg_color' => 'bg-red-100',
                                        'icon' => 'Shield'
                                    ],
                                    'committee_member' => [
                                        'label' => 'Membre de Comité',
                                        'description' => 'Accès aux comités assignés et documents associés',
                                        'permissions' => ['Lecture des documents', 'Participation aux réunions', 'Suivi des actions'],
                                        'color' => 'text-blue-600',
                                        'bg_color' => 'bg-blue-100',
                                        'icon' => 'Users'
                                    ],
                                    'staff' => [
                                        'label' => 'Personnel Administratif',
                                        'description' => 'Gestion opérationnelle et support',
                                        'permissions' => ['Gestion des documents', 'Planification des réunions', 'Support utilisateurs'],
                                        'color' => 'text-green-600',
                                        'bg_color' => 'bg-green-100',
                                        'icon' => 'Briefcase'
                                    ],
                                    'advisor' => [
                                        'label' => 'Conseiller Externe',
                                        'description' => 'Consultation et audit avec accès limité',
                                        'permissions' => ['Lecture des rapports', 'Consultation des documents', 'Audit des processus'],
                                        'color' => 'text-purple-600',
                                        'bg_color' => 'bg-purple-100',
                                        'icon' => 'UserCheck'
                                    ]
                                ];
                            @endphp

                            @foreach($roles as $roleKey => $role)
                                <div class="border border-gray-200 rounded-lg p-4 {{ $roleKey === $currentRole ? 'border-blue-500 bg-blue-50' : 'hover:border-gray-300' }}">
                                    <div class="flex items-start space-x-3">
                                        <div class="w-10 h-10 {{ $role['bg_color'] }} rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5 {{ $role['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <h3 class="font-semibold text-gray-900">{{ $role['label'] }}</h3>
                                                @if($roleKey === $currentRole)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        Actuel
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">{{ $role['description'] }}</p>
                                            
                                            <!-- Permissions -->
                                            <div class="mt-3">
                                                <h4 class="text-xs font-medium text-gray-700 uppercase tracking-wide">Permissions :</h4>
                                                <div class="mt-1 flex flex-wrap gap-1">
                                                    @foreach($role['permissions'] as $permission)
                                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">
                                                            {{ $permission }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Role Change Request (if not admin) -->
                        @if($currentRole !== 'admin')
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-yellow-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-yellow-800">Demande de changement de rôle</h4>
                                    <p class="text-sm text-yellow-700 mt-1">Pour changer de rôle, contactez votre administrateur système.</p>
                                    <button class="mt-2 text-sm text-yellow-800 hover:text-yellow-900 underline">
                                        Envoyer une demande
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </section>

                <!-- Security Section -->
                <section id="security" class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Sécurité</h2>
                            <p class="text-gray-600">Gérez votre mot de passe et les paramètres de sécurité</p>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <!-- Password Management -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Gestion du mot de passe</h3>
                            @include('profile.partials.update-password-form')
                        </div>

                        <!-- Security Status -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">État de la sécurité</h3>
                            <div class="grid md:grid-cols-2 gap-4">

                                <!-- Login History -->
                                <div class="flex items-center space-x-3 p-4 border border-gray-200 rounded-lg">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Dernière connexion</h4>
                                        <p class="text-sm text-gray-600">{{ auth()->user()->updated_at->format('d/m/Y à H:i') }}</p>
                                    </div>
                                </div>

                                <!-- Account Status -->
                                <div class="flex items-center space-x-3 p-4 border border-gray-200 rounded-lg">
                                    <div class="w-8 h-8 {{ auth()->user()->is_active ?? true ? 'bg-green-100' : 'bg-red-100' }} rounded-lg flex items-center justify-center">
                                        @if(auth()->user()->is_active ?? true)
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Statut du compte</h4>
                                        <p class="text-sm text-gray-600">
                                            {{ auth()->user()->is_active ?? true ? 'Actif' : 'Inactif' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>


                <!-- Danger Zone -->
                <section class="bg-white rounded-xl border border-red-200 p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Zone de Danger</h2>
                            <p class="text-gray-600">Actions irréversibles - Procédez avec prudence</p>
                        </div>
                    </div>

                    <div class="space-y-6">

                        <!-- Account Deletion -->
                        <div class="border border-red-200 rounded-lg p-4 bg-red-50">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-red-800">Supprimer définitivement le compte</h3>
                                    <p class="text-sm text-red-700 mt-1">
                                        Cette action est irréversible. Toutes vos données, documents et historique seront définitivement supprimés.
                                    </p>
                                    <div class="mt-3">
                                        @include('profile.partials.delete-user-form')
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Warning Notice -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-gray-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <h4 class="font-medium text-gray-800">Avertissement important</h4>
                                    <p class="text-sm text-gray-700 mt-1">
                                        Avant de procéder à toute action dans cette zone, assurez-vous d'avoir sauvegardé toutes vos données importantes. 
                                        Les actions effectuées ici ne peuvent pas être annulées.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>

<script>
// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Update active navigation based on scroll position
window.addEventListener('scroll', () => {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a');
    
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (pageYOffset >= sectionTop - 100) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('bg-blue-50', 'text-blue-700', 'font-medium');
        link.classList.add('text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.remove('text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900');
            link.classList.add('bg-blue-50', 'text-blue-700', 'font-medium');
        }
    });
});
</script>
@endsection