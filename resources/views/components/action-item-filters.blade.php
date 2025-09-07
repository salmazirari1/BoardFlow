@props(['filters', 'savedPresets', 'committees', 'users'])

<div class="bg-white border-b border-gray-200">
    <!-- Search Bar -->
    <form method="GET" action="{{ route('action-items.index') }}" class="p-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Rechercher par titre ou description..." 
                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Filter Toggle -->
    <div class="px-4 pb-4">
        <div class="flex items-center justify-between">
            <button id="filterToggle" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-10 px-4 py-2 border border-gray-300 hover:bg-sky-50 hover:text-sky-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2">
                <span>Filtres avancés</span>
                <svg id="filterIcon" class="w-4 h-4 ml-2 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
                <span id="activeFiltersCount" class="ml-2 px-2 py-1 bg-blue-800 text-white rounded-full text-xs" style="display: none;">0</span>
            </button>
            
            <div class="flex items-center space-x-2">
                <button id="clearFilters" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 hover:bg-sky-50 hover:text-sky-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2" style="display: none;">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Effacer
                </button>
                
                <!-- Saved Presets -->
                @if(count($savedPresets) > 0)
                    <div class="relative">
                        <select id="presetSelect" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                            <option value="">Préréglages</option>
                            @foreach($savedPresets as $preset)
                                <option value="{{ $preset['name'] }}">{{ $preset['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Advanced Filters -->
    <div id="advancedFilters" class="px-4 pb-4 border-t border-gray-200 bg-gray-50/30" style="display: none;">
        <form method="GET" action="{{ route('action-items.index') }}" class="space-y-4 pt-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Committee Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">Comité</label>
                    <select name="committee" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Tous les comités</option>
                        @foreach($committees as $committee)
                            <option value="{{ $committee->id }}" {{ request('committee') == $committee->id ? 'selected' : '' }}>
                                {{ $committee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">Statut</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Tous les statuts</option>
                        <option value="nouveau" {{ request('status') == 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                        <option value="en_cours" {{ request('status') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="en_attente" {{ request('status') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="terminé" {{ request('status') == 'terminé' ? 'selected' : '' }}>Terminé</option>
                        <option value="annulé" {{ request('status') == 'annulé' ? 'selected' : '' }}>Annulé</option>
                    </select>
                </div>
                
                <!-- Priority Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">Priorité</label>
                    <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Toutes les priorités</option>
                        <option value="critique" {{ request('priority') == 'critique' ? 'selected' : '' }}>Critique</option>
                        <option value="élevée" {{ request('priority') == 'élevée' ? 'selected' : '' }}>Élevée</option>
                        <option value="moyenne" {{ request('priority') == 'moyenne' ? 'selected' : '' }}>Moyenne</option>
                        <option value="faible" {{ request('priority') == 'faible' ? 'selected' : '' }}>Faible</option>
                    </select>
                </div>
                
                <!-- Assignee Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">Assigné à</label>
                    <select name="assignee" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Tous les assignés</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('assignee') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Date Range Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-900 mb-2">Échéance</label>
                    <select name="dateRange" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Toutes les dates</option>
                        <option value="today" {{ request('dateRange') == 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                        <option value="week" {{ request('dateRange') == 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ request('dateRange') == 'month' ? 'selected' : '' }}>Ce mois</option>
                        <option value="overdue" {{ request('dateRange') == 'overdue' ? 'selected' : '' }}>En retard</option>
                        <option value="custom" {{ request('dateRange') == 'custom' ? 'selected' : '' }}>Personnalisé</option>
                    </select>
                </div>
                
                <!-- Custom Date Range -->
                <div id="customDateRange" class="col-span-2" style="display: none;">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-900 mb-2">Date de début</label>
                            <input type="date" name="startDate" value="{{ request('startDate') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900 mb-2">Date de fin</label>
                            <input type="date" name="endDate" value="{{ request('endDate') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 bg-white">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Preset -->
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex items-center space-x-2">
                    <button type="button" id="savePresetBtn" class="px-3 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        Sauvegarder les filtres
                    </button>
                </div>
            </div>

            <!-- Filter Actions -->
            <div class="flex space-x-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Filtrer
                </button>
                <a href="{{ route('action-items.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>
</div> 