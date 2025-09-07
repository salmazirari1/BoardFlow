@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-background">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-text-primary">Modifier le document</h1>
                    <p class="text-text-secondary mt-2">{{ $document->name }}</p>
                </div>
                <a href="{{ route('documents.index') }}" class="bg-secondary text-secondary-foreground px-4 py-2 rounded-lg hover:bg-secondary/90 transition-smooth">
                    Retour aux documents
                </a>
            </div>

            <!-- Document Info -->
            <div class="bg-card border border-border rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-text-primary mb-4">Informations du document</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-text-secondary mb-2">Nom du fichier</label>
                        <p class="text-text-primary">{{ $document->name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-text-secondary mb-2">Type</label>
                        <p class="text-text-primary">{{ $document->type ?? 'PDF' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-text-secondary mb-2">Taille</label>
                        <p class="text-text-primary">{{ number_format($document->size / 1024, 2) }} KB</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-text-secondary mb-2">Version</label>
                        <p class="text-text-primary">{{ $document->version ?? 'v1.0' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-text-secondary mb-2">Statut</label>
                        <span class="inline-block px-2 py-1 rounded text-xs 
                            @if($document->status === 'approved') bg-green-100 text-green-800
                            @elseif($document->status === 'review') bg-yellow-100 text-yellow-800
                            @elseif($document->status === 'draft') bg-gray-100 text-gray-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($document->status ?? 'draft') }}
                        </span>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-text-secondary mb-2">Créé le</label>
                        <p class="text-text-primary">{{ $document->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="bg-card border border-border rounded-lg p-6">
                <h2 class="text-xl font-semibold text-text-primary mb-4">Modifier les métadonnées</h2>
                
                <form method="POST" action="{{ route('documents.update', $document) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-text-secondary mb-2">Nom du document</label>
                        <input type="text" id="name" name="name" value="{{ $document->name }}" 
                               class="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-text-secondary mb-2">Description</label>
                        <textarea id="description" name="description" rows="4" 
                                  class="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">{{ $document->description }}</textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="author" class="block text-sm font-medium text-text-secondary mb-2">Auteur</label>
                            <input type="text" id="author" name="author" value="{{ $document->author }}" 
                                   class="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        
                        <div>
                            <label for="status" class="block text-sm font-medium text-text-secondary mb-2">Statut</label>
                            <select id="status" name="status" 
                                    class="w-full px-3 py-2 border border-border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="draft" {{ $document->status === 'draft' ? 'selected' : '' }}>Brouillon</option>
                                <option value="review" {{ $document->status === 'review' ? 'selected' : '' }}>En révision</option>
                                <option value="approved" {{ $document->status === 'approved' ? 'selected' : '' }}>Approuvé</option>
                                <option value="archived" {{ $document->status === 'archived' ? 'selected' : '' }}>Archivé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-4 pt-6">
                        <a href="{{ route('documents.index') }}" 
                           class="bg-secondary text-secondary-foreground px-4 py-2 rounded-lg hover:bg-secondary/90 transition-smooth">
                            Annuler
                        </a>
                        <button type="submit" 
                                class="bg-primary text-primary-foreground px-4 py-2 rounded-lg hover:bg-primary/90 transition-smooth">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 