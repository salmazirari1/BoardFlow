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
                        <a href="#preferences" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Préférences</span>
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
                            <p class="text-gray-600">Sélectionnez votre contexte de travail</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            @php
                                $roles = [
                                    [
                                        'value' => 'admin',
                                        'label' => 'Administrateur',
                                        'description' => 'Accès complet au système',
                                        'icon' => 'Shield',
                                        'color' => 'text-red-600',
                                        'bg_color' => 'bg-red-100',
                                        'current' => true
                                    ],
                                    [
                                        'value' => 'committee_member',
                                        'label' => 'Membre de Comité',
                                        'description' => 'Accès aux comités assignés',
                                        'icon' => 'Users',
                                        'color' => 'text-blue-600',
                                        'bg_color' => 'bg-blue-100',
                                        'current' => false
                                    ],
                                    [
                                        'value' => 'staff',
                                        'label' => 'Personnel Administratif',
                                        'description' => 'Gestion opérationnelle',
                                        'icon' => 'Briefcase',
                                        'color' => 'text-green-600',
                                        'bg_color' => 'bg-green-100',
                                        'current' => false
                                    ],
                                    [
                                        'value' => 'advisor',
                                        'label' => 'Conseiller Externe',
                                        'description' => 'Consultation et audit',
                                        'icon' => 'UserCheck',
                                        'color' => 'text-purple-600',
                                        'bg_color' => 'bg-purple-100',
                                        'current' => false
                                    ]
                                ];
                            @endphp

                            @foreach($roles as $role)
                                <div class="border border-gray-200 rounded-lg p-4 {{ $role['current'] ? 'border-blue-500 bg-blue-50' : 'hover:border-gray-300' }}">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 {{ $role['bg_color'] }} rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 {{ $role['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $role['label'] }}</h3>
                                            <p class="text-sm text-gray-600">{{ $role['description'] }}</p>
                                        </div>
                                        @if($role['current'])
                                            <div class="w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center">
                                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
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
                            <p class="text-gray-600">Gérez votre mot de passe et la sécurité</p>
                        </div>
                    </div>

                    @include('profile.partials.update-password-form')
                </section>

                <!-- Preferences Section -->
                <section id="preferences" class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Préférences</h2>
                            <p class="text-gray-600">Personnalisez votre expérience</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Language Preference -->
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-3">Langue</h3>
                            <select class="w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="fr">Français</option>
                                <option value="en">English</option>
                                <option value="ar">العربية</option>
                            </select>
                        </div>

                        <!-- Theme Preference -->
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-3">Thème</h3>
                            <div class="flex space-x-4">
                                <label class="flex items-center space-x-2">
                                    <input type="radio" name="theme" value="light" checked class="text-blue-600">
                                    <span>Clair</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="radio" name="theme" value="dark" class="text-blue-600">
                                    <span>Sombre</span>
                                </label>
                                <label class="flex items-center space-x-2">
                                    <input type="radio" name="theme" value="auto" class="text-blue-600">
                                    <span>Automatique</span>
                                </label>
                            </div>
                        </div>

                        <!-- Notification Preferences -->
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-3">Notifications</h3>
                            <div class="space-y-3">
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" checked class="text-blue-600 rounded">
                                    <span>Notifications par email</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" checked class="text-blue-600 rounded">
                                    <span>Notifications push</span>
                                </label>
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" class="text-blue-600 rounded">
                                    <span>Résumés hebdomadaires</span>
                                </label>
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
                            <p class="text-gray-600">Actions irréversibles</p>
                        </div>
                    </div>

                    @include('profile.partials.delete-user-form')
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
