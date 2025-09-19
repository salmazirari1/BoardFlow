@extends('layouts.app')

@section('content')
@php
function formatFileSize($bytes) {
    if ($bytes === 0) return '0 B';
    $k = 1024;
    $sizes = ['B', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

function formatDate($dateString) {
    return \Carbon\Carbon::parse($dateString)->format('d/m/Y H:i');
}
@endphp

<div class="flex h-screen bg-surface" x-data="documentManager()" x-init="init()">
    <script>
        // Forcer la fermeture de la modale au chargement
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (window.Alpine && Alpine.store) {
                    Alpine.store('modalState', { showNewFolderModal: false });
                }
            }, 100);
        });
    </script>
    <div class="flex h-screen"> <!-- Suppression de lg:ml-60 -->
        <!-- Left Panel - Committee Folder Tree -->
        <div class="w-80 flex-shrink-0">
            <div class="h-full flex flex-col bg-card border-r border-border">
                <!-- Header -->
                <div class="p-4 border-b border-border">
                    <h2 class="font-heading font-semibold text-lg text-text-primary mb-2">
                        Structure des Comités
                    </h2>
                    <p class="font-caption text-xs text-text-secondary">
                        Organisation hiérarchique des documents
                    </p>
                </div>

                <!-- Search -->
                <div class="p-4 border-b border-border">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input
                            type="text"
                            placeholder="Rechercher un dossier..."
                            x-model="searchFolder"
                            class="w-full pl-10 pr-4 py-2 bg-muted border border-border rounded-lg text-sm font-body text-text-primary placeholder-text-secondary focus:outline-none focus:ring-2 focus:ring-ring"
                        />
                    </div>
                </div>

                <!-- Folder Tree -->
                <div class="flex-1 overflow-y-auto p-2">
                    <div x-show="loading" class="text-center py-8">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary mx-auto"></div>
                        <p class="text-sm text-text-secondary mt-2">Chargement...</p>
                    </div>

                    <div x-show="!loading" class="space-y-1">
                        <template x-for="committee in filteredCommittees" :key="committee.id">
                            <div class="space-y-1">
                                <!-- Committee Header -->
                                <button
                                    @click="expandedCommittees.includes(committee.id) ? expandedCommittees = expandedCommittees.filter(id => id !== committee.id) : expandedCommittees.push(committee.id); selectedCommittee = committee.id"
                                    :class="selectedCommittee === committee.id ? 'bg-primary text-primary-foreground' : 'hover:bg-muted text-text-primary'"
                                    class="w-full flex items-center justify-between p-3 rounded-lg transition-smooth text-left"
                                >
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-4 h-4" :class="selectedCommittee === committee.id ? 'text-primary-foreground' : 'text-text-secondary'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="expandedCommittees.includes(committee.id) ? 'M19 9l-7 7-7-7' : 'M9 5l7 7-7 7'"></path>
                                        </svg>
                                        <div :class="selectedCommittee === committee.id ? 'bg-primary-foreground/20' : 'bg-muted'" class="w-8 h-8 rounded-lg flex items-center justify-center">
                                            <svg class="w-4 h-4" :class="selectedCommittee === committee.id ? 'text-primary-foreground' : committee.color" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getIconPath(committee.icon)"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p :class="selectedCommittee === committee.id ? 'text-primary-foreground' : 'text-text-primary'" class="font-body font-medium text-sm" x-text="committee.name"></p>
                                            <p :class="selectedCommittee === committee.id ? 'text-primary-foreground/80' : 'text-text-secondary'" class="font-caption text-xs" x-text="committee.totalDocuments + ' documents'"></p>
                                        </div>
                                    </div>
                                    <span :class="selectedCommittee === committee.id ? 'bg-primary-foreground/20 text-primary-foreground' : 'bg-muted text-text-secondary'" class="px-2 py-1 rounded text-xs font-data" x-text="committee.totalDocuments"></span>
                                </button>

                                <!-- Subfolders -->
                                <div x-show="expandedCommittees.includes(committee.id)" class="ml-6 space-y-1">
                                    <template x-for="folder in committee.folders" :key="folder.id">
                                        <div class="flex items-center space-x-1">
                                            <button
                                                @click="selectedFolder = folder.id; selectedCommittee = committee.id"
                                                :class="selectedFolder == folder.id ? 'bg-accent text-accent-foreground' : 'hover:bg-muted text-text-secondary'"
                                                class="flex-1 flex items-center justify-between p-2 rounded-lg transition-smooth text-left"
                                            >
                                                <div class="flex items-center space-x-3">
                                                    <svg class="w-3.5 h-3.5" :class="selectedFolder == folder.id ? 'text-accent-foreground' : 'text-text-secondary'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                                                    </svg>
                                                    <span :class="selectedFolder == folder.id ? 'text-accent-foreground' : 'text-text-secondary'" class="font-body text-sm" x-text="folder.name"></span>
                                                </div>
                                                <span :class="selectedFolder == folder.id ? 'bg-accent-foreground/20 text-accent-foreground' : 'bg-muted text-text-secondary'" class="px-2 py-1 rounded text-xs font-data" x-text="folder.count"></span>
                                            </button>
                                            <button
                                                @click="deleteFolder(folder.id, folder.name)"
                                                class="p-1 text-red-500 hover:text-red-700 hover:bg-red-50 rounded transition-smooth"
                                                title="Supprimer le dossier"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="p-4 border-t border-border space-y-2">
                    <button onclick="openNewFolderModal()" class="w-full bg-primary text-primary-foreground px-4 py-2 rounded-lg hover:bg-primary/90 transition-smooth flex items-center justify-center space-x-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Nouveau dossier</span>
                    </button>
                    <button onclick="openImportModal()" class="w-full bg-secondary text-secondary-foreground px-4 py-2 rounded-lg hover:bg-secondary/90 transition-smooth flex items-center justify-center space-x-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        <span>Importer documents</span>
                    </button>
                </div>

                <!-- Storage Info removed (mock) -->
            </div>
        </div>

        <!-- Center Panel - Document Grid -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header -->
            <div class="p-6 border-b border-border">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="font-heading font-bold text-2xl text-text-primary mb-2">
                            Centre de Gestion Documentaire
                        </h1>
                        <p class="font-body text-text-secondary">
                            Gestion centralisée des documents de gouvernance • <span x-text="filteredDocuments.length"></span> documents
                        </p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button onclick="openImportModal()" class="bg-secondary text-secondary-foreground px-4 py-2 rounded-lg hover:bg-secondary/90 transition-smooth flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <span>Importer</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="p-4 border-b border-border bg-card">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Search -->
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input
                                type="text"
                                placeholder="Rechercher dans les documents..."
                                x-model="search"
                                class="w-80 pl-10 pr-4 py-2 bg-muted border border-border rounded-lg text-sm font-body text-text-primary placeholder-text-secondary focus:outline-none focus:ring-2 focus:ring-ring"
                            />
                        </div>
                        
                        <!-- Status Filters -->
                        <div class="flex items-center space-x-2">
                            <button 
                                @click="statusFilter = 'all'"
                                :class="statusFilter === 'all' ? 'bg-primary text-primary-foreground' : 'bg-muted text-text-secondary hover:bg-muted/80'"
                                class="px-3 py-2 rounded-lg text-sm font-caption transition-smooth"
                            >
                                Tous
                            </button>
                            <button 
                                @click="statusFilter = 'review'"
                                :class="statusFilter === 'review' ? 'bg-blue-100 text-blue-800' : 'bg-muted text-text-secondary hover:bg-muted/80'"
                                class="px-3 py-2 rounded-lg text-sm font-caption transition-smooth flex items-center"
                            >
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                En révision
                            </button>
                            <button 
                                @click="statusFilter = 'approved'"
                                :class="statusFilter === 'approved' ? 'bg-green-100 text-green-800' : 'bg-muted text-text-secondary hover:bg-muted/80'"
                                class="px-3 py-2 rounded-lg text-sm font-caption transition-smooth flex items-center"
                            >
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                Approuvés
                            </button>
                            <button 
                                @click="statusFilter = 'rejected'"
                                :class="statusFilter === 'rejected' ? 'bg-orange-100 text-orange-800' : 'bg-muted text-text-secondary hover:bg-muted/80'"
                                class="px-3 py-2 rounded-lg text-sm font-caption transition-smooth flex items-center"
                            >
                                <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                                Rejetés
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <!-- Sort -->
                        <select x-model="sortBy" class="px-3 py-2 bg-muted border border-border rounded-lg text-sm font-body text-text-primary focus:outline-none focus:ring-2 focus:ring-ring">
                            <option value="name">Nom</option>
                            <option value="uploadDate">Date d'ajout</option>
                            <option value="lastModified">Dernière modification</option>
                            <option value="size">Taille</option>
                            <option value="type">Type</option>
                        </select>
                        <button type="button" @click="sortOrder = sortOrder === 'asc' ? 'desc' : 'asc'" class="px-2 py-2 bg-muted border border-border rounded-lg">
                            <svg x-show="sortOrder === 'asc'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                            <svg x-show="sortOrder === 'desc'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <!-- View mode -->
                        <div class="flex items-center bg-muted rounded-lg p-1">
                            <button type="button" @click="view = 'grid'" :class="view === 'grid' ? 'bg-primary text-primary-foreground' : 'bg-muted text-text-secondary'" class="px-2 py-1 rounded-l-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></button>
                            <button type="button" @click="view = 'list'" :class="view === 'list' ? 'bg-primary text-primary-foreground' : 'bg-muted text-text-secondary'" class="px-2 py-1 rounded-r-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><circle cx="3" cy="6" r="1"/><circle cx="3" cy="12" r="1"/><circle cx="3" cy="18" r="1"/></svg></button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Document Grid -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Bulk Actions Toolbar -->
                <div x-show="selectedDocuments.length > 0" class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-4 min-w-96">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-medium text-sm" x-text="selectedDocuments.length"></span>
                                </div>
                                <div>
                                    <p class="font-medium text-sm text-gray-900" x-text="selectedDocuments.length + ' document(s) sélectionné(s)'"></p>
                                    <p class="text-xs text-gray-500">Actions en lot disponibles</p>
                                </div>
                            </div>
                            
                            <button @click="selectedDocuments = []" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex items-center space-x-2 mb-4">
                            <button @click="bulkApprove()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center text-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approuver
                            </button>
                            <button @click="bulkReject()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center text-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Rejeter
                            </button>
                            <button @click="bulkDownload()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center text-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Télécharger
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Grid/List View -->
                <template x-if="view === 'grid'">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <template x-for="document in filteredDocuments" :key="document.id">
                            <div class="bg-card border border-border rounded-lg p-4 hover:elevation-1 transition-smooth cursor-pointer" @click="selectDocument(document)">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="w-10 h-10 bg-muted rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getFileIcon(document.type)"></path>
                                        </svg>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" class="rounded border-border" x-model="selectedDocuments" :value="document.id" @click.stop>
                                        <div class="relative" @click.outside="openMenuId === document.id ? openMenuId = null : null">
                                            <button class="text-text-secondary hover:text-text-primary p-1" @click.stop="openMenuId = (openMenuId === document.id ? null : document.id)">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                </svg>
                                            </button>
                                            <div x-show="openMenuId === document.id" class="absolute right-0 mt-2 w-36 bg-popover border border-border rounded shadow z-10" style="display:none;" x-transition>
                                                <button class="w-full text-left px-3 py-2 text-sm hover:bg-muted" @click.stop="editDocument(document)">Modifier</button>
                                                <button class="w-full text-left px-3 py-2 text-sm hover:bg-muted text-red-600" @click.stop="confirmDelete(document)">Supprimer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h3 class="font-body font-medium text-sm text-text-primary mb-2 line-clamp-2" x-text="document.name"></h3>
                                <div class="space-y-2 mb-3">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-caption text-text-secondary">Comité</span>
                                        <span class="px-2 py-1 bg-muted rounded font-caption text-text-secondary" x-text="document.committee"></span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-caption text-text-secondary">Taille</span>
                                        <span class="font-data text-text-secondary" x-text="formatFileSize(document.size)"></span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-caption text-text-secondary">Version</span>
                                        <span class="font-data text-text-secondary" x-text="'v' + document.version"></span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="px-2 py-1 rounded text-xs font-caption" :class="getStatusColor(document.status)" x-text="getStatusLabel(document.status)"></span>
                                    <span class="text-xs font-data text-text-secondary" x-text="formatDate(document.uploadDate)"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="view === 'list'">
                    <div class="divide-y divide-border bg-card border border-border rounded-lg">
                        <div class="grid grid-cols-12 px-4 py-2 text-xs text-text-secondary">
                            <div class="col-span-6">Nom</div>
                            <div class="col-span-2">Type</div>
                            <div class="col-span-2">Taille</div>
                            <div class="col-span-2 text-right">Ajouté</div>
                        </div>
                        <template x-for="document in filteredDocuments" :key="document.id">
                            <div class="grid grid-cols-12 px-4 py-3 hover:bg-muted/50 cursor-pointer" @click="selectDocument(document)">
                                <div class="col-span-6 flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 bg-muted rounded flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getFileIcon(document.type)"></path>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-text-primary truncate" x-text="document.name"></div>
                                        <div class="text-xs text-text-secondary truncate" x-text="'Comité: ' + (document.committee_name || document.committee)"></div>
                                    </div>
                                </div>
                                <div class="col-span-2 text-xs text-text-secondary uppercase" x-text="document.type"></div>
                                <div class="col-span-2 text-xs text-text-secondary" x-text="formatFileSize(document.size)"></div>
                                <div class="col-span-2 text-xs text-text-secondary text-right" x-text="formatDate(document.uploadDate)"></div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- No Documents Message -->
                <div x-show="filteredDocuments.length === 0" class="text-center py-12">
                    <svg class="w-16 h-16 text-text-secondary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-text-primary mb-2">Aucun document trouvé</h3>
                    <p class="text-text-secondary">Essayez de modifier vos filtres ou de sélectionner un autre dossier.</p>
                </div>
            </div>
        </div>

        <!-- Right Panel - Document Preview -->
        <div class="w-96 flex-shrink-0">
            <template x-if="previewDocument && showPreview">
            <div class="h-full flex flex-col bg-card border-l border-border">
                <!-- Header -->
                <div class="flex items-center justify-between p-4 border-b border-border">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-muted rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getFileIcon(previewDocument?.type)"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-heading font-semibold text-lg text-text-primary line-clamp-1" x-text="previewDocument?.name"></h2>
                            <p class="font-caption text-xs text-text-secondary" x-text="formatFileSize(previewDocument?.size) + ' • v' + previewDocument?.version + ' • ' + previewDocument?.committee"></p>
                        </div>
                    </div>
                    <button @click="previewDocument = null" class="text-text-secondary hover:text-text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Action Bar enrichie -->
                <div class="p-4 border-b border-border bg-muted/50 space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-caption" :class="getStatusColor(previewDocument?.status)" x-text="getStatusLabel(previewDocument?.status)"></span>
                            <span class="text-xs font-data text-text-secondary" x-text="'Ajouté le ' + formatDate(previewDocument?.uploadDate)"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="downloadDocument(previewDocument)" :disabled="!docPermissions.download" :class="['px-2 py-1 text-xs rounded transition', docPermissions.download ? 'bg-secondary text-secondary-foreground hover:bg-secondary/90' : 'bg-muted text-text-secondary cursor-not-allowed']">Télécharger</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="space-y-1">
                            <div class="text-text-secondary">Nom du fichier</div>
                            <div class="font-medium text-text-primary break-all" x-text="previewDocument?.name"></div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-text-secondary">Type</div>
                            <div class="font-medium text-text-primary" x-text="(previewDocument?.type || 'fichier').toUpperCase()"></div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-text-secondary">Taille</div>
                            <div class="font-medium text-text-primary" x-text="formatFileSize(previewDocument?.size)"></div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-text-secondary">Comité</div>
                            <div class="font-medium text-text-primary" x-text="previewDocument?.committee_name || previewDocument?.committee"></div>
                        </div>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="flex border-b border-border">
                    
                    <button 
                        @click="activeTab = 'metadonnees'"
                        :class="activeTab === 'metadonnees' ? 'text-primary border-b-2 border-primary bg-primary/5' : 'text-text-secondary hover:text-text-primary'"
                        class="flex items-center space-x-2 px-4 py-3 text-sm font-body font-medium transition-smooth"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Métadonnées</span>
                    </button>
                    <button 
                        @click="activeTab = 'historique'"
                        :class="activeTab === 'historique' ? 'text-primary border-b-2 border-primary bg-primary/5' : 'text-text-secondary hover:text-text-primary'"
                        class="flex items-center space-x-2 px-4 py-3 text-sm font-body font-medium transition-smooth"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Historique</span>
                    </button>
                    <button 
                        @click="activeTab = 'permissions'"
                        :class="activeTab === 'permissions' ? 'text-primary border-b-2 border-primary bg-primary/5' : 'text-text-secondary hover:text-text-primary'"
                        class="flex items-center space-x-2 px-4 py-3 text-sm font-body font-medium transition-smooth"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <span>Permissions</span>
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="flex-1 overflow-y-auto p-4">
                    <!-- Aperçu Tab supprimé -->

                    <!-- Métadonnées Tab -->
                    <div x-show="activeTab === 'metadonnees'" class="space-y-6">
                        <div x-show="!previewDocument || !showPreview" class="text-center py-8">
                            <svg class="w-16 h-16 text-text-secondary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="font-heading font-semibold text-lg text-text-primary mb-2">Sélectionnez un document pour voir ses métadonnées</h3>
                        </div>
                        
                        <template x-if="previewDocument && showPreview">
                        <div class="space-y-6">
                            <!-- Informations générales -->
                            <div class="space-y-4">
                                <h3 class="font-heading font-semibold text-sm text-text-primary">Informations générales</h3>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Nom du fichier</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.name"></p>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Type</label>
                                        <p class="font-body text-sm text-text-primary" x-text="(previewDocument.type || 'fichier').toUpperCase()"></p>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Taille</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.size ? (previewDocument.size / 1024).toFixed(1) + ' KB' : 'Non disponible'"></p>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Version</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.version || 'v1.0'"></p>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Comité</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.committee_name || previewDocument.committee"></p>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Statut</label>
                                        <span class="inline-block px-2 py-1 rounded text-xs" :class="getStatusColor(previewDocument.status)">
                                            <span x-text="getStatusLabel(previewDocument.status)"></span>
                                        </span>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Créé le</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.uploadDate ? formatDate(previewDocument.uploadDate) : 'Non disponible'"></p>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Modifié le</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.lastModified ? formatDate(previewDocument.lastModified) : 'Non disponible'"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Métadonnées personnalisées -->
                            <div class="space-y-4">
                                <h3 class="font-heading font-semibold text-sm text-text-primary">Métadonnées personnalisées</h3>
                                
                                <div class="space-y-4">
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Mots-clés</label>
                                        <div class="flex flex-wrap gap-2">
                                            <template x-for="tag in (previewDocument.tags || [])" :key="tag">
                                                <span class="px-2 py-1 bg-muted rounded text-xs text-text-secondary" x-text="tag"></span>
                                            </template>
                                            <span x-show="!previewDocument.tags || previewDocument.tags.length === 0" class="text-xs text-text-secondary">Aucun mot-clé</span>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Auteur</label>
                                        <p class="font-body text-sm text-text-primary" x-text="previewDocument.author || 'Non spécifié'"></p>
                                    </div>
                                    
                                    <div class="space-y-2">
                                        <label class="font-caption text-xs text-text-secondary">Confidentialité</label>
                                        <p class="font-body text-sm text-text-primary">Interne</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </template>
                    </div>

                    <!-- Historique Tab -->
                    <div x-show="activeTab === 'historique'" class="space-y-4">
                        <div x-show="!previewDocument || !showPreview" class="text-center py-8">
                            <svg class="w-16 h-16 text-text-secondary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="font-heading font-semibold text-lg text-text-primary mb-2">Sélectionnez un document pour voir son historique</h3>
                        </div>
                        
                        <template x-if="previewDocument && showPreview">
                        <div class="space-y-4">
                            <h3 class="font-heading font-semibold text-sm text-text-primary">Historique des versions</h3>
                            
                            <div class="space-y-3">
                                <!-- Version actuelle -->
                                <div class="flex items-start space-x-3 p-3 bg-muted/50 rounded-lg">
                                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                                        <span class="text-white text-xs font-medium" x-text="previewDocument.version || 'v1.0'"></span>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="font-body font-medium text-sm text-text-primary" x-text="formatDate(previewDocument.lastModified)"></p>
                                            <button @click="downloadDocument(previewDocument)" class="text-text-secondary hover:text-text-primary transition-colors" title="Télécharger cette version">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <p class="font-caption text-xs text-text-secondary" x-text="'Par ' + (previewDocument.author || 'Utilisateur') + ' • ' + formatFileSize(previewDocument.size)"></p>
                                        <p class="font-body text-sm text-text-primary mt-1" x-text="previewDocument.description || 'Version actuelle du document'"></p>
                                    </div>
                                </div>
                                
                                <!-- Versions précédentes supprimées (mock) -->
                            </div>
                        </div>
                        </template>
                    </div>

                    <!-- Permissions Tab -->
                    <div x-show="activeTab === 'permissions'" class="space-y-4">
                        <h3 class="font-heading font-semibold text-sm text-text-primary">Permissions d'accès</h3>

                        <div class="space-y-4 text-sm">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <div class="text-text-secondary text-xs">Propriétaire</div>
                                    <div class="font-medium text-text-primary" x-text="previewDocument?.owner?.name || 'Non défini'"></div>
                                </div>
                                <div>
                                    <div class="text-text-secondary text-xs">Confidentialité</div>
                                    <div class="font-medium text-text-primary">Interne</div>
                                </div>
                            </div>

                            <div class="border border-border rounded-lg">
                                <div class="px-3 py-2 border-b border-border flex items-center justify-between">
                                    <span class="text-xs text-text-secondary">Rôles</span>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-1 bg-muted rounded text-xs">Lecture</span>
                                        <span class="px-2 py-1 bg-muted rounded text-xs">Écriture</span>
                                    </div>
                                </div>
                                <div class="p-3 text-xs text-text-secondary">
                                    <span class="text-text-secondary">Votre rôle:</span>
                                    <span class="font-medium text-text-primary" x-text="docPermissions?.role || 'Utilisateur'"></span>
                                </div>
                            </div>

                            
                        </div>
                    </div>
                </div>
            </div>
            </template>

            <!-- No Preview -->
            <div x-show="!previewDocument || !showPreview" class="h-full flex items-center justify-center bg-muted/50">
                <div class="text-center">
                    <svg class="w-16 h-16 text-text-secondary mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="font-body text-text-secondary">
                        Sélectionnez un document pour le prévisualiser
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Operations Toolbar -->
    <div x-show="selectedDocuments.length > 0" class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-300">
        <div class="bg-card border border-border rounded-lg elevation-2 p-4 min-w-96">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                        <span class="text-primary-foreground font-body font-medium text-sm" x-text="selectedDocuments.length"></span>
                    </div>
                    <div>
                        <p class="font-body font-medium text-sm text-text-primary" x-text="selectedDocuments.length + ' document' + (selectedDocuments.length > 1 ? 's' : '') + ' sélectionné' + (selectedDocuments.length > 1 ? 's' : '')"></p>
                        <p class="font-caption text-xs text-text-secondary" x-text="'sur ' + filteredDocuments.length + ' au total'"></p>
                    </div>
                </div>
                
                <button @click="selectedDocuments = []" class="text-text-secondary hover:text-text-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Quick Actions -->
            <div class="flex items-center space-x-2 mb-4">
                <button @click="bulkDownload()" class="flex-1 bg-secondary text-secondary-foreground px-3 py-2 rounded-lg hover:bg-secondary/90 transition-smooth flex items-center justify-center space-x-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Télécharger</span>
                </button>
                <button @click="bulkMove()" class="flex-1 bg-secondary text-secondary-foreground px-3 py-2 rounded-lg hover:bg-secondary/90 transition-smooth flex items-center justify-center space-x-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                    </svg>
                    <span>Déplacer</span>
                </button>
                <button @click="bulkDelete()" class="bg-secondary text-secondary-foreground p-2 rounded-lg hover:bg-secondary/90 transition-smooth">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nouveau Dossier -->
<div id="newFolderModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white border border-gray-200 rounded-lg p-6 w-full max-w-md shadow-xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900">Nouveau dossier</h3>
            <button onclick="closeNewFolderModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form onsubmit="createNewFolder(event)" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom du dossier *</label>
                <input type="text" id="folderName" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Entrez le nom du dossier">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionner un comité *</label>
                <select id="folderCommittee" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sélectionner un comité</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="folderDescription" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Description optionnelle du dossier"></textarea>
            </div>
            
            <div class="flex items-center justify-end space-x-3 pt-6">
                <button type="button" onclick="closeNewFolderModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Créer le dossier
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Importer Documents -->
<div id="importModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white border border-gray-200 rounded-lg p-6 w-full max-w-md shadow-xl">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900">Importer des documents</h3>
            <button onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form onsubmit="importDocuments(event)" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sélectionner des fichiers *</label>
                <input type="file" id="importFiles" multiple required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="text-xs text-gray-500 mt-1">Formats acceptés: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dossier de destination *</label>
                <select id="importCommittee" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sélectionner un comité</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sous-dossier</label>
                <select id="importFolder"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Sélectionner un dossier</option>
                </select>
            </div>
            
            <div id="importSelectedFiles" style="display: none;" class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                <h4 class="font-medium text-sm text-gray-900 mb-2">Fichiers sélectionnés:</h4>
                <ul id="importFilesList" class="space-y-1">
                </ul>
            </div>
            
            <div class="flex items-center justify-end space-x-3 pt-6">
                <button type="button" onclick="closeImportModal()"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Annuler
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Importer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Fonctions utilitaires pour Alpine.js
function formatFileSize(bytes) {
    if (!bytes || bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

function formatDate(dateString) {
    if (!dateString) return 'Non disponible';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function apiUrl(path) {
    try {
        return new URL(path, window.location.origin);
    } catch (e) {
        return path;
    }
}

function documentManager() {
    return {
        loading: true,
        committees: [],
        documents: {!! json_encode($documents, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!},
        searchFolder: '',
        selectedDocuments: [],
            openMenuId: null,
        selectedCommittee: null,
        selectedFolder: null,
        expandedCommittees: [],
        search: '',
        statusFilter: 'all',
        view: 'grid',
        sortBy: 'name',
        sortOrder: 'asc',
        previewDocument: null,
            showPreview: false,
        activeTab: 'metadonnees',
            docPermissions: { view: true, download: true, edit: false, share: false, role: null },
        
        init() {
            // Ne pas ouvrir de document par défaut pour éviter tout téléchargement automatique
            this.previewDocument = null;
            this.loadCommittees();
        },
        
        formatFileSize(bytes) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        },
        
        formatDate(dateString) {
            if (!dateString) return 'Non disponible';
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },
        
        async loadCommittees() {
            try {
                const response = await fetch('/documents/committees-json');
                const data = await response.json();
                this.committees = data;
                this.loading = false;
            } catch (error) {
                console.error('Erreur lors du chargement des comités:', error);
                this.loading = false;
            }
        },
        
        get filteredCommittees() {
            return this.committees;
        },
        
        get filteredDocuments() {
            let filtered = this.documents;
            if (this.search) {
                filtered = filtered.filter(doc =>
                    doc.name.toLowerCase().includes(this.search.toLowerCase())
                );
            }
            if (this.selectedCommittee) {
                filtered = filtered.filter(doc => doc.committee == this.selectedCommittee);
            }
            if (this.selectedFolder) {
                filtered = filtered.filter(doc => doc.folder == this.selectedFolder);
            }
            if (this.statusFilter !== 'all') {
                filtered = filtered.filter(doc => doc.status === this.statusFilter);
            }
            filtered = filtered.slice().sort((a, b) => {
                let aValue = a[this.sortBy];
                let bValue = b[this.sortBy];
                if (this.sortBy === 'size') {
                    aValue = parseInt(aValue);
                    bValue = parseInt(bValue);
                }
                if (this.sortBy === 'uploadDate' || this.sortBy === 'lastModified') {
                    aValue = new Date(aValue);
                    bValue = new Date(bValue);
                }
                if (aValue < bValue) return this.sortOrder === 'asc' ? -1 : 1;
                if (aValue > bValue) return this.sortOrder === 'asc' ? 1 : -1;
                return 0;
            });
            return filtered;
        },
        
        selectDocument(document) {
            this.previewDocument = document;
            this.showPreview = true; // afficher le panneau sans téléchargement
            this.activeTab = 'metadonnees';
            this.loadDocumentPermissions();
        },
        
        deleteFolder(folderId, folderName) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer le dossier "${folderName}" ?`)) {
                fetch(`/folders/${folderId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Dossier supprimé avec succès !');
                        location.reload();
                    } else {
                        alert('Erreur lors de la suppression: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la suppression du dossier');
                });
            }
        },
        
        getIconPath(icon) {
            const paths = {
                'audit': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                'governance': 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                'strategy': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                'board': 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'
            };
            return paths[icon] || 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z';
        },
        
        getFileIcon(type) {
            const icons = {
                'pdf': 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z',
                'doc': 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z',
                'docx': 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z',
                'xls': 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v10a2 2 0 002 2z',
                'xlsx': 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 00-2 2v10a2 2 0 002 2z',
                'ppt': 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z',
                'pptx': 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z'
            };
            return icons[type] || 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z';
        },
        
        getStatusColor(status) {
            const colors = {
                'draft': 'bg-yellow-100 text-yellow-800',
                'review': 'bg-blue-100 text-blue-800',
                'approved': 'bg-green-100 text-green-800',
                'rejected': 'bg-orange-100 text-orange-800',
                'archived': 'bg-gray-100 text-gray-800'
            };
            if (status === 'pending_approval' || status === 'pending-approval') return colors['review'];
            return colors[status] || 'bg-gray-100 text-gray-800';
        },
        
        getStatusLabel(status) {
            const labels = {
                'draft': 'Brouillon',
                'review': 'En révision',
                'approved': 'Approuvé',
                'rejected': 'Rejeté',
                'archived': 'Archivé'
            };
            if (status === 'pending_approval' || status === 'pending-approval') return labels['review'];
            return labels[status] || status;
        },
        
        downloadDocument(document) {
            // Téléchargement uniquement sur clic explicite
            if (!document || !document.id) return;
            if (!this.docPermissions.download) { this.showNotification('Vous n\'avez pas la permission de télécharger', 'error'); return; }
            window.open(`/documents/${document.id}/download`, '_blank');
        },

        async loadDocumentPermissions() {
            try {
                if (!this.previewDocument?.id) return;
                const res = await fetch(`/api/documents/${this.previewDocument.id}/permissions`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('permissions fetch failed');
                const data = await res.json();
                const caps = data.capabilities || {};
                this.docPermissions = {
                    view: !!caps.view,
                    download: !!caps.download,
                    edit: !!caps.edit,
                    share: !!caps.share,
                    role: data.role || null,
                };
            } catch (e) {
                // fallback prudent
                this.docPermissions = { view: true, download: true, edit: false, share: false };
            }
        },
        
        
        
        editDocument(document) {
            window.open(`/documents/${document.id}/edit`, '_blank');
        },
        
        bulkDownload() {
            if (this.selectedDocuments.length > 0) {
                alert(`Téléchargement de ${this.selectedDocuments.length} document(s)`);
            }
        },
        
        bulkMove() {
            if (this.selectedDocuments.length > 0) {
                alert(`Déplacement de ${this.selectedDocuments.length} document(s)`);
            }
        },
        
        bulkDelete() {
            if (this.selectedDocuments.length > 0) {
                if (confirm(`Êtes-vous sûr de vouloir supprimer ${this.selectedDocuments.length} document(s) ?`)) {
                    alert('Documents supprimés');
                    this.selectedDocuments = [];
                }
            }
        },

        async confirmDelete(doc) {
            try {
                if (!doc?.id) return;
                if (!confirm(`Supprimer le document "${doc.name}" ?`)) return;
                const res = await fetch(`/documents/${doc.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': window.document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (!res.ok) {
                    const txt = await res.text().catch(()=> '');
                    this.showNotification(`Suppression échouée (${res.status}): ${txt.substring(0,140)}`, 'error');
                    return;
                }
                const data = await res.json().catch(()=>({success:false}));
                if (!data.success) {
                    this.showNotification(data.message || 'Suppression impossible', 'error');
                    return;
                }
                this.documents = this.documents.filter(d => d.id !== doc.id);
                if (this.previewDocument?.id === doc.id) {
                    this.previewDocument = null;
                    this.showPreview = false;
                }
                this.showNotification('Document supprimé', 'success');
            } catch (e) {
                this.showNotification(`Erreur lors de la suppression: ${e?.message || ''}`, 'error');
            }
        },
        
        // Fonctions d'approbation des documents
        approveDocument(docId) {
            const comment = prompt('Commentaire d\'approbation (optionnel):');
            
            fetch(apiUrl(`/documents/${docId}/approve`), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ comment: comment })
            })
            .then(async (response) => {
                if (!response.ok) {
                    const text = await response.text().catch(() => '');
                    throw new Error(text || `HTTP ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    this.updateDocumentStatus(docId, 'approved');
                    this.showNotification('Document approuvé avec succès', 'success');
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
            
            fetch(apiUrl(`/documents/${docId}/reject`), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason: reason })
            })
            .then(async (response) => {
                if (!response.ok) {
                    const text = await response.text().catch(() => '');
                    throw new Error(text || `HTTP ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    this.updateDocumentStatus(docId, 'rejected');
                    this.showNotification('Document rejeté avec succès', 'success');
                } else {
                    this.showNotification('Erreur lors du rejet', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors du rejet', 'error');
            });
        },
        
        bulkApprove() {
            if (this.selectedDocuments.length === 0) return;
            
            const comment = prompt(`Commentaire d'approbation pour ${this.selectedDocuments.length} document(s) (optionnel):`);
            
            Promise.all(this.selectedDocuments.map(docId => 
                fetch(apiUrl(`/documents/${docId}/approve`), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ comment: comment })
                }).then(async (response) => {
                    if (!response.ok) {
                        const text = await response.text().catch(() => '');
                        return { success: false, error: text || `HTTP ${response.status}` };
                    }
                    return response.json().catch(() => ({ success: false, error: 'Invalid JSON' }));
                })
            ))
            .then(results => {
                const successCount = results.filter(r => r && r.success).length;
                const failCount = results.length - successCount;
                this.selectedDocuments.forEach(docId => {
                    this.updateDocumentStatus(docId, 'approved');
                });
                this.selectedDocuments = [];
                this.showNotification(`${successCount} approuvé(s), ${failCount} échec(s)`, successCount > 0 && failCount === 0 ? 'success' : (successCount > 0 ? 'info' : 'error'));
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors de l\'approbation en lot', 'error');
            });
        },
        
        bulkReject() {
            if (this.selectedDocuments.length === 0) return;
            
            const reason = prompt(`Raison du rejet pour ${this.selectedDocuments.length} document(s) (obligatoire):`);
            if (!reason || reason.trim() === '') {
                this.showNotification('La raison du rejet est obligatoire', 'error');
                return;
            }
            
            Promise.all(this.selectedDocuments.map(docId => 
                fetch(apiUrl(`/documents/${docId}/reject`), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ reason: reason })
                }).then(async (response) => {
                    if (!response.ok) {
                        const text = await response.text().catch(() => '');
                        return { success: false, error: text || `HTTP ${response.status}` };
                    }
                    return response.json().catch(() => ({ success: false, error: 'Invalid JSON' }));
                })
            ))
            .then(results => {
                const successCount = results.filter(r => r && r.success).length;
                const failCount = results.length - successCount;
                this.selectedDocuments.forEach(docId => {
                    this.updateDocumentStatus(docId, 'rejected');
                });
                this.selectedDocuments = [];
                this.showNotification(`${successCount} rejeté(s), ${failCount} échec(s)`, successCount > 0 && failCount === 0 ? 'success' : (successCount > 0 ? 'info' : 'error'));
            })
            .catch(error => {
                console.error('Erreur:', error);
                this.showNotification('Erreur lors du rejet en lot', 'error');
            });
        },
        
        updateDocumentStatus(docId, newStatus) {
            const docIndex = this.documents.findIndex(doc => doc.id === docId);
            if (docIndex !== -1) {
                this.documents[docIndex].status = newStatus;
            }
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
        },
        
        formatFileSize(bytes) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        },
        
        formatDate(dateString) {
            if (!dateString) return 'Non disponible';
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
    };
}

// Fonctions pour la modale
function openModal() {
    document.getElementById('newFolderModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('newFolderModal').style.display = 'none';
    // Réinitialiser les champs
    document.getElementById('folderName').value = '';
    document.getElementById('folderFiles').value = '';
    document.getElementById('folderCommittee').value = '';
    document.getElementById('folderParent').value = '';
    document.getElementById('selectedFiles').style.display = 'none';
}

function createNewFolder(event) {
    event.preventDefault();
    
    const name = document.getElementById('folderName').value;
    const committee = document.getElementById('folderCommittee').value;
    const files = document.getElementById('folderFiles').files;
    
    if (!name || !committee) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Simuler la création
    console.log('Création du dossier:', { name, committee, files: files.length });
    
    if (files.length > 0) {
        alert(`Dossier créé et ${files.length} fichier(s) importé(s) avec succès`);
    } else {
        alert('Dossier créé avec succès');
    }
    
    closeModal();
}

// Gestionnaire pour les fichiers sélectionnés
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('importFiles');
    const selectedFilesDiv = document.getElementById('importSelectedFiles');
    const filesList = document.getElementById('importFilesList');
    const committeeSelect = document.getElementById('folderCommittee');
    const folderSelect = document.getElementById('folderParent');
    const importCommitteeSelect = document.getElementById('importCommittee');
    const importFolderSelect = document.getElementById('importFolder');
    
    // Charger les comités dans les deux modales
    fetch('/documents/committees-json')
        .then(response => response.json())
        .then(committees => {
            // Pour la modale "Nouveau dossier"
            committees.forEach(committee => {
                const option = document.createElement('option');
                option.value = committee.id;
                option.textContent = committee.name;
                committeeSelect.appendChild(option);
            });
            
            // Pour la modale "Importer"
            committees.forEach(committee => {
                const option = document.createElement('option');
                option.value = committee.id;
                option.textContent = committee.name;
                importCommitteeSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Erreur lors du chargement des comités:', error);
        });
    
    // Mettre à jour les dossiers pour la modale "Nouveau dossier"
    committeeSelect.addEventListener('change', function() {
        folderSelect.innerHTML = '<option value="">Sélectionner un dossier</option>';
        
        if (this.value) {
            fetch('/documents/committees-json')
                .then(response => response.json())
                .then(committees => {
                    const selectedCommittee = committees.find(c => c.id == this.value);
                    if (selectedCommittee && selectedCommittee.folders) {
                        selectedCommittee.folders.forEach(folder => {
                            const option = document.createElement('option');
                            option.value = folder.id;
                            option.textContent = folder.name;
                            folderSelect.appendChild(option);
                        });
                    }
                });
        }
    });
    
    // Mettre à jour les dossiers pour la modale "Importer"
    importCommitteeSelect.addEventListener('change', function() {
        importFolderSelect.innerHTML = '<option value="">Sélectionner un dossier</option>';
        
        if (this.value) {
            fetch('/documents/committees-json')
                .then(response => response.json())
                .then(committees => {
                    const selectedCommittee = committees.find(c => c.id == this.value);
                    if (selectedCommittee && selectedCommittee.folders) {
                        selectedCommittee.folders.forEach(folder => {
                            const option = document.createElement('option');
                            option.value = folder.id;
                            option.textContent = folder.name;
                            importFolderSelect.appendChild(option);
                        });
                    }
                });
        }
    });
    
    // Gestion des fichiers sélectionnés pour la modale d'import
    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            filesList.innerHTML = '';
            Array.from(this.files).forEach(file => {
                const li = document.createElement('li');
                li.className = 'text-xs text-gray-600';
                li.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                filesList.appendChild(li);
            });
            selectedFilesDiv.style.display = 'block';
        } else {
            selectedFilesDiv.style.display = 'none';
        }
    });
    
    // Fermer les modales en cliquant à l'extérieur
    document.getElementById('newFolderModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeNewFolderModal();
        }
    });
    
    document.getElementById('importModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeImportModal();
        }
    });
});

// Fonctions pour les modales
function openNewFolderModal() {
    document.getElementById('newFolderModal').style.display = 'flex';
}

function closeNewFolderModal() {
    document.getElementById('newFolderModal').style.display = 'none';
    // Réinitialiser les champs
    document.getElementById('folderName').value = '';
    document.getElementById('folderDescription').value = '';
    document.getElementById('folderCommittee').value = '';
}

function openImportModal() {
    document.getElementById('importModal').style.display = 'flex';
}

function closeImportModal() {
    document.getElementById('importModal').style.display = 'none';
    // Réinitialiser les champs
    document.getElementById('importFiles').value = '';
    document.getElementById('importCommittee').value = '';
    document.getElementById('importFolder').value = '';
    document.getElementById('importSelectedFiles').style.display = 'none';
}

function createNewFolder(event) {
    event.preventDefault();
    
    const name = document.getElementById('folderName').value;
    const committee = document.getElementById('folderCommittee').value;
    const description = document.getElementById('folderDescription').value;
    
    if (!name || !committee) {
        alert('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    // Créer le dossier via l'API
    console.log('Envoi des données:', { name, committee, description });
    
    fetch('/folders', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            name: name,
            committee_id: committee,
            description: description
        })
    })
    .then(response => {
        console.log('Réponse reçue:', response);
        console.log('Status:', response.status);
        console.log('Headers:', response.headers);
        
        if (!response.ok) {
            return response.text().then(text => {
                console.log('Response text:', text);
                throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Données reçues:', data);
        if (data.success) {
            alert('Dossier créé avec succès !');
            closeNewFolderModal();
            // Recharger la page pour afficher le nouveau dossier
            location.reload();
        } else {
            alert('Erreur lors de la création du dossier: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la création du dossier: ' + error.message);
    });
}

function importDocuments(event) {
    event.preventDefault();
    
    const files = document.getElementById('importFiles').files;
    const committee = document.getElementById('importCommittee').value;
    const folder = document.getElementById('importFolder').value;
    
    if (files.length === 0 || !committee) {
        alert('Veuillez sélectionner des fichiers et un comité');
        return;
    }
    
    // Créer FormData pour l'upload de fichiers
    const formData = new FormData();
    
    // Ajouter les fichiers
    for (let i = 0; i < files.length; i++) {
        formData.append('files[]', files[i]);
    }
    
    // Ajouter les autres données
    formData.append('committee_id', committee);
    if (folder) {
        formData.append('folder_id', folder);
    }
    
    console.log('Import des documents:', { files: files.length, committee, folder });
    
    // Faire l'appel AJAX pour l'upload
    fetch('/documents/upload', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => {
        console.log('Réponse reçue:', response);
        if (!response.ok) {
            return response.text().then(text => {
                console.log('Response text:', text);
                throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Données reçues:', data);
        if (data.success) {
            alert(`${data.documents.length} document(s) importé(s) avec succès !`);
            closeImportModal();
            // Recharger la page pour mettre à jour les compteurs
            location.reload();
        } else {
            alert('Erreur lors de l\'import: ' + (data.message || 'Erreur inconnue'));
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de l\'import des documents: ' + error.message);
    });
}
</script>
@endsection 