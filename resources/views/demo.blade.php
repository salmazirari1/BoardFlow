@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Démo</h1>
        <p class="text-gray-600 mb-8">Cette page présente une démonstration des composants de la plateforme.</p>
        <!-- Content of demo ... -->
        <div class="mt-12 text-center">
            <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700 font-medium">← Retour à l'accueil</a>
        </div>
    </div>
</div>
@endsection










