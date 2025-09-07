@extends('layouts.app')

@section('title', "Détails de la Demande d'Accès")

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('admin.access-requests.index') }}" class="text-blue-600 hover:underline">← Retour à la liste</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Détails de la Demande</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">Nom</p>
                <p class="text-gray-900 font-medium">{{ $accessRequest->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-gray-900 font-medium">{{ $accessRequest->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Fonction</p>
                <p class="text-gray-900 font-medium">{{ $accessRequest->position }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Comités demandés</p>
                <p class="text-gray-900 font-medium">{{ $accessRequest->committees_names }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Motif</p>
                <p class="text-gray-900">{{ $accessRequest->reason }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Statut</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $accessRequest->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($accessRequest->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                    {{ ucfirst($accessRequest->status) }}
                </span>
            </div>
            <div>
                <p class="text-sm text-gray-500">Soumise le</p>
                <p class="text-gray-900">{{ $accessRequest->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            @if($accessRequest->processed_at)
            <div>
                <p class="text-sm text-gray-500">Traitée le</p>
                <p class="text-gray-900">{{ $accessRequest->processed_at->format('d/m/Y à H:i') }}</p>
            </div>
            @endif
        </div>

        @if($accessRequest->isPending())
        <div class="mt-8 border-t pt-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Traiter la demande</h2>
            <form action="{{ route('admin.access-requests.process', $accessRequest) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes administrateur (optionnel)</label>
                    <textarea name="admin_notes" rows="4" class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring" placeholder="Ajouter une note pour l'utilisateur ou pour l'historique"></textarea>
                </div>
                <div class="flex space-x-3">
                    <button type="submit" name="action" value="approve" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">Approuver</button>
                    <button type="submit" name="action" value="reject" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">Rejeter</button>
                </div>
            </form>
        </div>
        @else
        <div class="mt-8 border-t pt-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Historique de traitement</h2>
            <p class="text-gray-700">Cette demande a été {{ $accessRequest->isApproved() ? 'approuvée' : 'rejetée' }} @if($accessRequest->processed_at) le {{ $accessRequest->processed_at->format('d/m/Y à H:i') }} @endif
                @if($accessRequest->processedBy)
                    par {{ $accessRequest->processedBy->name }}.
                @endif
            </p>
            @if($accessRequest->admin_notes)
                <div class="mt-2 p-3 bg-gray-50 rounded border">
                    <p class="text-sm text-gray-600"><strong>Notes:</strong> {{ $accessRequest->admin_notes }}</p>
                </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection