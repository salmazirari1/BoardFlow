<?php

namespace App\Http\Controllers;

use App\Models\ActionItem;
use App\Models\Committee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\ActionItemComment;

class ActionItemController extends Controller
{
    public function index(Request $request)
    {
        $query = ActionItem::with(['committee', 'assignee', 'creator', 'meeting']);

        // Apply filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }

        if ($request->filled('priority') && $request->priority !== 'all') {
            $query->byPriority($request->priority);
        }

        if ($request->filled('committee') && $request->committee !== 'all') {
            $query->byCommittee($request->committee);
        }

        if ($request->filled('assignee') && $request->assignee !== 'all') {
            $query->byAssignee($request->assignee);
        }

        // Apply date range filters
        if ($request->filled('dateRange')) {
            switch ($request->dateRange) {
                case 'today':
                    $query->whereDate('due_date', today());
                    break;
                case 'week':
                    $query->whereBetween('due_date', [now(), now()->addWeek()]);
                    break;
                case 'month':
                    $query->whereBetween('due_date', [now(), now()->addMonth()]);
                    break;
                case 'overdue':
                    $query->where('due_date', '<', \Carbon\Carbon::now())
                          ->where('status', '!=', 'terminé');
                    break;
                case 'custom':
                    if ($request->filled('startDate')) {
                        $query->where('due_date', '>=', $request->startDate);
                    }
                    if ($request->filled('endDate')) {
                        $query->where('due_date', '<=', $request->endDate);
                    }
                    break;
            }
        }

        // Apply sorting
        $sortBy = $request->get('sort', 'due_date');
        $sortOrder = $request->get('order', 'asc');
        
        switch ($sortBy) {
            case 'due_date':
                $query->orderBy('due_date', $sortOrder);
                break;
            case 'priority':
                $query->orderByRaw("FIELD(priority, 'critique', 'élevée', 'moyenne', 'faible') " . strtoupper($sortOrder));
                break;
            case 'progress':
                $query->orderBy('progress', $sortOrder);
                break;
            case 'title':
                $query->orderBy('title', $sortOrder);
                break;
            default:
                $query->orderBy('due_date', 'asc');
        }

        $actionItems = $query->paginate(20);

        // Calculate statistics
        $stats = [
            'total' => ActionItem::count(),
            'terminé' => ActionItem::where('status', 'terminé')->count(),
            'en_cours' => ActionItem::where('status', 'en_cours')->count(),
            'en_retard' => ActionItem::where('due_date', '<', now())
                ->where('status', '!=', 'terminé')
                ->count(),
            'critique' => ActionItem::where('priority', 'critique')->count(),
        ];

        // Get real committees from database
        $committees = Committee::all();

        $users = User::all();

        // Mock saved presets (as in React version)
        $savedPresets = [
            ['name' => 'Actions en retard', 'filters' => ['dateRange' => 'overdue', 'status' => 'all']],
            ['name' => 'Priorité critique', 'filters' => ['priority' => 'critique', 'status' => 'all']]
        ];

        // Current filters
        $filters = [
            'search' => $request->get('search', ''),
            'committee' => $request->get('committee', ''),
            'status' => $request->get('status', ''),
            'priority' => $request->get('priority', ''),
            'assignee' => $request->get('assignee', ''),
            'dateRange' => $request->get('dateRange', ''),
            'startDate' => $request->get('startDate', ''),
            'endDate' => $request->get('endDate', '')
        ];

        // Prepare header data for the layout
        $headerData = [
            'notifications' => [
                [
                    'id' => 1,
                    'title' => 'Nouvelle action assignée',
                    'message' => 'Une nouvelle action vous a été assignée',
                    'isRead' => false,
                    'created_at' => now()->subHours(2)
                ],
                [
                    'id' => 2,
                    'title' => 'Action en retard',
                    'message' => 'L\'action "Révision des politiques" est en retard',
                    'isRead' => false,
                    'created_at' => now()->subDay()
                ],
                [
                    'id' => 3,
                    'title' => 'Réunion programmée',
                    'message' => 'Une réunion du comité d\'audit est programmée pour demain',
                    'isRead' => true,
                    'created_at' => now()->subDays(2)
                ]
            ],
            'user' => [
                'name' => Auth::user()->name ?? 'Utilisateur',
                'role' => Auth::user()->role ?? 'admin',
                'avatar' => null
            ]
        ];

        return view('action_items.index', compact(
            'actionItems', 
            'stats', 
            'committees', 
            'users', 
            'savedPresets', 
            'filters',
            'headerData'
        ));
    }

    public function create()
    {
        $committees = Committee::all();
        $users = User::all();
        $meetings = DB::table('meetings')->select('id', 'title', 'date')->get();

        $headerData = [
            'notifications' => [],
            'user' => [
                'name' => Auth::user()->name ?? 'Utilisateur',
                'role' => 'admin',
                'avatar' => null
            ]
        ];

        return view('action_items.create', compact('committees', 'users', 'meetings', 'headerData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'committee_id' => 'required|exists:committees,id',
            'meeting_id' => 'nullable|exists:meetings,id',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date|after_or_equal:today',
            'priority' => 'required|in:critique,élevée,moyenne,faible',
            'status' => 'required|in:nouveau,en_cours,en_attente,terminé,annulé'
        ]);

        $actionItem = ActionItem::create([
            'title' => $request->title,
            'description' => $request->description,
            'committee_id' => $request->committee_id,
            'meeting_id' => $request->meeting_id,
            'assigned_to' => $request->assigned_to,
            'created_by' => Auth::id(),
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => $request->status,
            'progress' => $request->status === 'terminé' ? 100 : 0
        ]);

        return redirect()->route('action-items.index')
            ->with('success', 'Action créée avec succès.');
    }

    public function storeAjax(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'meeting_id' => 'nullable|exists:meetings,id',
                'assignee' => 'required|string|max:255',
                'due_date' => 'required|date|after_or_equal:today',
                'priority' => 'required|in:high,medium,low',
            ]);

            // Map priority values from English to French
            $priorityMap = [
                'high' => 'élevée',
                'medium' => 'moyenne',
                'low' => 'faible'
            ];

            // Get the first committee for now (we'll improve this later)
            $committee = \App\Models\Committee::first();
            if (!$committee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun comité disponible'
                ], 400);
            }

            // Try to find a user by name or use the first available user
            $assignedUser = \App\Models\User::where('name', 'LIKE', '%' . $request->assignee . '%')->first()
                         ?? \App\Models\User::first();

            $actionItem = ActionItem::create([
                'title' => $request->title,
                'description' => $request->description,
                'committee_id' => $committee->id,
                'meeting_id' => $request->meeting_id,
                'assigned_to' => $assignedUser ? $assignedUser->id : null,
                'created_by' => Auth::id(),
                'due_date' => $request->due_date,
                'priority' => $priorityMap[$request->priority],
                'status' => 'nouveau',
                'progress' => 0
            ]);

            // Format the response to match the frontend format
            $formattedAction = [
                'id' => $actionItem->id,
                'title' => $actionItem->title,
                'description' => $actionItem->description,
                'assignee' => $request->assignee,
                'assigneeAvatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150',
                'dueDate' => $actionItem->due_date->format('Y-m-d'),
                'status' => 'pending',
                'priority' => $request->priority,
                'meetingId' => $actionItem->meeting_id,
                'meetingTitle' => $actionItem->meeting_id ? 'Réunion associée' : 'Action générale',
                'createdDate' => $actionItem->created_at->format('Y-m-d'),
                'progress' => 0,
                'comments' => 0,
                'attachments' => 0
            ];

            return response()->json([
                'success' => true,
                'message' => 'Action créée avec succès',
                'action' => $formattedAction
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating action item: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de l\'action: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateAjax(Request $request, ActionItem $actionItem)
    {
        Log::info('updateAjax called', [
            'action_id' => $actionItem->id,
            'request_data' => $request->all()
        ]);
        
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'assignee' => 'required|string|max:255',
                'due_date' => 'required|date',
                'status' => 'required|in:pending,in-progress,completed,cancelled',
                'priority' => 'required|in:high,medium,low',
                'progress' => 'required|integer|min:0|max:100'
            ]);

            // Map frontend values to database values
            $statusMap = [
                'pending' => 'nouveau',
                'in-progress' => 'en_cours',
                'completed' => 'terminé',
                'cancelled' => 'annulé'
            ];

            $priorityMap = [
                'high' => 'élevée',
                'medium' => 'moyenne',
                'low' => 'faible'
            ];

            // Try to find a user by name or keep current assignee
            $assignedUser = \App\Models\User::where('name', 'LIKE', '%' . $request->assignee . '%')->first()
                         ?? $actionItem->assignee
                         ?? \App\Models\User::first();

            $actionItem->update([
                'title' => $request->title,
                'description' => $request->description,
                'assigned_to' => $assignedUser ? $assignedUser->id : null,
                'due_date' => $request->due_date,
                'status' => $statusMap[$request->status],
                'priority' => $priorityMap[$request->priority],
                'progress' => $request->progress
            ]);

            // Format the response to match the frontend format
            $formattedAction = [
                'id' => $actionItem->id,
                'title' => $actionItem->title,
                'description' => $actionItem->description,
                'assignee' => $request->assignee,
                'assigneeAvatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150',
                'dueDate' => $actionItem->due_date->format('Y-m-d'),
                'status' => $request->status,
                'priority' => $request->priority,
                'meetingId' => $actionItem->meeting_id,
                'meetingTitle' => $actionItem->meeting_id ? 'Réunion associée' : 'Action générale',
                'createdDate' => $actionItem->created_at->format('Y-m-d'),
                'progress' => $actionItem->progress,
                'comments' => $actionItem->comments_count,
                'attachments' => $actionItem->attachments_count
            ];

            return response()->json([
                'success' => true,
                'message' => 'Action mise à jour avec succès',
                'action' => $formattedAction
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating action item: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'action: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyAjax($id)
    {
        try {
            $actionItem = ActionItem::find($id);
            if (!$actionItem) {
                return response()->json([
                    'success' => false,
                    'message' => 'Action non trouvée'
                ], 404);
            }
            $actionItem->delete();
            return response()->json([
                'success' => true,
                'message' => 'Action supprimée avec succès.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(ActionItem $actionItem)
    {
        $actionItem->load(['committee', 'assignee', 'creator', 'comments.user', 'attachments.uploadedBy']);

        $headerData = [
            'notifications' => [
                [
                    'id' => 1,
                    'title' => 'Nouvelle action assignée',
                    'message' => 'Une nouvelle action vous a été assignée',
                    'isRead' => false,
                    'created_at' => now()->subHours(2)
                ],
                [
                    'id' => 2,
                    'title' => 'Action en retard',
                    'message' => 'L\'action "Révision des politiques" est en retard',
                    'isRead' => false,
                    'created_at' => now()->subDay()
                ],
                [
                    'id' => 3,
                    'title' => 'Réunion programmée',
                    'message' => 'Une réunion du comité d\'audit est programmée pour demain',
                    'isRead' => true,
                    'created_at' => now()->subDays(2)
                ]
            ],
            'user' => [
                'name' => Auth::user()->name ?? 'Utilisateur',
                'role' => Auth::user()->role ?? 'admin',
                'avatar' => null
            ]
        ];

        return view('action_items.show', compact('actionItem', 'headerData'));
    }

    public function edit(ActionItem $actionItem)
    {
        $committees = Committee::all();
        $users = User::all();
        $meetings = DB::table('meetings')->select('id', 'title', 'date')->get();

        $headerData = [
            'notifications' => [
                [
                    'id' => 1,
                    'title' => 'Nouvelle action assignée',
                    'message' => 'Une nouvelle action vous a été assignée',
                    'isRead' => false,
                    'created_at' => now()->subHours(2)
                ],
                [
                    'id' => 2,
                    'title' => 'Action en retard',
                    'message' => 'L\'action "Révision des politiques" est en retard',
                    'isRead' => false,
                    'created_at' => now()->subDay()
                ],
                [
                    'id' => 3,
                    'title' => 'Réunion programmée',
                    'message' => 'Une réunion du comité d\'audit est programmée pour demain',
                    'isRead' => true,
                    'created_at' => now()->subDays(2)
                ]
            ],
            'user' => [
                'name' => Auth::user()->name ?? 'Utilisateur',
                'role' => Auth::user()->role ?? 'admin',
                'avatar' => null
            ]
        ];

        return view('action_items.edit', compact('actionItem', 'committees', 'users', 'meetings', 'headerData'));
    }

    public function update(Request $request, ActionItem $actionItem)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'committee_id' => 'required|exists:committees,id',
            'meeting_id' => 'nullable|exists:meetings,id',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:critique,élevée,moyenne,faible',
            'status' => 'required|in:nouveau,en_cours,en_attente,terminé,annulé',
            'progress' => 'required|integer|min:0|max:100'
        ]);

        $actionItem->update([
            'title' => $request->title,
            'description' => $request->description,
            'committee_id' => $request->committee_id,
            'meeting_id' => $request->meeting_id,
            'assigned_to' => $request->assigned_to,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => $request->status,
            'progress' => $request->progress
        ]);

        return redirect()->route('action-items.index')
            ->with('success', 'Action mise à jour avec succès.');
    }

    public function destroy(ActionItem $actionItem)
    {
        $actionItem->delete();
        return redirect()->route('action-items.index')
            ->with('success', 'Action supprimée avec succès.');
    }

    // API Methods for AJAX requests
    public function updateStatus(Request $request, ActionItem $actionItem)
    {
        $request->validate([
            'status' => 'required|in:nouveau,en_cours,en_attente,terminé,annulé'
        ]);

        $actionItem->update([
            'status' => $request->status,
            'progress' => $request->status === 'terminé' ? 100 : $actionItem->progress
        ]);

        return response()->json([
            'success' => true,
            'action_item' => $actionItem->load(['committee', 'assignee', 'creator'])
        ]);
    }

    public function updateProgress(Request $request, ActionItem $actionItem)
    {
        Log::info('Update progress request received', [
            'action_id' => $actionItem->getKey(),
            'request_data' => $request->all()
        ]);

        try {
            $request->validate([
                'progress' => 'nullable|integer|min:0|max:100',
                'change' => 'nullable|integer|min:-100|max:100'
            ]);

            $newProgress = $actionItem->progress;
            
            if ($request->has('progress')) {
                $newProgress = max(0, min(100, $request->progress));
            } elseif ($request->has('change')) {
                $newProgress = max(0, min(100, $actionItem->progress + $request->change));
            }

            $actionItem->update([
                'progress' => $newProgress,
                'status' => $newProgress === 100 ? 'terminé' : ($actionItem->status === 'terminé' ? 'en_cours' : $actionItem->status)
            ]);

            Log::info('Progress updated successfully', [
                'action_id' => $actionItem->getKey(),
                'new_progress' => $newProgress
            ]);

            return response()->json([
                'success' => true,
                'action_item' => $actionItem->load(['committee', 'assignee', 'creator'])
            ]);
        } catch (\Exception $e) {
            Log::error('Progress update error', [
                'action_id' => $actionItem->getKey(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la progression: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateAssignee(Request $request, ActionItem $actionItem)
    {
        $request->validate([
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $actionItem->update(['assigned_to' => $request->assigned_to]);

        return response()->json([
            'success' => true,
            'action_item' => $actionItem->load(['committee', 'assignee', 'creator'])
        ]);
    }

    public function addComment(Request $request, ActionItem $actionItem)
    {
        Log::info('Add comment request received', [
            'action_id' => $actionItem->getKey(),
            'request_data' => $request->all()
        ]);

        try {
            $request->validate([
                'content' => 'required|string|max:1000'
            ]);

            $comment = $actionItem->comments()->create([
                'content' => $request->content,
                'user_id' => auth()->id()
            ]);

            // Recalculer et synchroniser le compteur pour fiabilité
            $commentsCount = $actionItem->comments()->count();
            $actionItem->update(['comments_count' => $commentsCount]);

            Log::info('Comment added successfully', [
                'action_id' => $actionItem->getKey(),
                'comment_id' => $comment->getKey(),
                'comments_count' => $commentsCount
            ]);

            return response()->json([
                'success' => true,
                'comment' => $comment->load('user'),
                'comments_count' => $commentsCount
            ]);
        } catch (\Exception $e) {
            Log::error('Add comment error', [
                'action_id' => $actionItem->getKey(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du commentaire: ' . $e->getMessage()
            ], 500);
        }
    }

    public function uploadAttachments(Request $request, ActionItem $actionItem)
    {
        Log::info('Upload attachments request received', [
            'action_id' => $actionItem->getKey(),
            'has_files' => $request->hasFile('attachments'),
            'files_count' => $request->hasFile('attachments') ? count($request->file('attachments')) : 0
        ]);

        try {
            $request->validate([
                'attachments.*' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,gif|max:51200'
            ]);

            $uploadedFiles = [];
            $userId = auth()->id();
            
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    Log::info('Processing file', [
                        'original_name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'mime_type' => $file->getClientMimeType()
                    ]);
                    
                    $filename = $file->getClientOriginalName();
                    $path = $file->store('action-attachments', 'public');
                    
                    Log::info('File stored', ['path' => $path]);
                    
                    DB::table('action_item_attachments')->insert([
                        'action_item_id' => $actionItem->getKey(),
                        'original_filename' => $filename,
                        'stored_filename' => $filename,
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getClientMimeType(),
                        'uploaded_by' => $userId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                    
                    $uploadedFiles[] = [
                        'original_filename' => $filename,
                        'file_path' => $path,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getClientMimeType()
                    ];
                }
            }

            Log::info('Upload completed successfully', ['uploaded_count' => count($uploadedFiles)]);

            return response()->json([
                'success' => true,
                'attachments' => $uploadedFiles
            ]);
        } catch (\Exception $e) {
            Log::error('Upload error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadAttachment($filePath)
    {
        Log::info('Download request received', [
            'file_path' => $filePath,
            'user_authenticated' => auth()->check(),
            'user_id' => auth()->id()
        ]);

        // Vérifier l'authentification - TEMPORAIREMENT DÉSACTIVÉ POUR TEST
        /*
        if (!auth()->check()) {
            Log::error('User not authenticated for download');
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié'
            ], 401);
        }
        */

        try {
            // Decode the file path (in case it contains special characters)
            $filePath = urldecode($filePath);
            
            Log::info('Decoded file path', [
                'file_path' => $filePath
            ]);
            
            // Get the full path to the file
            $fullPath = storage_path('app/public/' . $filePath);
            
            Log::info('Full path', [
                'full_path' => $fullPath
            ]);
            
            // Check if file exists
            if (!file_exists($fullPath)) {
                Log::error('File not found on disk', [
                    'full_path' => $fullPath
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Fichier non trouvé sur le disque'
                ], 404);
            }
            
            Log::info('File exists on disk');
            
            // Get file info from database
            $attachment = DB::table('action_item_attachments')
                ->where('file_path', $filePath)
                ->first();
            
            Log::info('Database query result', [
                'attachment_found' => $attachment ? 'yes' : 'no',
                'file_path_searched' => $filePath
            ]);
            
            if (!$attachment) {
                // Try searching by stored_filename
                $attachment = DB::table('action_item_attachments')
                    ->where('stored_filename', basename($filePath))
                    ->first();
                
                Log::info('Database query by filename result', [
                    'attachment_found' => $attachment ? 'yes' : 'no',
                    'filename_searched' => basename($filePath)
                ]);
                
                if (!$attachment) {
                    Log::error('File not found in database', [
                        'file_path' => $filePath,
                        'filename' => basename($filePath)
                    ]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Fichier non trouvé dans la base de données'
                    ], 404);
                }
            }
            
            Log::info('File found in database', [
                'original_filename' => $attachment->original_filename
            ]);
            
            // Return file for download
            return response()->download($fullPath, $attachment->original_filename);
            
        } catch (\Exception $e) {
            Log::error('Download error', [
                'file_path' => $filePath,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateComment(Request $request, ActionItem $actionItem, $commentId)
    {
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        // Update comment content
        $updated = DB::table('action_item_comments')
            ->where('id', $commentId)
            ->where('user_id', auth()->id())
            ->update(['content' => $request->content]);

        return response()->json([
            'success' => $updated > 0
        ]);
    }

    public function deleteComment(ActionItem $actionItem, $commentId)
    {
        // Delete comment if user owns it
        $deleted = DB::table('action_item_comments')
            ->where('id', $commentId)
            ->where('user_id', auth()->id())
            ->delete();

        return response()->json([
            'success' => $deleted > 0
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'action_ids' => 'required|array',
            'action_ids.*' => 'exists:action_items,id',
            'action_type' => 'required|in:assign,status,priority,deadline',
            'value' => 'required',
            'comment' => 'nullable|string'
        ]);

        $actionItems = ActionItem::whereIn('id', $request->action_ids)->get();
        $updatedCount = 0;

        foreach ($actionItems as $actionItem) {
            switch ($request->action_type) {
                case 'assign':
                    $actionItem->assigned_to = $request->value;
                    $actionItem->save();
                    break;
                case 'status':
                    $actionItem->status = $request->value;
                    $actionItem->progress = $request->value === 'terminé' ? 100 : $actionItem->progress;
                    $actionItem->save();
                    break;
                case 'priority':
                    $actionItem->priority = $request->value;
                    $actionItem->save();
                    break;
                case 'deadline':
                    $actionItem->due_date = $request->value;
                    $actionItem->save();
                    break;
            }
            $updatedCount++;
        }

        // Add comment if provided
        if ($request->comment) {
            foreach ($actionItems as $actionItem) {
                $comment = new \App\Models\ActionItemComment([
                    'user_id' => Auth::id(),
                    'content' => $request->comment
                ]);
                $actionItem->comments()->save($comment);
                $actionItem->comments_count = $actionItem->comments()->count();
                $actionItem->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$updatedCount} action(s) mise(s) à jour avec succès"
        ]);
    }

    public function getStats()
    {
        $stats = [
            'total' => ActionItem::count(),
            'nouveau' => ActionItem::where('status', 'nouveau')->count(),
            'en_cours' => ActionItem::where('status', 'en_cours')->count(),
            'en_attente' => ActionItem::where('status', 'en_attente')->count(),
            'terminé' => ActionItem::where('status', 'terminé')->count(),
            'en_retard' => ActionItem::overdue()->count(),
            'critique' => ActionItem::where('priority', 'critique')->count(),
            'par_priorite' => ActionItem::select('priority', DB::raw('count(*) as count'))
                ->groupBy('priority')
                ->pluck('count', 'priority'),
            'par_statut' => ActionItem::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
        ];

        return response()->json($stats);
    }

    public function detailPanel(ActionItem $actionItem)
    {
        $actionItem->load(['committee', 'assignee', 'creator', 'meeting', 'comments.user']);
        
        return view('action_items.detail-panel', compact('actionItem'));
    }
}