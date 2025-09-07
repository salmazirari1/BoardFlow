<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'ANEP') }} - Authentification Sécurisée</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 50%, #1e40af 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-lg">A</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-gray-900">ANEP</h1>
                        <p class="text-xs text-gray-500">Gouvernance Documentaire</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Accueil</a>
                    <a href="{{ route('solutions') }}" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Solutions</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">À propos</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 transition-colors font-medium">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="min-h-screen hero-gradient relative" x-data="authenticationApp()">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-32 h-32 bg-blue-300 rounded-full mix-blend-overlay opacity-20 floating-animation"></div>
            <div class="absolute top-40 right-20 w-48 h-48 bg-purple-300 rounded-full mix-blend-overlay opacity-15 floating-animation" style="animation-delay: -2s;"></div>
            <div class="absolute bottom-20 left-1/3 w-40 h-40 bg-indigo-300 rounded-full mix-blend-overlay opacity-25 floating-animation" style="animation-delay: -4s;"></div>
        </div>
        
        <div class="relative z-10">
            <!-- Hero Section -->
            <div class="py-20">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <div class="fade-in">
                        <div class="w-20 h-20 bg-white/10 rounded-3xl flex items-center justify-center mx-auto mb-8 floating-animation">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">
                            Connexion Sécurisée
                        </h1>
                        <p class="text-xl text-blue-100 mb-12 max-w-2xl mx-auto">
                            Accédez à la plateforme de gouvernance documentaire ANEP avec vos identifiants sécurisés
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <main class="pb-20">
                <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Authentication Card -->
                    <div class="glass-card rounded-3xl p-8 md:p-12 fade-in" style="animation-delay: 0.3s;">
                        <!-- Authentication Step -->
                        <div x-show="currentStep === 'authentication'">
                            <!-- Authentication Header -->
                            <div class="text-center mb-8">
                                <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <h2 class="font-bold text-3xl text-gray-900 mb-3">
                                    Authentification
                                </h2>
                                <p class="text-gray-600 text-lg">
                                    Connectez-vous à votre espace de gouvernance
                                </p>
                            </div>
                            
                            <!-- Authentication Mode Tabs -->
                            <div class="flex mb-8 bg-gray-100 rounded-2xl p-1">
                                <button @click="authMode = 'sso'" 
                                        :class="authMode === 'sso' ? 'bg-white text-blue-600 shadow-md' : 'text-gray-600 hover:text-gray-800'"
                                        class="flex-1 px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-300">
                                    <svg class="w-5 h-5 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.25-4.5a12.026 12.026 0 00-1.5-.123c-2.383 0-4.766.71-6.75 2.123L12 9.75l3.75-4.377c1.984-1.413 4.367-2.123 6.75-2.123-.5.041-1 .085-1.5.123z"></path>
                                    </svg>
                                    SSO ANEP
                                </button>
                                <button @click="authMode = 'credentials'" 
                                        :class="authMode === 'credentials' ? 'bg-white text-blue-600 shadow-md' : 'text-gray-600 hover:text-gray-800'"
                                        class="flex-1 px-6 py-3 rounded-xl text-sm font-semibold transition-all duration-300">
                                    <svg class="w-5 h-5 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1721 9z"></path>
                                    </svg>
                                    Identifiants
                                </button>
                            </div>
                            
                            <!-- SSO Authentication -->
                            <div x-show="authMode === 'sso'" class="space-y-4">
                                <button @click="handleSSOProvider('google')"
                                        :disabled="isLoading"
                                        class="w-full px-6 py-4 bg-white border-2 border-gray-200 rounded-xl text-gray-700 hover:border-blue-300 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                    <div class="flex items-center justify-center space-x-3">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                        </svg>
                                        <span class="font-medium">Se connecter avec Google</span>
                                    </div>
                                </button>
                                <div class="text-center">
                                    <p class="text-sm text-gray-500">
                                        Connexion sécurisée via le système d'authentification ANEP
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Credentials Authentication -->
                            <form x-show="authMode === 'credentials'" @submit.prevent="handleCredentialsLogin" class="space-y-6">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
                                    <input type="email" id="email" x-model="formData.email" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                           placeholder="votre.email@anep.ma" required>
                                    <p x-show="errors.email" x-text="errors.email" class="mt-2 text-sm text-red-600"></p>
                                </div>
                                
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
                                    <input type="password" id="password" x-model="formData.password"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                           placeholder="Votre mot de passe" required>
                                    <p x-show="errors.password" x-text="errors.password" class="mt-2 text-sm text-red-600"></p>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <label class="flex items-center space-x-2">
                                        <input type="checkbox" x-model="formData.rememberDevice" 
                                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="text-sm text-gray-600">Se souvenir de cet appareil</span>
                                    </label>
                                    <button type="button" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                        <a href="/forgot-password" class="text-blue-600 hover:text-blue-700 font-medium">Mot de passe oublié ?</a>
                                    </button>
                                </div>
                                
                                <button type="submit" :disabled="isLoading"
                                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-6 rounded-xl hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all font-medium">
                                    <span x-show="!isLoading">Se connecter</span>
                                    <span x-show="isLoading" class="flex items-center justify-center">
                                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Connexion...
                                    </span>
                                </button>
                            </form>
                        </div>
                        
                        <!-- MFA Step -->
                        <div x-show="currentStep === 'mfa'">
                            <div class="text-center mb-6">
                                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-2xl text-gray-900 mb-2">
                                    Vérification en deux étapes
                                </h3>
                                <p class="text-gray-600">
                                    Entrez le code de vérification envoyé sur votre appareil
                                </p>
                            </div>
                            
                            <form @submit.prevent="handleMFAVerification" class="space-y-6">
    <div>
        <label for="mfaCode" class="block text-sm font-medium text-gray-700 mb-2">Code MFA</label>
        <input type="text" id="mfaCode" x-model="formData.mfaCode" maxlength="6" required placeholder="Code reçu par email ou app" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all text-center font-mono text-lg">
        <p x-show="errors.mfaCode" x-text="errors.mfaCode" class="mt-2 text-sm text-red-600"></p>
    </div>
    <div class="text-center">
        <button type="button" @click="handleResendMFA" :disabled="isLoading" class="text-sm text-purple-600 hover:text-purple-800 font-medium">Renvoyer le code</button>
    </div>
    <button type="submit" :disabled="isLoading" class="w-full px-6 py-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">Vérifier</button>
</form>
                        </div>
                        
                        <!-- Role Selection Step -->
                        <div x-show="currentStep === 'role_selection'">
                            <div class="text-center mb-6">
                                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-2xl text-gray-900 mb-2">
                                    Sélection du Rôle et des Comités
                                </h3>
                                <p class="text-gray-600">
                                    Choisissez votre rôle et les comités auxquels vous souhaitez accéder
                                </p>
                            </div>
                            
                            <!-- User Profile Summary -->
                            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-gray-300 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900" x-text="user?.name || 'Utilisateur'"></h4>
                                        <p class="text-sm text-gray-600" x-text="user?.email || 'email@anep.ma'"></p>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="flex items-center space-x-1">
                                            <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                            <span class="text-xs text-emerald-600">Connecté</span>
                                        </div>
                                        <button @click="handleLogout" class="px-3 py-1 text-xs text-gray-600 hover:text-gray-900 border border-gray-300 rounded">
                                            Déconnexion
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Role Selection -->
                            <div class="space-y-3 mb-6">
                                <h4 class="font-semibold text-gray-900">Sélectionnez votre rôle</h4>
                                <template x-for="role in availableRoles" :key="role.value">
                                    <div @click="selectRole(role)" 
                                         :class="selectedRole?.value === role.value ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'"
                                         class="p-4 border-2 rounded-xl cursor-pointer transition-all">
                                        <div class="flex items-start space-x-3">
                                            <div :class="selectedRole?.value === role.value ? 'bg-blue-100' : 'bg-gray-100'"
                                                 class="w-10 h-10 rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5" :class="selectedRole?.value === role.value ? role.color : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="role.iconPath"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h5 class="font-semibold text-gray-900" x-text="role.label"></h5>
                                                <p class="text-sm text-gray-600 mb-2" x-text="role.description"></p>
                                                <div class="flex flex-wrap gap-1">
                                                    <template x-for="permission in role.permissions" :key="permission">
                                                        <span class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600" x-text="permission.replace('_', ' ')"></span>
                                                    </template>
                                                </div>
                                            </div>
                                            <div x-show="selectedRole?.value === role.value">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- Committee Selection -->
                            <div x-show="selectedRole" class="space-y-3 mb-6">
                                <h4 class="font-semibold text-gray-900">Comités disponibles</h4>
                                <template x-for="committee in availableCommittees" :key="committee.value">
                                    <div @click="toggleCommittee(committee.value)"
                                         :class="selectedCommittees.includes(committee.value) ? 'border-emerald-500 bg-emerald-50' : 'border-gray-200 hover:border-gray-300'"
                                         class="p-4 border-2 rounded-xl cursor-pointer transition-all">
                                        <div class="flex items-start space-x-3">
                                            <div :class="selectedCommittees.includes(committee.value) ? 'bg-emerald-100' : 'bg-gray-100'"
                                                 class="w-10 h-10 rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5" :class="selectedCommittees.includes(committee.value) ? 'text-emerald-600' : committee.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="committee.iconPath"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h5 class="font-semibold text-gray-900" x-text="committee.label"></h5>
                                                <p class="text-sm text-gray-600 mb-2" x-text="committee.description"></p>
                                                <div class="flex items-center space-x-4 text-xs text-gray-500">
                                                    <span x-text="committee.stats.documents + ' docs'"></span>
                                                    <span x-text="committee.stats.meetings + ' réunions'"></span>
                                                    <span x-text="committee.stats.actions + ' actions'"></span>
                                                </div>
                                            </div>
                                            <div x-show="selectedCommittees.includes(committee.value)">
                                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                <div class="text-sm text-gray-500">
                                    <span x-show="selectedRole && selectedCommittees.length > 0">
                                        Rôle: <strong x-text="selectedRole?.label || ''"></strong> • 
                                        Comités: <strong x-text="selectedCommittees.length"></strong>
                                    </span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <button @click="handleLogout" class="px-4 py-2 border border-gray-300 rounded-xl text-gray-600 hover:text-gray-900 hover:border-gray-400 transition-colors">
                                        Retour
                                    </button>
                                    <button @click="handleRoleSelection" 
                                            :disabled="!selectedRole || selectedCommittees.length === 0 || isLoading"
                                            class="px-6 py-2 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                                        <span x-show="!isLoading">Accéder à la plateforme</span>
                                        <span x-show="isLoading" class="flex items-center">
                                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Initialisation...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Error Display -->
                        <div x-show="errors.general" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-xl">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm text-red-600" x-text="errors.general"></p>
                            </div>
                        </div>
                        
                        <!-- Security Warning -->
                        <div x-show="attemptCount >= 2" class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <p class="text-sm text-amber-600">
                                    Attention: <span x-text="attemptCount"></span> tentatives échouées. Compte temporairement verrouillé après 5 tentatives.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            
            <!-- CTA Buttons -->
            <div class="text-center pb-12">
                <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                        <button @click="showAccessRequest = true" 
                                class="px-8 py-3 text-sm font-semibold text-white bg-white/10 border border-white/20 rounded-xl hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all backdrop-blur-sm">
                            Demander un accès
                        </button>
                        <button @click="showAdminRegistration = true" 
                                class="px-8 py-3 text-sm font-semibold text-white bg-white/10 border border-white/20 rounded-xl hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all backdrop-blur-sm">
                            Créer un compte administrateur
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Access Request Modal -->
        <div x-show="showAccessRequest" 
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 transition-opacity bg-black/50 backdrop-blur-sm" @click="showAccessRequest = false"></div>
                
                <div class="relative w-full max-w-md max-h-[90vh] p-6 overflow-y-auto bg-white shadow-2xl rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Demande d'accès à la plateforme</h3>
                        </div>
                        <button @click="showAccessRequest = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <form @submit.prevent="submitAccessRequest()" class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nom complet *</label>
                            <input type="text" x-model="accessRequest.name" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="Votre nom complet">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email professionnel *</label>
                            <input type="email" x-model="accessRequest.email" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="votre.email@anep.ma">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Fonction *</label>
                            <input type="text" x-model="accessRequest.position" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                   placeholder="Votre fonction actuelle">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Comité(s) d'intérêt *</label>
                            <select x-model="accessRequest.committees" multiple required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="audit" class="py-2">Comité d'Audit</option>
                                <option value="governance" class="py-2">Comité de Gouvernance</option>
                                                        <option value="strategic" class="py-2">Comité des Orientations Stratégiques</option>
                        <option value="board" class="py-2">Conseil d'Administration</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs comités</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Motif de la demande *</label>
                            <textarea x-model="accessRequest.reason" rows="4" required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                      placeholder="Expliquez pourquoi vous avez besoin d'accéder à la plateforme..."></textarea>
                        </div>
                        
                        <div class="flex items-center justify-end space-x-4 pt-6">
                            <button type="button" @click="showAccessRequest = false"
                                    class="px-6 py-3 text-sm font-semibold text-gray-700 bg-gray-100 border border-gray-300 rounded-xl hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-all">
                                Annuler
                            </button>
                            <button type="submit" 
                                    :disabled="accessRequestSubmitting"
                                    class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 border border-transparent rounded-xl hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                <span x-show="!accessRequestSubmitting">Envoyer la demande</span>
                                <span x-show="accessRequestSubmitting" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Envoi en cours...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Admin Registration Modal -->
        <div x-show="showAdminRegistration" 
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 transition-opacity bg-black/50 backdrop-blur-sm" @click="showAdminRegistration = false"></div>
                
                <div class="relative w-full max-w-md max-h-[90vh] p-6 overflow-y-auto bg-white shadow-2xl rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Créer un compte administrateur</h3>
                        </div>
                        <button @click="showAdminRegistration = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div>
                                <h4 class="text-sm font-semibold text-yellow-800">Accès Administrateur</h4>
                                <p class="text-xs text-yellow-700 mt-1">Ce compte aura des privilèges complets sur la plateforme. Assurez-vous d'utiliser des informations sécurisées.</p>
                            </div>
                        </div>
                    </div>
                    
                    <form @submit.prevent="submitAdminRegistration()" class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nom complet *</label>
                            <input type="text" x-model="adminRegistration.name" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                   placeholder="Nom complet de l'administrateur">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email professionnel *</label>
                            <input type="email" x-model="adminRegistration.email" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                   placeholder="admin@anep.ma">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe *</label>
                            <input type="password" x-model="adminRegistration.password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                   placeholder="Mot de passe sécurisé (min. 8 caractères)">
                            <p class="text-xs text-gray-500 mt-1">Le mot de passe doit contenir au moins 8 caractères</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer le mot de passe *</label>
                            <input type="password" x-model="adminRegistration.password_confirmation" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                   placeholder="Confirmez votre mot de passe">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Code d'activation *</label>
                            <input type="text" x-model="adminRegistration.activation_code" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                                   placeholder="Code d'activation administrateur">
                            <p class="text-xs text-gray-500 mt-1">Code requis pour créer un compte administrateur</p>
                        </div>
                        
                        <div class="flex items-center justify-end space-x-4 pt-6">
                            <button type="button" @click="showAdminRegistration = false"
                                    class="px-6 py-3 text-sm font-semibold text-gray-700 bg-gray-100 border border-gray-300 rounded-xl hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-all">
                                Annuler
                            </button>
                            <button type="submit" 
                                    :disabled="adminRegistrationSubmitting"
                                    class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-green-600 to-emerald-600 border border-transparent rounded-xl hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                                <span x-show="!adminRegistrationSubmitting">Créer le compte</span>
                                <span x-show="adminRegistrationSubmitting" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Création en cours...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MFA Information Modal -->
        <div x-show="showMFAInfo" 
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 transition-opacity bg-black/50 backdrop-blur-sm" @click="showMFAInfo = false"></div>
                
                <div class="relative w-full max-w-md max-h-[90vh] p-6 overflow-y-auto bg-white shadow-2xl rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Configuration MFA</h3>
                        </div>
                        <button @click="showMFAInfo = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-6">
                        <!-- Success Message -->
                        <div class="p-4 bg-green-50 border border-green-200 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <h4 class="text-sm font-semibold text-green-800">Compte créé avec succès !</h4>
                                    <p class="text-xs text-green-700 mt-1">Votre compte administrateur a été créé. Configurez maintenant l'authentification multi-facteurs.</p>
                                </div>
                            </div>
                        </div>

                        <!-- MFA Secret -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Clé secrète MFA</label>
                            <div class="flex items-center space-x-2">
                                <input type="text" :value="mfaInfo && mfaInfo.secret ? mfaInfo.secret : ''" readonly
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-700 font-mono text-sm">
                                <button @click="navigator.clipboard.writeText(mfaInfo && mfaInfo.secret ? mfaInfo.secret : '')" 
                                        class="px-3 py-3 border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Utilisez cette clé pour configurer votre application d'authentification (Google Authenticator, Authy, etc.)</p>
                        </div>

                        <!-- Temporary MFA Code -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Code MFA temporaire (pour test)</label>
                            <div class="flex items-center space-x-2">
                                <input type="text" :value="mfaInfo && mfaInfo.temp_code ? mfaInfo.temp_code : ''" readonly
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-700 font-mono text-lg text-center">
                                <button @click="navigator.clipboard.writeText(mfaInfo && mfaInfo.temp_code ? mfaInfo.temp_code : '')" 
                                        class="px-3 py-3 border border-gray-300 rounded-xl text-gray-600 hover:bg-gray-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Code temporaire pour tester la connexion. Utilisez ce code lors de votre première connexion.</p>
                        </div>

                        <!-- Instructions -->
                        <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                            <h4 class="text-sm font-semibold text-blue-800 mb-2">Instructions :</h4>
                            <ol class="text-xs text-blue-700 space-y-1">
                                <li>1. Copiez la clé secrète et configurez votre app d'authentification</li>
                                <li>2. Notez le code temporaire pour votre première connexion</li>
                                <li>3. Connectez-vous avec votre email et mot de passe</li>
                                <li>4. Utilisez le code temporaire ou généré par votre app</li>
                            </ol>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6">
                            <button @click="showMFAInfo = false"
                                    class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-purple-600 border border-transparent rounded-xl hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                                Compris
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- ANEP Info -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-lg">A</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-xl">ANEP</h3>
                            <p class="text-gray-400 text-sm">Agence Nationale des Equipements Publics</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-6 max-w-md">
                        Plateforme complète de gestion documentaire pour les comités stratégiques. <br>
                        Optimisez la gestion et la traçabilité de vos réunions et documents officiels.
                    </p>
                    <div class="flex space-x-4">
                        <a href="https://www.anep.ma/" target="_blank" class="text-gray-400 hover:text-white transition-colors">Site officiel</a>
                        <a href="https://www.linkedin.com/company/anep-maroc" target="_blank" class="text-gray-400 hover:text-white transition-colors">LinkedIn</a>
                    </div>
                </div>

                <!-- Solutions -->
                <div>
                    <h4 class="font-semibold text-lg mb-4">Solutions</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Gestion des Réunions</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Gestion Documentaire</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Suivi des Actions</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Tableaux de Bord</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-semibold text-lg mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>Adresse : Rue Bani Abid, Avenue Mohamed Ben Hassan Alouazzani, Hay Nahdda 2, Takaddoum – Rabat.</li>
                        <li>Téléphone : +212 538 00 51 00</li>
                        <li>Email : contact@anep.ma</li>
                        <li>Fax : 05 37 75 14 20</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">
                        © 2025 ANEP. Tous droits réservés.
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Mentions légales</a>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Politique de confidentialité</a>
                        <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Conditions d'utilisation</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('authenticationApp', () => ({
                // State variables
                currentStep: 'authentication',
                authMode: 'credentials',
                isLoading: false,
                errors: {},
                formData: {
                    email: '',
                    password: '',
                    mfaCode: '',
                    rememberDevice: false
                },
                attemptCount: 0,
                user: null,
                
                // Available roles
                availableRoles: [
                    {
                        value: 'admin',
                        label: 'Administrateur Système',
                        description: 'Accès complet à tous les comités et fonctions administratives',
                        color: 'text-red-600',
                        iconPath: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                        permissions: ['all_committees', 'user_management', 'system_settings', 'audit_trails'],
                        committees: ['audit', 'governance', 'strategic', 'board']
                    },
                    {
                        value: 'committee_member',
                        label: 'Membre de Comité',
                        description: 'Accès aux comités assignés avec permissions de consultation et contribution',
                        color: 'text-blue-600',
                        iconPath: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z',
                        permissions: ['assigned_committees', 'document_access', 'meeting_participation'],
                        committees: ['audit', 'governance']
                    },
                    {
                        value: 'staff',
                        label: 'Personnel Administratif',
                        description: 'Gestion opérationnelle des documents et préparation des réunions',
                        color: 'text-green-600',
                        iconPath: 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6',
                        permissions: ['document_management', 'meeting_preparation', 'scheduling'],
                        committees: ['audit', 'governance', 'strategic']
                    },
                    {
                        value: 'advisor',
                        label: 'Conseiller Externe',
                        description: 'Consultation spécialisée et accès limité aux documents pertinents',
                        color: 'text-purple-600',
                        iconPath: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                        permissions: ['consultation_access', 'specific_documents'],
                        committees: ['audit']
                    }
                ],
                selectedRole: null,
                
                // Available committees
                committees: [
                    {
                        value: 'audit',
                        label: 'Comité d\'Audit',
                        description: 'Contrôle et supervision financière',
                        color: 'text-blue-600',
                        iconPath: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                        stats: { documents: 0, meetings: 0, actions: 0 }
                    },
                    {
                        value: 'governance',
                        label: 'Comité de Gouvernance',
                        description: 'Politiques et procédures organisationnelles',
                        color: 'text-green-600',
                        iconPath: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0h3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                        stats: { documents: 0, meetings: 0, actions: 0 }
                    },
                    {
                        value: 'strategic',
                        label: 'Comité des Orientations Stratégiques',
                        description: 'Vision et stratégie à long terme',
                        color: 'text-purple-600',
                        iconPath: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        stats: { documents: 0, meetings: 0, actions: 0 }
                    },
                    {
                        value: 'board',
                        label: 'Conseil d\'Administration',
                        description: 'Direction exécutive et décisions stratégiques',
                        color: 'text-amber-600',
                        iconPath: 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z',
                        stats: { documents: 0, meetings: 0, actions: 0 }
                    }
                ],
                selectedCommittees: [],
                
                // Access Request Modal
                showAccessRequest: false,
                accessRequest: {
                    name: '',
                    email: '',
                    position: '',
                    committees: [],
                    reason: ''
                },
                accessRequestSubmitting: false,
                
                // Admin Registration Modal
                showAdminRegistration: false,
                adminRegistration: {
                    name: '',
                    email: '',
                    password: '',
                    password_confirmation: '',
                    activation_code: ''
                },
                adminRegistrationSubmitting: false,
                mfaInfo: null,
                showMFAInfo: false,
                
                init() {
                    this.loadCommitteeStats();
                },

                loadCommitteeStats() {
                    fetch('/api/auth/committee-stats')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.stats) {
                                // Mettre à jour les statistiques des comités
                                this.committees.forEach(committee => {
                                    if (data.stats[committee.value]) {
                                        committee.stats = data.stats[committee.value];
                                    }
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Erreur lors du chargement des statistiques:', error);
                        });
                },
                
                get availableCommittees() {
                    if (!this.selectedRole || !this.selectedRole.committees) return [];
                    return this.committees.filter(c => this.selectedRole.committees.includes(c.value));
                },
                
                clearErrors() {
                    this.errors = {};
                },
                
                handleSSOProvider(provider) {
                    // Redirection vers l'authentification SSO réelle
                    window.location.href = `/auth/${provider}/redirect`;
                },
                
                handleCredentialsLogin() {
                    this.clearErrors();

                    // Validation
                    if (!this.formData.email) {
                        this.errors.email = "L'adresse email est requise";
                        return;
                    }
                    if (!this.formData.password) {
                        this.errors.password = "Le mot de passe est requis";
                        return;
                    }

                    this.isLoading = true;

                    fetch('/api/auth/credentials', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            email: this.formData.email,
                            password: this.formData.password
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (data.requires_mfa) {
                                this.user = { email: this.formData.email };
                                this.currentStep = 'mfa';
                            } else {
                                this.user = data.user;
                                this.currentStep = 'role_selection';
                            }
                        } else {
                            this.attemptCount++;
                            this.errors.general = data.message || 'Identifiants incorrects';
                        }
                        this.isLoading = false;
                    })
                    .catch(error => {
                        this.errors.general = 'Erreur de connexion au serveur.';
                        this.isLoading = false;
                    });
                },
                
                handleMFAVerification() {
                    this.clearErrors();
                    if (!this.formData.mfaCode) {
                        this.errors.mfaCode = 'Le code de vérification est requis';
                        return;
                    }
                    this.isLoading = true;
                    fetch('/api/auth/mfa-verify', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            mfa_code: this.formData.mfaCode
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.currentStep = 'role_selection';
                        } else {
                            this.errors.mfaCode = data.message || 'Code de vérification incorrect';
                        }
                        this.isLoading = false;
                    })
                    .catch(error => {
                        this.errors.mfaCode = 'Erreur de connexion au serveur.';
                        this.isLoading = false;
                    });
                },
                
                handleResendMFA() {
                    this.clearErrors();
                    this.isLoading = true;
                    fetch('/api/auth/mfa-resend', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Code MFA envoyé par email. Vérifiez votre boîte de réception.\n\nLe code expire dans ' + (data.time_remaining || 30) + ' secondes.');
                        } else {
                            this.errors.mfaCode = data.message || 'Erreur lors de l\'envoi du code.';
                        }
                        this.isLoading = false;
                    })
                    .catch(error => {
                        this.errors.mfaCode = 'Erreur de connexion au serveur.';
                        this.isLoading = false;
                    });
                },

                selectRole(role) {
                    this.selectedRole = role;
                    // Auto-select committees based on role
                    if (role.value === 'admin') {
                        this.selectedCommittees = role.committees;
                    } else {
                        this.selectedCommittees = role.committees.slice(0, 2);
                    }
                },
                
                toggleCommittee(committeeValue) {
                    if (this.selectedRole?.value === 'admin') {
                        if (this.selectedCommittees.includes(committeeValue)) {
                            this.selectedCommittees = this.selectedCommittees.filter(c => c !== committeeValue);
                        } else {
                            this.selectedCommittees.push(committeeValue);
                        }
                    }
                },
                
                handleRoleSelection() {
                    if (!this.selectedRole || this.selectedCommittees.length === 0) return;
                    
                    this.isLoading = true;
                    
                    // Mock navigation
                    setTimeout(() => {
                        window.location.href = '/dashboard';
                    }, 2000);
                },
                
                handleLogout() {
                    this.user = null;
                    this.selectedRole = null;
                    this.selectedCommittees = [];
                    this.currentStep = 'authentication';
                    this.formData = {
                        email: '',
                        password: '',
                        mfaCode: '',
                        rememberDevice: false
                    };
                    this.clearErrors();
                    this.attemptCount = 0;
                },

                submitAccessRequest() {
  this.accessRequestSubmitting = true;
  this.clearErrors();

  fetch('/api/access-request', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({
      name: this.accessRequest.name,
      email: this.accessRequest.email,
      position: this.accessRequest.position,
      committees: this.accessRequest.committees,
      reason: this.accessRequest.reason
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data && data.success) {
      this.showAccessRequest = false;
      this.accessRequest = { name: '', email: '', position: '', committees: [], reason: '' };
      alert(data.message || "Votre demande d'accès a été envoyée avec succès !");
    } else {
      alert((data && data.message) || "Erreur lors de l'envoi de la demande.");
    }
    this.accessRequestSubmitting = false;
  })
  .catch(error => {
    console.error('Access request error:', error);
    alert('Erreur de connexion au serveur.');
    this.accessRequestSubmitting = false;
  });
},

                submitAdminRegistration() {
                    this.adminRegistrationSubmitting = true;
                    this.clearErrors();

                    fetch('/api/admin-registration', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            name: this.adminRegistration.name,
                            email: this.adminRegistration.email,
                            password: this.adminRegistration.password,
                            password_confirmation: this.adminRegistration.password_confirmation,
                            activation_code: this.adminRegistration.activation_code
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showAdminRegistration = false;
                            this.adminRegistration = {
                                name: '',
                                email: '',
                                password: '',
                                password_confirmation: '',
                                activation_code: ''
                            };
                            // Affiche MFA info si disponible
                            if (data.mfa_secret || data.temp_mfa_code) {
                                this.mfaInfo = {
                                    secret: data.mfa_secret || '',
                                    temp_code: data.temp_mfa_code || ''
                                };
                                this.showMFAInfo = true;
                            }
                            alert(data.message || 'Compte administrateur créé avec succès.');
                        } else {
                            this.errors.general = data.message || 'Erreur lors de la création du compte administrateur';
                        }
                        this.adminRegistrationSubmitting = false;
                    })
                    .catch(error => {
                        this.errors.general = 'Erreur de connexion. Veuillez réessayer.';
                        this.adminRegistrationSubmitting = false;
                    });
                }
            }));
        });
    </script>
</body>
</html>