<div class="h-full flex flex-col bg-white">
    <!-- Header -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-start justify-between mb-4">
            <div class="flex-1 min-w-0">
                <h1 class="text-xl font-semibold text-gray-900">
                    {{ $actionItem->title }}
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                    ID: {{ $actionItem->id }} • Créé le {{ $actionItem->created_at->format('d F Y') }}
                </p>
            </div>
            
            <div class="flex items-center space-x-2 ml-4">
                <button 
                    data-action="edit"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </button>
                <button 
                    data-action="delete"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-9 px-3 border border-red-300 bg-white text-red-700 hover:bg-red-50 hover:text-red-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer
                </button>
            </div>
        </div>

        <!-- Status and Priority -->
        <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">Statut:</span>
                <span class="px-3 py-1 rounded-full text-sm font-medium 
                    @if($actionItem->status === 'nouveau') bg-blue-100 text-blue-800
                    @elseif($actionItem->status === 'en_cours') bg-yellow-100 text-yellow-800
                    @elseif($actionItem->status === 'en_attente') bg-orange-100 text-orange-800
                    @elseif($actionItem->status === 'terminé') bg-green-100 text-green-800
                    @elseif($actionItem->status === 'annulé') bg-gray-100 text-gray-800
                    @else bg-gray-100 text-gray-800 @endif">
                    @switch($actionItem->status)
                        @case('nouveau') Nouveau @break
                        @case('en_cours') En cours @break
                        @case('en_attente') En attente @break
                        @case('terminé') Terminé @break
                        @case('annulé') Annulé @break
                        @default {{ $actionItem->status }}
                    @endswitch
                </span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">Priorité:</span>
                <span class="px-3 py-1 rounded-full text-sm font-medium border
                    @if($actionItem->priority === 'critique') bg-red-100 text-red-800 border-red-200
                    @elseif($actionItem->priority === 'élevée') bg-orange-100 text-orange-800 border-orange-200
                    @elseif($actionItem->priority === 'moyenne') bg-yellow-100 text-yellow-800 border-yellow-200
                    @elseif($actionItem->priority === 'faible') bg-green-100 text-green-800 border-green-200
                    @else bg-gray-100 text-gray-800 border-gray-200 @endif">
                    {{ $actionItem->priority }}
                </span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-600">Échéance:</span>
                <span class="text-sm font-medium 
                    @if($actionItem->is_overdue) text-red-600
                    @elseif($actionItem->days_until_due <= 3) text-orange-600
                    @else text-gray-900 @endif">
                    @if($actionItem->due_date)
                        {{ $actionItem->due_date->format('d F Y') }}
                        @if($actionItem->is_overdue)
                            ({{ abs($actionItem->days_until_due) }}j de retard)
                        @elseif($actionItem->days_until_due == 0)
                            (Aujourd'hui)
                        @else
                            ({{ $actionItem->days_until_due }}j restants)
                        @endif
                    @else
                        Pas d'échéance
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="flex-1 overflow-y-auto">
        <div class="p-6 space-y-6">
            <!-- Description -->
            <div>
                <h3 class="font-medium text-lg text-gray-900 mb-3">
                    Description
                </h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ $actionItem->description ?: 'Aucune description fournie.' }}
                </p>
            </div>

            <!-- Assignment and Progress -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-medium text-lg text-gray-900 mb-3">
                        Attribution
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                            <div class="w-10 h-10 bg-blue-800 rounded-full flex items-center justify-center">
                                <span class="text-white font-medium text-sm">
                                    {{ $actionItem->assignee ? $actionItem->assignee->name[0] : 'N' }}
                                </span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $actionItem->assignee ? $actionItem->assignee->name : 'Non assigné' }}</p>
                                <p class="text-sm text-gray-600">{{ $actionItem->assignee ? ($actionItem->assignee->role ?? 'Membre') : 'Aucun rôle' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span>Comité: {{ $actionItem->committee ? $actionItem->committee->name : 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="font-medium text-lg text-gray-900 mb-3">
                        Progression
                    </h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Avancement</span>
                            <span class="text-sm font-medium text-gray-900">{{ $actionItem->progress }}%</span>
                        </div>
                        <div class="w-full h-3 bg-gray-200 rounded-full overflow-hidden">
                            <div 
                                class="h-full bg-blue-800 transition-all duration-300"
                                style="width: {{ $actionItem->progress }}%"
                            ></div>
                        </div>
                        <div class="flex items-center space-x-4 text-sm">
                            <button 
                                data-action="progress-minus"
                                class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-8 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                                -10%
                            </button>
                            <button 
                                data-action="progress-plus"
                                class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-8 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                +10%
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attachments Section -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-heading font-medium text-lg text-gray-900">
                        Documents joints
                    </h3>
                    <button 
                        data-action="add-attachment"
                        class="inline-flex items-center justify-center rounded-md text-sm font-medium h-8 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-1">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Ajouter
                    </button>
                </div>
                
                @if($actionItem->attachments && $actionItem->attachments->count() > 0)
                <div class="space-y-2">
                    @foreach($actionItem->attachments as $attachment)
                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                        </svg>
                        <div class="flex-1">
                            <p class="text-gray-900 font-medium">{{ $attachment->original_filename }}</p>
                            <p class="text-sm text-gray-600">{{ $attachment->formatted_size }} • {{ $attachment->mime_type }}</p>
                        </div>
                        <button 
                            data-action="download-attachment"
                            data-file-path="{{ $attachment->file_path }}"
                            data-filename="{{ $attachment->original_filename }}"
                            class="inline-flex items-center justify-center rounded-md text-sm font-medium h-8 w-8 text-gray-600 hover:text-gray-900 hover:bg-gray-200 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </button>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8 bg-gray-50 rounded-lg">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                    </svg>
                    <p class="text-gray-500 text-sm">Aucun document joint</p>
                    <p class="text-gray-400 text-xs mt-1">Cliquez sur "Ajouter" pour joindre des fichiers</p>
                </div>
                @endif
            </div>

            <!-- Comments Section -->
            <div>
                <h3 class="font-medium text-lg text-gray-900 mb-3">
                    Commentaires ({{ $actionItem->comments->count() }})
                </h3>
                
                <!-- Add Comment -->
                <div class="mb-4">
                    <div class="flex space-x-3">
                        <textarea
                            id="newComment"
                            placeholder="Ajouter un commentaire..."
                            class="flex-1 p-3 border border-gray-300 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-blue-500"
                            rows="3"
                        ></textarea>
                        <button 
                            data-action="send-comment"
                            class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium h-12 px-4 bg-blue-800 text-white hover:bg-blue-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                            Envoyer
                        </button>
                    </div>
                </div>

                <!-- Comments List -->
                <div class="space-y-4" id="commentsList">
                    @foreach($actionItem->comments as $comment)
                        <div class="flex space-x-3" data-comment-id="{{ $comment->id }}">
                            <div class="w-8 h-8 bg-blue-800 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-medium text-xs">
                                    {{ $comment->user ? $comment->user->name[0] : 'U' }}
                                </span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-medium text-gray-900">{{ $comment->user ? $comment->user->name : 'Utilisateur' }}</span>
                                        <span class="text-sm text-gray-600">
                                            {{ $comment->created_at->format('d M Y H:i') }}
                                        </span>
                                    </div>
                                    @if($comment->user_id == auth()->id())
                                        <div class="flex items-center space-x-1">
                                            <button 
                                                onclick="editComment({{ $comment->id }}, '{{ addslashes($comment->content) }}')"
                                                class="inline-flex items-center justify-center rounded-md text-xs font-medium h-6 px-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-1">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Modifier
                                            </button>
                                            <button 
                                                onclick="deleteComment({{ $comment->id }}, {{ $actionItem->id }})"
                                                class="inline-flex items-center justify-center rounded-md text-xs font-medium h-6 px-2 text-gray-600 hover:text-red-600 hover:bg-red-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-1">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Supprimer
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                <div class="comment-content">
                                    <p class="text-gray-600">{{ $comment->content }}</p>
                                </div>
                                <div class="comment-edit-form hidden mt-2">
                                    <textarea 
                                        class="w-full p-2 border border-gray-300 rounded-md text-sm resize-none"
                                        rows="2"
                                        placeholder="Modifier le commentaire..."
                                    >{{ $comment->content }}</textarea>
                                    <div class="flex items-center space-x-2 mt-2">
                                        <button 
                                            onclick="saveCommentEdit({{ $comment->id }}, {{ $actionItem->id }})"
                                            class="inline-flex items-center justify-center rounded-md text-xs font-medium h-7 px-3 bg-blue-600 text-white hover:bg-blue-700 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-1">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Sauvegarder
                                        </button>
                                        <button 
                                            onclick="cancelCommentEdit({{ $comment->id }})"
                                            class="inline-flex items-center justify-center rounded-md text-xs font-medium h-7 px-3 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 focus-visible:ring-offset-1">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Annuler
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div> 