
@extends('layouts.guest')

@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-8 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4 text-center text-blue-700">Réinitialisation du mot de passe</h2>
    <p class="mb-4 text-sm text-gray-600 text-center">
        Entrez votre adresse email et vous recevrez un lien pour choisir un nouveau mot de passe.
    </p>
    @if (session('status'))
        <div class="mb-4 text-green-600 text-center">
            {{ session('status') }}
        </div>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Adresse email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('email')
                <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <a href="{{ route('enhanced-login') }}" class="text-sm text-blue-600 hover:underline">Retour à la connexion</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">Envoyer le lien</button>
        </div>
    </form>
</div>
@endsection
