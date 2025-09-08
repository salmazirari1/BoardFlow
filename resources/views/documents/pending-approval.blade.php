@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50" x-data="documentApproval()">
    <!-- Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="px-6 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Centre d'Approbation</h1>
                    <p class="text-gray-600 mt-2">Gestion centralisée des documents en attente d'approbation</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <span class="text-sm font-medium text-gray-700">
                            {{ $documents->count() }} document(s) en attente
                        </span>
                    </div>
                    <a href="{{ route('documents.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Voir tous les documents
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Search and Filters -->
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input
                        type="text"
                        x-model="searchQuery"
                        placeholder="Rechercher dans les documents..."
                        class="w-80 pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>
                
                <!-- Quick Filters -->
                <div class="flex items-center space-x-2">
                    <button 
                        @click="filterByStatus('all')"
                        :class="currentFilter === 'all' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700'"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                    >
                        Tous ({{ $documents->count() }})
                    </button>
                    <button 
                        @click="filterByStatus('urgent')"
                        :class="currentFilter === 'urgent' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700'"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                    >
                        Urgents (0)
                    </button>
                    <button 
                        @click="filterByStatus('recent')"
                        :class="currentFilter === 'recent' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'"
                        class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
                    >
                        Récents (0)
                    </button>
                </div>
            </div>

            <!-- Bulk Actions -->
            <div class="flex items-center space-x-2" x-show="selectedDocuments.length > 0">
                <span class="text-sm text-gray-600">
                    {{ $documents->count() }} sélectionné(s)
                </span>
                <button 
                    @click="bulkApprove()"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Approuver tout
                </button>
                <button 
                    @click="bulkReject()"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Rejeter tout
                </button>
            </div>
        </div>
    </div>

    @if($documents->count() > 0)
        <!-- Documents List -->
        <div class="grid gap-6">
            @foreach($documents as $document)
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $document->name }}</h3>
                                    <p class="text-sm text-gray-500">
                                        Soumis par {{ $document->user->name ?? 'Utilisateur inconnu' }} 
                                        le {{ $document->created_at->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>
                            
                            @if($document->description)
                                <p class="text-gray-700 mb-4">{{ $document->description }}</p>
                            @endif
                            
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    {{ $document->committee->name ?? 'Comité non défini' }}
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $document->type ?? 'Document' }}
                                </span>
                                @if($document->size)
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-9 0a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2"></path>
                                        </svg>
                                        {{ number_format($document->size / 1024, 1) }} KB
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex items-center space-x-3 ml-6">
                            <a href="{{ route('documents.download', $document) }}" 
                               class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Télécharger
                            </a>
                            
                            <button @click="approveDocument({{ $document->id }})" 
                                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approuver
                            </button>
                            
                            <button @click="rejectDocument({{ $document->id }})" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Rejeter
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun document en attente</h3>
            <p class="text-gray-500 mb-6">Tous les documents ont été traités.</p>
            <a href="{{ route('documents.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                Voir tous les documents
            </a>
        </div>
    @endif
</div>

<script>
function documentApproval() {
    return {
        approveDocument(docId) {
            const comment = prompt('Commentaire d\'approbation (optionnel):');
            
            fetch(`/documents/${docId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ comment: comment })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.showNotification('Document approuvé avec succès', 'success');
                    // Recharger la page pour mettre à jour la liste
                    setTimeout(() => location.reload(), 1000);
                } else {
                    this.showNotification('Erreur lors de l\'approbation', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors de l\'approbation', 'error');
            });
        },
        
        rejectDocument(docId) {
            const reason = prompt('Raison du rejet (obligatoire):');
            if (!reason || reason.trim() === '') {
                this.showNotification('La raison du rejet est obligatoire', 'error');
                return;
            }
            
            fetch(`/documents/${docId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason: reason })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.showNotification('Document rejeté avec succès', 'success');
                    // Recharger la page pour mettre à jour la liste
                    setTimeout(() => location.reload(), 1000);
                } else {
                    this.showNotification('Erreur lors du rejet', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors du rejet', 'error');
            });
        },
        
        showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-500 text-white' : 
                type === 'error' ? 'bg-red-500 text-white' : 
                'bg-blue-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
    };
}
</script>
@endsection

