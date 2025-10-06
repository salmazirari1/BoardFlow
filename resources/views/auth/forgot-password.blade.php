<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ANEP - Réinitialisation du mot de passe</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 50%, #1e40af 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .fade-in { animation: fadeIn 0.8s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Navigation aligned with enhanced-login/welcome -->
    <nav class="bg-black/50 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl flex items-center justify-center">
                        <img src="/assets/logo.png" alt="Logo BoardFlow" class="w-8 h-8" />
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-white">BoardFlow</h1>
                        <p class="text-xs text-gray-300">Gouvernance Documentaire</p>
                    </div>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors font-medium">Accueil</a>
                    <a href="{{ route('home') }}#features" class="text-gray-300 hover:text-white transition-colors font-medium">Solutions</a>
                    <a href="{{ route('home') }}#faq" class="text-gray-300 hover:text-white transition-colors font-medium">FAQ</a>
                </div>

                <!-- CTA -->
                <div class="flex items-center">
                    <a href="{{ route('enhanced-login') }}" class="bg-white/10 text-white px-6 py-2 rounded-lg font-semibold hover:bg-white/20 transition-all border border-white/20">
                        Connexion
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="min-h-screen hero-gradient relative">
        <div class="relative z-10 py-16">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="glass-card rounded-3xl p-8 md:p-12 fade-in">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h2 class="font-bold text-3xl text-gray-900 mb-3">Mot de passe oublié</h2>
                        <p class="text-gray-600 text-lg">Entrez votre adresse email pour recevoir le lien de réinitialisation.</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-6 p-3 rounded-xl text-sm text-green-800 bg-green-50 border border-green-200 text-center">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 p-3 rounded-xl text-sm text-red-700 bg-red-50 border border-red-200">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="votre.email@anep.ma">
                            @error('email')
                                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-gray-800 font-medium">← Accueil</a>
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('enhanced-login') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Retour à la connexion</a>
                                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all font-medium">Envoyer le lien</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-black py-10 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-400 text-sm">
            © 2025 BoardFlow. Tous droits réservés.
        </div>
    </footer>
</body>
</html>