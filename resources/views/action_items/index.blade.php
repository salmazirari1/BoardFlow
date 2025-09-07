@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <header class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Suivi des Actions
                </h1>
                <p class="text-gray-600 mt-1">
                    Gestion et suivi des actions issues des comités de gouvernance
                </p>
            </div>
            
            <div class="flex items-center space-x-4">
                <x-notification-center />
                <a href="{{ route('action-items.create') }}" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-10 px-4 py-2 bg-blue-800 text-white hover:bg-blue-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Nouvelle Action
                </a>
            </div>
        </div>
    </header>

    <!-- Stats Dashboard -->
    <div class="p-6">
        <x-action-item-stats :actionItems="$actionItems" class="mb-6" />
    </div>

    <!-- Main Content -->
    <div class="flex h-[calc(100vh-200px)]">
        <!-- Left Panel - Filters and List -->
        <div class="w-2/5 border-r border-gray-200 flex flex-col bg-white">
            <!-- ActionItemFilters Component -->
            <x-action-item-filters :filters="$filters" :savedPresets="$savedPresets" :committees="$committees" :users="$users" />

            <!-- ActionItemList Component -->
            <div class="h-full flex flex-col">
                <!-- Header -->
                <div class="p-4 border-b border-gray-200">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-semibold text-lg text-gray-900">
                            Actions à Suivre
                        </h2>
                        <span class="text-sm text-gray-600">
                            {{ $actionItems->count() }} éléments
                        </span>
                    </div>

                    <!-- Sort Controls -->
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="text-sm text-gray-600">Trier par:</span>
                        <button data-sort="due_date" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 bg-blue-800 text-white hover:bg-blue-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Échéance
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                            </svg>
                        </button>
                        <button data-sort="priority" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 hover:bg-gray-100 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Priorité
                        </button>
                        <button data-sort="progress" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 hover:bg-gray-100 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Progression
                        </button>
                        <button data-sort="title" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 hover:bg-gray-100 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                            Titre
                        </button>
                    </div>

                    <!-- Bulk Actions -->
                    <div id="bulkActionsBar" class="flex items-center space-x-2 p-3 bg-blue-50 rounded-lg border border-blue-200" style="display: none;">
                        <span class="text-sm font-medium text-blue-800" id="selectedCount">
                            0 sélectionnés
                        </span>
                        <div class="flex space-x-1">
                            <button data-action="assign" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Assigner
                            </button>
                            <button data-action="status" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                Statut
                            </button>
                            <button data-action="priority" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                Priorité
                            </button>
                        </div>
                    </div>
                </div>

                <!-- List Header -->
                <div class="px-4 py-2 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="selectAll" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-xs font-medium text-gray-600 uppercase tracking-wide">
                            Sélectionner tout
                        </span>
                    </div>
                </div>

                <!-- Items List -->
                <div class="flex-1 overflow-y-auto">
                    @if($actionItems->count() > 0)
                        <div class="space-y-1 p-2">
                            @foreach($actionItems as $actionItem)
                                <div class="action-item-card p-4 rounded-lg border border-gray-200 transition-all duration-200 cursor-pointer hover:bg-gray-50 bg-white" data-action-id="{{ $actionItem->id }}">
                                    <div class="flex items-start space-x-3">
                                        <input type="checkbox" class="action-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-1" value="{{ $actionItem->id }}">
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between mb-2">
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-medium text-sm text-gray-900 truncate">
                                                        {{ $actionItem->title }}
                                                    </h4>
                                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2">
                                                        {{ Str::limit($actionItem->description, 100) }}
                                                    </p>
                                                </div>
                                                <div class="flex items-center space-x-2 ml-3">
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium border {{ $actionItem->priority_color }}">
                                                        {{ $actionItem->priority_label }}
                                                    </span>
                                                    @if($actionItem->is_overdue)
                                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-3">
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $actionItem->status_color }}">
                                                        {{ $actionItem->status_label }}
                                                    </span>
                                                    <div class="flex items-center space-x-1">
                                                        <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                        <span class="text-xs text-gray-600">
                                                            {{ $actionItem->assignee->name ?? 'Non assigné' }}
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center space-x-1">
                                                        <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                        </svg>
                                                        <span class="text-xs text-gray-600">
                                                            {{ $actionItem->committee->name ?? 'N/A' }}
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <div class="flex items-center space-x-3">
                                                    <div class="flex items-center space-x-1">
                                                        <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                            <div class="h-full bg-blue-800 transition-all duration-300" style="width: {{ $actionItem->progress }}%"></div>
                                                        </div>
                                                        <span class="text-xs text-gray-600 font-medium">
                                                            {{ $actionItem->progress }}%
                                                        </span>
                                                    </div>
                                                    <span class="text-xs font-medium {{ $actionItem->due_date_color }}">
                                                        @if($actionItem->due_date)
                                                            @if($actionItem->is_overdue)
                                                                {{ abs($actionItem->days_until_due) }}j retard
                                                            @elseif($actionItem->days_until_due == 0)
                                                                Aujourd'hui
                                                            @else
                                                                {{ $actionItem->days_until_due }}j restants
                                                            @endif
                                                        @else
                                                            Pas d'échéance
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="p-4 border-t border-gray-200">
                            {{ $actionItems->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="p-8 text-center">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <h3 class="font-medium text-lg text-gray-900 mb-2">
                                Aucune action trouvée
                            </h3>
                            <p class="text-gray-600">
                                Aucune action ne correspond aux filtres sélectionnés.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Panel - Detail View -->
        <div class="flex-1 bg-white">
            <div id="detailPanel" class="h-full flex items-center justify-center text-gray-500">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Sélectionnez une action</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Choisissez une action dans la liste pour voir les détails.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div id="bulkActionsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white border border-gray-200 rounded-lg shadow-lg w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-gray-900" id="modalTitle">Actions en lot</h2>
                    <p class="text-sm text-gray-500" id="modalSubtitle">0 éléments sélectionnés</p>
                </div>
            </div>
            <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div id="modalContent">
                <!-- Content will be dynamically loaded -->
            </div>

            <!-- Comment -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Commentaire (optionnel)
                </label>
                <textarea id="bulkComment" placeholder="Ajouter un commentaire sur cette modification..." class="w-full p-3 border border-gray-300 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3"></textarea>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200 bg-gray-50">
            <button id="cancelBulkAction" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Annuler
            </button>
            <button id="applyBulkAction" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                Appliquer les modifications
            </button>
        </div>
    </div>
</div>

<!-- Keyboard Shortcuts Help -->
<div class="fixed bottom-4 right-4 bg-white border border-gray-200 rounded-lg p-3 text-xs text-gray-600 shadow-lg">
    <div class="flex items-center space-x-2 mb-1">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
        </svg>
        <span class="font-medium">Raccourcis clavier</span>
    </div>
    <div class="space-y-1">
        <div>J/K ou ↑/↓ : Navigation</div>
        <div>1-5 : Changer statut</div>
    </div>
</div>

@push('scripts')
    <script>
        // Make users available globally for the modal
        window.users = @json($users);
        console.log('Users loaded:', window.users);
    </script>
    <script src="{{ asset('js/action-items.js') }}"></script>
@endpush
@endsection 