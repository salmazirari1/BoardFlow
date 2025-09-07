@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Modifier l'action</h1>
                    <p class="mt-1 text-sm text-gray-600">
                        Modifier les détails de l'action #{{ $actionItem->id }} dans le système de gouvernance
                    </p>
                </div>
                <a href="{{ route('action-items.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour à la liste
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white shadow-lg rounded-xl border border-gray-200">
            <form action="{{ route('action-items.update', $actionItem) }}" method="POST" class="p-8 space-y-8">
                @csrf
                @method('PUT')
                
                <!-- Title Section -->
                <div class="space-y-2">
                    <label for="title" class="text-sm font-medium text-gray-900">
                        Titre de l'action <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $actionItem->title) }}" required
                           placeholder="Entrez le titre de l'action..."
                           class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-gray-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('title') border-red-500 focus-visible:ring-red-500 @enderror">
                    @error('title')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description Section -->
                <div class="space-y-2">
                    <label for="description" class="text-sm font-medium text-gray-900">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4" placeholder="Décrivez les détails de l'action..."
                              class="flex w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white placeholder:text-gray-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 resize-none @error('description') border-red-500 focus-visible:ring-red-500 @enderror">{{ old('description', $actionItem->description) }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Committee and Meeting Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="committee_id" class="text-sm font-medium text-gray-900">
                            Comité <span class="text-red-500">*</span>
                        </label>
                        <select name="committee_id" id="committee_id" required
                                class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('committee_id') border-red-500 focus-visible:ring-red-500 @enderror">
                            <option value="">Sélectionner un comité</option>
                            @foreach($committees as $committee)
                                <option value="{{ $committee->id }}" {{ old('committee_id', $actionItem->committee_id) == $committee->id ? 'selected' : '' }}>
                                    {{ $committee->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('committee_id')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="meeting_id" class="text-sm font-medium text-gray-900">
                            Réunion (optionnel)
                        </label>
                        <select name="meeting_id" id="meeting_id"
                                class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('meeting_id') border-red-500 focus-visible:ring-red-500 @enderror">
                            <option value="">Aucune réunion</option>
                            @foreach($meetings as $meeting)
                                <option value="{{ $meeting->id }}" {{ old('meeting_id', $actionItem->meeting_id) == $meeting->id ? 'selected' : '' }}>
                                    {{ $meeting->title }} ({{ \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('meeting_id')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Assignee and Due Date Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="assigned_to" class="text-sm font-medium text-gray-900">
                            Assigné à
                        </label>
                        <select name="assigned_to" id="assigned_to"
                                class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('assigned_to') border-red-500 focus-visible:ring-red-500 @enderror">
                            <option value="">Non assigné</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assigned_to', $actionItem->assigned_to) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="due_date" class="text-sm font-medium text-gray-900">
                            Date d'échéance
                        </label>
                        <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $actionItem->due_date ? $actionItem->due_date->format('Y-m-d') : '') }}"
                               class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('due_date') border-red-500 focus-visible:ring-red-500 @enderror">
                        @error('due_date')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Priority and Status Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="priority" class="text-sm font-medium text-gray-900">
                            Priorité <span class="text-red-500">*</span>
                        </label>
                        <select name="priority" id="priority" required
                                class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('priority') border-red-500 focus-visible:ring-red-500 @enderror">
                            <option value="">Sélectionner une priorité</option>
                            <option value="critique" {{ old('priority', $actionItem->priority) == 'critique' ? 'selected' : '' }}>Critique</option>
                            <option value="élevée" {{ old('priority', $actionItem->priority) == 'élevée' ? 'selected' : '' }}>Élevée</option>
                            <option value="moyenne" {{ old('priority', $actionItem->priority) == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                            <option value="faible" {{ old('priority', $actionItem->priority) == 'faible' ? 'selected' : '' }}>Faible</option>
                        </select>
                        @error('priority')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="text-sm font-medium text-gray-900">
                            Statut <span class="text-red-500">*</span>
                        </label>
                        <select name="status" id="status" required
                                class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('status') border-red-500 focus-visible:ring-red-500 @enderror">
                            <option value="">Sélectionner un statut</option>
                            <option value="nouveau" {{ old('status', $actionItem->status) == 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                            <option value="en_cours" {{ old('status', $actionItem->status) == 'en_cours' ? 'selected' : '' }}>En cours</option>
                            <option value="en_attente" {{ old('status', $actionItem->status) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="terminé" {{ old('status', $actionItem->status) == 'terminé' ? 'selected' : '' }}>Terminé</option>
                            <option value="annulé" {{ old('status', $actionItem->status) == 'annulé' ? 'selected' : '' }}>Annulé</option>
                        </select>
                        @error('status')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Progress Section -->
                <div class="space-y-2">
                    <label for="progress" class="text-sm font-medium text-gray-900">
                        Progression (%)
                    </label>
                    <input type="number" name="progress" id="progress" min="0" max="100" value="{{ old('progress', $actionItem->progress) }}"
                           placeholder="0"
                           class="flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('progress') border-red-500 focus-visible:ring-red-500 @enderror">
                    @error('progress')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons Section -->
                <div class="flex items-center justify-end space-x-3 pt-8 border-t border-gray-200">
                    <a href="{{ route('action-items.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Annuler
                    </a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-800 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 