@extends('layouts.app')

@section('title', 'Gestion des Demandes d\'Accès')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestion des Demandes d'Accès</h1>
        <p class="text-gray-600">Gérez les demandes d'accès à la plateforme ANEP Governance</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Demandes en attente -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">
                Demandes en attente 
                <span class="bg-yellow-100 text-yellow-800 text-sm font-medium px-2.5 py-0.5 rounded-full">
                    {{ $pendingRequests->count() }}
                </span>
            </h2>
        </div>
        
        @if($pendingRequests->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($pendingRequests as $request)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                            <span class="text-blue-600 font-medium">{{ substr($request->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $request->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->email }}</p>
                                        <p class="text-sm text-gray-500">{{ $request->position }}</p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <strong>Comités demandés :</strong> {{ $request->committees_names }}
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <strong>Raison :</strong> {{ Str::limit($request->reason, 100) }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-2">
                                            Demande reçue le {{ $request->created_at->format('d/m/Y à H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <form action="{{ route('admin.access-requests.process', $request) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                        Approuver
                                    </button>
                                </form>
                                <form action="{{ route('admin.access-requests.process', $request) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                        Rejeter
                                    </button>
                                </form>
                                <a href="{{ route('admin.access-requests.show', $request) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Détails
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <p class="text-gray-500">Aucune demande en attente</p>
            </div>
        @endif
    </div>

    <!-- Demandes approuvées -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">
                Demandes approuvées 
                <span class="bg-green-100 text-green-800 text-sm font-medium px-2.5 py-0.5 rounded-full">
                    {{ $approvedRequests->count() }}
                </span>
            </h2>
        </div>
        
        @if($approvedRequests->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($approvedRequests as $request)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <span class="text-green-600 font-medium">{{ substr($request->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $request->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->email }}</p>
                                        <p class="text-sm text-green-600 font-medium">✓ Approuvée le {{ $request->processed_at->format('d/m/Y à H:i') }}</p>
                                        @if($request->admin_notes)
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong>Notes :</strong> {{ $request->admin_notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('admin.access-requests.show', $request) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Détails
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">Aucune demande approuvée</p>
            </div>
        @endif
    </div>

    <!-- Demandes rejetées -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">
                Demandes rejetées 
                <span class="bg-red-100 text-red-800 text-sm font-medium px-2.5 py-0.5 rounded-full">
                    {{ $rejectedRequests->count() }}
                </span>
            </h2>
        </div>
        
        @if($rejectedRequests->count() > 0)
            <div class="divide-y divide-gray-200">
                @foreach($rejectedRequests as $request)
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                            <span class="text-red-600 font-medium">{{ substr($request->name, 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $request->name }}</h3>
                                        <p class="text-sm text-gray-500">{{ $request->email }}</p>
                                        <p class="text-sm text-red-600 font-medium">✗ Rejetée le {{ $request->processed_at->format('d/m/Y à H:i') }}</p>
                                        @if($request->admin_notes)
                                            <p class="text-sm text-gray-600 mt-1">
                                                <strong>Raison :</strong> {{ $request->admin_notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('admin.access-requests.show', $request) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Détails
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-6 py-8 text-center">
                <p class="text-gray-500">Aucune demande rejetée</p>
            </div>
        @endif
    </div>
</div>
@endsection 