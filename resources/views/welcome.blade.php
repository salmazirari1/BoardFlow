<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>BoardFlow - Plateforme de Gouvernance Documentaire ANEP</title>
    
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            background-color: #0f0f23;
            color: #ffffff;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
        }
        .accent-border {
            border: 2px solid #3b82f6;
        }
        .text-accent {
            color: #3b82f6;
        }
        .bg-accent {
            background-color: #3b82f6;
        }
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .slide-in {
            animation: slideIn 0.6s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite alternate;
        }
        @keyframes pulseGlow {
            from { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
            to { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
        }
        .grid-pattern {
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-black/50 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <img src="/assets/logo.png" alt="Logo BoardFlow" class="w-12 h-12">
                    <div>
                        <h1 class="font-bold text-2xl text-white">BoardFlow</h1>
                        <p class="text-sm text-gray-300">Gouvernance Documentaire ANEP</p>
                    </div>
                </div>
                
                <!-- CTA unique -->
                <div class="flex items-center">
                    <a href="{{ route('enhanced-login') }}" class="bg-gradient-to-r from-blue-500 to-blue-700 text-white px-6 py-2 rounded-lg font-semibold hover:from-blue-600 hover:to-blue-800 transition-all">
                        Se connecter
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient grid-pattern min-h-screen flex items-center relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-20 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl float-animation"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl float-animation" style="animation-delay: -3s;"></div>
        </div>
        
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="fade-in text-center max-w-3xl mx-auto">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 leading-tight">
                    <span class="text-accent">BoardFlow</span> - Gouvernance Documentaire
                </h1>
                <p class="text-lg md:text-xl text-gray-300 mb-8 leading-relaxed">
                    Plateforme BoardFlow pour l'ANEP : centralisez, sécurisez et optimisez la gestion de vos conventions, réunions et recommandations pour une gouvernance transparente et efficace.
                </p>
                <a href="{{ route('enhanced-login') }}" class="inline-block bg-gradient-to-r from-blue-500 to-blue-700 text-white px-8 py-4 rounded-lg font-semibold text-lg hover:from-blue-600 hover:to-blue-800 transition-all shadow-lg pulse-glow">
                    Se connecter
                </a>
            </div>

            <!-- Banner Image under title -->
            <div class="mt-12 fade-in">
                <div class="relative w-full overflow-hidden rounded-2xl border border-white/20 bg-gradient-to-br from-blue-900/30 to-purple-900/30 backdrop-blur-sm">
                    <img src="/assets/img.jpg" alt="Illustration de la plateforme BoardFlow pour la gouvernance documentaire ANEP" class="w-full h-[400px] md:h-[480px] object-cover opacity-90">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-black/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 fade-in">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">
                    Solutions <span class="text-accent">BoardFlow</span> pour l'ANEP
                </h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Découvrez les quatre piliers de la plateforme BoardFlow de gouvernance documentaire, 
                    conçus spécifiquement pour répondre aux besoins de vos comités stratégiques.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Gestion des Conventions -->
                <div class="feature-card rounded-2xl p-8 fade-in">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500/20 to-blue-600/20 rounded-xl flex items-center justify-center mb-6 border border-blue-400/30">
                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Gestion des Conventions</h3>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        Centralisez et archivez toutes vos conventions liées aux comités : accords, contrats, partenariats et conventions internes de gouvernance.
                    </p>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Organisation par comité et type
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Versioning et traçabilité complète
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Contrôle d'accès sécurisé
                        </li>
                    </ul>
                </div>

                <!-- Convocations et Réunions -->
                <div class="feature-card rounded-2xl p-8 fade-in">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500/20 to-green-600/20 rounded-xl flex items-center justify-center mb-6 border border-green-400/30">
                        <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Convocations et Réunions</h3>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        Générez et envoyez automatiquement les convocations aux membres des comités avec gestion des participants et planification.
                    </p>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Génération automatique des convocations
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Gestion des participants et rôles
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Planification et calendrier intégré
                        </li>
                    </ul>
                </div>

                <!-- Procès-verbaux (PV) -->
                <div class="feature-card rounded-2xl p-8 fade-in">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500/20 to-purple-600/20 rounded-xl flex items-center justify-center mb-6 border border-purple-400/30">
                        <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Procès-verbaux (PV)</h3>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        Rédigez, stockez et accédez de manière sécurisée aux procès-verbaux de vos réunions avec ordres du jour et documents associés.
                    </p>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Rédaction et stockage sécurisé
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Ordres du jour structurés
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Documents associés et annexes
                        </li>
                    </ul>
                </div>

                <!-- Suivi des Recommandations -->
                <div class="feature-card rounded-2xl p-8 fade-in">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-500/20 to-yellow-600/20 rounded-xl flex items-center justify-center mb-6 border border-yellow-400/30">
                        <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-4">Suivi des Recommandations</h3>
                    <p class="text-gray-300 mb-6 leading-relaxed">
                        Tracez et suivez l'avancement des décisions et recommandations issues des réunions avec assignation et statuts de progression.
                    </p>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Traçabilité des décisions
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Assignation et suivi des actions
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Statuts : réalisée, en cours, non réalisée
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-blue-800 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="fade-in group">
                    <div class="text-5xl md:text-6xl font-bold text-white mb-3 group-hover:scale-110 transition-transform duration-300">4</div>
                    <div class="text-white/90 font-semibold text-lg">Comités Stratégiques</div>
                </div>
                <div class="fade-in group">
                    <div class="text-5xl md:text-6xl font-bold text-white mb-3 group-hover:scale-110 transition-transform duration-300">100%</div>
                    <div class="text-white/90 font-semibold text-lg">Sécurisé</div>
                </div>
                <div class="fade-in group">
                    <div class="text-5xl md:text-6xl font-bold text-white mb-3 group-hover:scale-110 transition-transform duration-300">24/7</div>
                    <div class="text-white/90 font-semibold text-lg">Disponible</div>
                </div>
                <div class="fade-in group">
                    <div class="text-5xl md:text-6xl font-bold text-white mb-3 group-hover:scale-110 transition-transform duration-300">0</div>
                    <div class="text-white/90 font-semibold text-lg">Perte de Données</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-br from-gray-900/80 to-black/90 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-80 h-80 bg-purple-500/5 rounded-full blur-3xl"></div>
        </div>
        
        <div class="max-w-5xl mx-auto text-center px-4 sm:px-6 lg:px-8 relative z-10">
            <h2 class="text-5xl md:text-6xl font-bold mb-8 fade-in">
                Prêt à moderniser votre <span class="text-accent">gouvernance</span> ?
            </h2>
            <p class="text-xl md:text-2xl text-gray-300 mb-12 leading-relaxed max-w-4xl mx-auto">
                Rejoignez l'ANEP qui a déjà transformé sa gestion documentaire 
                avec la plateforme BoardFlow sécurisée et intuitive.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center space-y-6 sm:space-y-0 sm:space-x-8">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-gradient-to-r from-blue-500 to-blue-700 text-white px-10 py-5 rounded-xl font-bold text-xl hover:from-blue-600 hover:to-blue-800 transition-all shadow-2xl hover:shadow-blue-500/25 transform hover:scale-105">
                        Accéder à la plateforme
                    </a>
                @else
                    <a href="{{ route('enhanced-login') }}" class="bg-gradient-to-r from-blue-500 to-blue-700 text-white px-10 py-5 rounded-xl font-bold text-xl hover:from-blue-600 hover:to-blue-800 transition-all shadow-2xl hover:shadow-blue-500/25 transform hover:scale-105">
                        Se connecter
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black py-12 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-4 mb-6">
                    <img src="/assets/logo.png" alt="Logo BoardFlow" class="w-10 h-10">
                    <span class="text-white font-semibold text-xl">BoardFlow</span>
                </div>
                <p class="text-gray-400 mb-4">
                    Plateforme de Gouvernance Documentaire pour l'ANEP - Agence Nationale des Equipements Publics
                </p>
                <p class="text-gray-500 text-sm">
                    © 2025 BoardFlow - ANEP. Tous droits réservés.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
