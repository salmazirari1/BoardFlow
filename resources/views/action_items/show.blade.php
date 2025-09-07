@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <x-header 
        title="Détails de l'Action" 
        description="Gestion et suivi de l'action"
        :showCommitteeSelector="false"
        :showNotifications="true"
        :showUserRole="true"
        :headerData="$headerData"
    >
        <div class="flex space-x-2">
            <a href="{{ route('action-items.edit', $actionItem) }}" class="bg-indigo-600 text-white rounded-lg px-4 py-2 hover:bg-indigo-700 transition-colors">
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('action-items.index') }}" class="bg-gray-500 text-white rounded-lg px-4 py-2 hover:bg-gray-600 transition-colors">
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </x-header>

    <!-- Main Content -->
    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Action Details -->
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $actionItem->title }}</h1>
                            <div class="flex items-center space-x-4 text-sm text-gray-500">
                                <span>ID: {{ $actionItem->id }}</span>
                                <span>Créé le {{ $actionItem->created_at->format('d/m/Y à H:i') }}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $actionItem->status_color }}">
                                {{ $actionItem->status_label }}
                            </span>
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full border {{ $actionItem->priority_color }}">
                                {{ $actionItem->priority_label }}
                            </span>
                        </div>
                    </div>

                    @if($actionItem->description)
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                            <div class="prose max-w-none">
                                <p class="text-gray-700 whitespace-pre-wrap">{{ $actionItem->description }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Progress Bar -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-lg font-semibold text-gray-900">Progression</h3>
                            <span class="text-sm font-medium text-gray-700">{{ $actionItem->progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ $actionItem->progress }}%"></div>
                        </div>
                        <div class="mt-2 flex space-x-4">
                            <button onclick="updateProgress(25)" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">25%</button>
                            <button onclick="updateProgress(50)" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">50%</button>
                            <button onclick="updateProgress(75)" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">75%</button>
                            <button onclick="updateProgress(100)" class="text-xs bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">100%</button>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="border-t pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Actions rapides</h3>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="updateStatus('nouveau')" class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded-full hover:bg-blue-200">Nouveau</button>
                            <button onclick="updateStatus('en_cours')" class="px-3 py-1 text-sm bg-yellow-100 text-yellow-800 rounded-full hover:bg-yellow-200">En cours</button>
                            <button onclick="updateStatus('en_attente')" class="px-3 py-1 text-sm bg-orange-100 text-orange-800 rounded-full hover:bg-orange-200">En attente</button>
                            <button onclick="updateStatus('terminé')" class="px-3 py-1 text-sm bg-green-100 text-green-800 rounded-full hover:bg-green-200">Terminé</button>
                            <button onclick="updateStatus('annulé')" class="px-3 py-1 text-sm bg-gray-100 text-gray-800 rounded-full hover:bg-gray-200">Annulé</button>
                        </div>
                    </div>
                </div>

                <!-- Comments Section -->
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Commentaires ({{ $actionItem->comments_count }})</h3>
                    
                    <!-- Add Comment -->
                    <div class="mb-6">
                        <form id="commentForm" class="space-y-3">
                            <textarea 
                                id="commentContent"
                                rows="3" 
                                placeholder="Ajouter un commentaire..." 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            ></textarea>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Ajouter un commentaire
                            </button>
                        </form>
                    </div>

                    <!-- Comments List -->
                    <div id="commentsList" class="space-y-4">
                        @foreach($actionItem->comments as $comment)
                            <div class="border-l-4 border-blue-500 pl-4 py-2">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <span class="text-sm font-medium text-blue-600">
                                                {{ substr($comment->user->name, 0, 1) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $comment->user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $comment->formatted_date }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-700">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Action Info -->
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Comité</label>
                            <p class="text-sm text-gray-900">{{ $actionItem->committee->name ?? 'Non assigné' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Assigné à</label>
                            <div class="flex items-center space-x-2">
                                @if($actionItem->assignee)
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-medium text-green-600">
                                            {{ substr($actionItem->assignee->name, 0, 1) }}
                                        </span>
                                    </div>
                                    <span class="text-sm text-gray-900">{{ $actionItem->assignee->name }}</span>
                                @else
                                    <span class="text-sm text-gray-500">Non assigné</span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Créé par</label>
                            <p class="text-sm text-gray-900">{{ $actionItem->creator->name ?? 'Système' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>
                            @if($actionItem->due_date)
                                <p class="text-sm {{ $actionItem->due_date_color }}">
                                    {{ $actionItem->due_date->format('d/m/Y') }}
                                    @if($actionItem->is_overdue)
                                        <span class="text-red-500 ml-1">(En retard)</span>
                                    @endif
                                </p>
                            @else
                                <p class="text-sm text-gray-500">Non définie</p>
                            @endif
                        </div>

                        @if($actionItem->meeting)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Réunion associée</label>
                                <p class="text-sm text-gray-900">{{ $actionItem->meeting->title }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Attachments -->
                @if($actionItem->attachments->count() > 0)
                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pièces jointes ({{ $actionItem->attachments_count }})</h3>
                        
                        <div class="space-y-3">
                            @foreach($actionItem->attachments as $attachment)
                                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 {{ $attachment->file_color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $attachment->file_icon }}"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $attachment->original_filename }}</p>
                                        <p class="text-xs text-gray-500">{{ $attachment->formatted_size }}</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="#" class="text-blue-600 hover:text-blue-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Activity Timeline -->
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Activité récente</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-900">Action créée</p>
                                <p class="text-xs text-gray-500">{{ $actionItem->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        @if($actionItem->updated_at != $actionItem->created_at)
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-900">Dernière mise à jour</p>
                                    <p class="text-xs text-gray-500">{{ $actionItem->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/action-items.js') }}"></script>
@endpush
@endsection 

            </div>



            <!-- Sidebar -->

            <div class="space-y-6">

                <!-- Action Info -->

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations</h3>

                    

                    <div class="space-y-4">

                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Comité</label>

                            <p class="text-sm text-gray-900">{{ $actionItem->committee->name ?? 'Non assigné' }}</p>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Assigné à</label>

                            <div class="flex items-center space-x-2">

                                @if($actionItem->assignee)

                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">

                                        <span class="text-sm font-medium text-green-600">

                                            {{ substr($actionItem->assignee->name, 0, 1) }}

                                        </span>

                                    </div>

                                    <span class="text-sm text-gray-900">{{ $actionItem->assignee->name }}</span>

                                @else

                                    <span class="text-sm text-gray-500">Non assigné</span>

                                @endif

                            </div>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Créé par</label>

                            <p class="text-sm text-gray-900">{{ $actionItem->creator->name ?? 'Système' }}</p>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>

                            @if($actionItem->due_date)

                                <p class="text-sm {{ $actionItem->due_date_color }}">

                                    {{ $actionItem->due_date->format('d/m/Y') }}

                                    @if($actionItem->is_overdue)

                                        <span class="text-red-500 ml-1">(En retard)</span>

                                    @endif

                                </p>

                            @else

                                <p class="text-sm text-gray-500">Non définie</p>

                            @endif

                        </div>



                        @if($actionItem->meeting)

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">Réunion associée</label>

                                <p class="text-sm text-gray-900">{{ $actionItem->meeting->title }}</p>

                            </div>

                        @endif

                    </div>

                </div>



                <!-- Attachments -->

                @if($actionItem->attachments->count() > 0)

                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pièces jointes ({{ $actionItem->attachments_count }})</h3>

                        

                        <div class="space-y-3">

                            @foreach($actionItem->attachments as $attachment)

                                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">

                                    <div class="flex-shrink-0">

                                        <svg class="w-8 h-8 {{ $attachment->file_color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $attachment->file_icon }}"></path>

                                        </svg>

                                    </div>

                                    <div class="flex-1 min-w-0">

                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $attachment->original_filename }}</p>

                                        <p class="text-xs text-gray-500">{{ $attachment->formatted_size }}</p>

                                    </div>

                                    <div class="flex-shrink-0">

                                        <a href="#" class="text-blue-600 hover:text-blue-800">

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>

                                            </svg>

                                        </a>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif



                <!-- Activity Timeline -->

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Activité récente</h3>

                    

                    <div class="space-y-4">

                        <div class="flex items-start space-x-3">

                            <div class="flex-shrink-0">

                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">

                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>

                                    </svg>

                                </div>

                            </div>

                            <div>

                                <p class="text-sm text-gray-900">Action créée</p>

                                <p class="text-xs text-gray-500">{{ $actionItem->created_at->diffForHumans() }}</p>

                            </div>

                        </div>



                        @if($actionItem->updated_at != $actionItem->created_at)

                            <div class="flex items-start space-x-3">

                                <div class="flex-shrink-0">

                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">

                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>

                                        </svg>

                                    </div>

                                </div>

                                <div>

                                    <p class="text-sm text-gray-900">Dernière mise à jour</p>

                                    <p class="text-xs text-gray-500">{{ $actionItem->updated_at->diffForHumans() }}</p>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



@push('scripts')

<script src="{{ asset('js/action-items.js') }}"></script>

@endpush

@endsection 


            </div>



            <!-- Sidebar -->

            <div class="space-y-6">

                <!-- Action Info -->

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations</h3>

                    

                    <div class="space-y-4">

                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Comité</label>

                            <p class="text-sm text-gray-900">{{ $actionItem->committee->name ?? 'Non assigné' }}</p>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Assigné à</label>

                            <div class="flex items-center space-x-2">

                                @if($actionItem->assignee)

                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">

                                        <span class="text-sm font-medium text-green-600">

                                            {{ substr($actionItem->assignee->name, 0, 1) }}

                                        </span>

                                    </div>

                                    <span class="text-sm text-gray-900">{{ $actionItem->assignee->name }}</span>

                                @else

                                    <span class="text-sm text-gray-500">Non assigné</span>

                                @endif

                            </div>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Créé par</label>

                            <p class="text-sm text-gray-900">{{ $actionItem->creator->name ?? 'Système' }}</p>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>

                            @if($actionItem->due_date)

                                <p class="text-sm {{ $actionItem->due_date_color }}">

                                    {{ $actionItem->due_date->format('d/m/Y') }}

                                    @if($actionItem->is_overdue)

                                        <span class="text-red-500 ml-1">(En retard)</span>

                                    @endif

                                </p>

                            @else

                                <p class="text-sm text-gray-500">Non définie</p>

                            @endif

                        </div>



                        @if($actionItem->meeting)

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">Réunion associée</label>

                                <p class="text-sm text-gray-900">{{ $actionItem->meeting->title }}</p>

                            </div>

                        @endif

                    </div>

                </div>



                <!-- Attachments -->

                @if($actionItem->attachments->count() > 0)

                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pièces jointes ({{ $actionItem->attachments_count }})</h3>

                        

                        <div class="space-y-3">

                            @foreach($actionItem->attachments as $attachment)

                                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">

                                    <div class="flex-shrink-0">

                                        <svg class="w-8 h-8 {{ $attachment->file_color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $attachment->file_icon }}"></path>

                                        </svg>

                                    </div>

                                    <div class="flex-1 min-w-0">

                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $attachment->original_filename }}</p>

                                        <p class="text-xs text-gray-500">{{ $attachment->formatted_size }}</p>

                                    </div>

                                    <div class="flex-shrink-0">

                                        <a href="#" class="text-blue-600 hover:text-blue-800">

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>

                                            </svg>

                                        </a>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif



                <!-- Activity Timeline -->

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Activité récente</h3>

                    

                    <div class="space-y-4">

                        <div class="flex items-start space-x-3">

                            <div class="flex-shrink-0">

                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">

                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>

                                    </svg>

                                </div>

                            </div>

                            <div>

                                <p class="text-sm text-gray-900">Action créée</p>

                                <p class="text-xs text-gray-500">{{ $actionItem->created_at->diffForHumans() }}</p>

                            </div>

                        </div>



                        @if($actionItem->updated_at != $actionItem->created_at)

                            <div class="flex items-start space-x-3">

                                <div class="flex-shrink-0">

                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">

                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>

                                        </svg>

                                    </div>

                                </div>

                                <div>

                                    <p class="text-sm text-gray-900">Dernière mise à jour</p>

                                    <p class="text-xs text-gray-500">{{ $actionItem->updated_at->diffForHumans() }}</p>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



@push('scripts')

<script src="{{ asset('js/action-items.js') }}"></script>

@endpush

@endsection 


            </div>



            <!-- Sidebar -->

            <div class="space-y-6">

                <!-- Action Info -->

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations</h3>

                    

                    <div class="space-y-4">

                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Comité</label>

                            <p class="text-sm text-gray-900">{{ $actionItem->committee->name ?? 'Non assigné' }}</p>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Assigné à</label>

                            <div class="flex items-center space-x-2">

                                @if($actionItem->assignee)

                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">

                                        <span class="text-sm font-medium text-green-600">

                                            {{ substr($actionItem->assignee->name, 0, 1) }}

                                        </span>

                                    </div>

                                    <span class="text-sm text-gray-900">{{ $actionItem->assignee->name }}</span>

                                @else

                                    <span class="text-sm text-gray-500">Non assigné</span>

                                @endif

                            </div>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Créé par</label>

                            <p class="text-sm text-gray-900">{{ $actionItem->creator->name ?? 'Système' }}</p>

                        </div>



                        <div>

                            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'échéance</label>

                            @if($actionItem->due_date)

                                <p class="text-sm {{ $actionItem->due_date_color }}">

                                    {{ $actionItem->due_date->format('d/m/Y') }}

                                    @if($actionItem->is_overdue)

                                        <span class="text-red-500 ml-1">(En retard)</span>

                                    @endif

                                </p>

                            @else

                                <p class="text-sm text-gray-500">Non définie</p>

                            @endif

                        </div>



                        @if($actionItem->meeting)

                            <div>

                                <label class="block text-sm font-medium text-gray-700 mb-1">Réunion associée</label>

                                <p class="text-sm text-gray-900">{{ $actionItem->meeting->title }}</p>

                            </div>

                        @endif

                    </div>

                </div>



                <!-- Attachments -->

                @if($actionItem->attachments->count() > 0)

                    <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pièces jointes ({{ $actionItem->attachments_count }})</h3>

                        

                        <div class="space-y-3">

                            @foreach($actionItem->attachments as $attachment)

                                <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">

                                    <div class="flex-shrink-0">

                                        <svg class="w-8 h-8 {{ $attachment->file_color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $attachment->file_icon }}"></path>

                                        </svg>

                                    </div>

                                    <div class="flex-1 min-w-0">

                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $attachment->original_filename }}</p>

                                        <p class="text-xs text-gray-500">{{ $attachment->formatted_size }}</p>

                                    </div>

                                    <div class="flex-shrink-0">

                                        <a href="#" class="text-blue-600 hover:text-blue-800">

                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>

                                            </svg>

                                        </a>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                @endif



                <!-- Activity Timeline -->

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Activité récente</h3>

                    

                    <div class="space-y-4">

                        <div class="flex items-start space-x-3">

                            <div class="flex-shrink-0">

                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">

                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>

                                    </svg>

                                </div>

                            </div>

                            <div>

                                <p class="text-sm text-gray-900">Action créée</p>

                                <p class="text-xs text-gray-500">{{ $actionItem->created_at->diffForHumans() }}</p>

                            </div>

                        </div>



                        @if($actionItem->updated_at != $actionItem->created_at)

                            <div class="flex items-start space-x-3">

                                <div class="flex-shrink-0">

                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">

                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>

                                        </svg>

                                    </div>

                                </div>

                                <div>

                                    <p class="text-sm text-gray-900">Dernière mise à jour</p>

                                    <p class="text-xs text-gray-500">{{ $actionItem->updated_at->diffForHumans() }}</p>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



@push('scripts')

<script src="{{ asset('js/action-items.js') }}"></script>

@endpush

@endsection 
