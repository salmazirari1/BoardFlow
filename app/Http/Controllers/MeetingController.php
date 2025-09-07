<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Committee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\ActionItem; // Added this import
use Illuminate\Http\JsonResponse; // Added this import
use Illuminate\Support\Facades\Storage; // Added this import
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str; // Added this import
use Illuminate\Support\Facades\Mail; // Added this import
use App\Mail\MeetingInvitationMail; // Added this import
use App\Models\MeetingInvitation; // Added this import
use App\Models\MeetingParticipant; // Added this import
use App\Models\Document; // Added for library documents
use App\Models\MeetingDocument; // For creating meeting documents
use App\Models\MeetingAction; // Local meeting actions (separate from global ActionItem)
// use Barryvdh\DomPDF\Facade\Pdf; // PDF generation

class MeetingController extends Controller
{
    public function index(Request $request)
    {
        $query = Meeting::with('committee');
        
        // Filtrage par comité
        if ($request->has('committee_id') && $request->committee_id !== 'all') {
            $query->where('committee_id', $request->committee_id);
        }
        
        // Filtrage par statut
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Filtrage par date
        if ($request->has('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }
        
        $meetings = $query->orderBy('date', 'desc')->get();
        $committees = Committee::all();
        $users = User::all();
        
        // Formater les réunions pour le calendrier
        $formattedMeetings = $meetings->map(function ($meeting) {
            return [
                'id' => $meeting->id,
                'title' => $meeting->title,
                'committee' => $meeting->committee->type ?? 'audit',
                'date' => $meeting->date->format('Y-m-d'),
                'time' => $meeting->time,
                'duration' => $meeting->duration,
                'status' => $meeting->status,
                'participants' => $meeting->participants_count ?? 0,
                'preparationStatus' => $meeting->preparation_status ?? 'pending',
                'location' => $meeting->location,
                'type' => $meeting->type,
                'participants_list' => DB::table('meeting_participants')
                    ->where('meeting_id', $meeting->id)
                    ->get()
                    ->map(function ($participant) {
                        return [
                            'id' => $participant->id,
                            'name' => $participant->name ?: $participant->email, // Utiliser email si name est vide
                            'email' => $participant->email,
                            'role' => $participant->role,
                            'status' => $participant->status,
                            'is_required' => $participant->is_required,
                            'avatar' => $participant->avatar ?: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150'
                        ];
                    })
                    ->toArray(),
                'documents_list' => $meeting->meetingDocuments()->with('uploadedBy')->get()->map(function ($document) use ($meeting) {
                    return [
                        'id' => $document->id,
                        'name' => $document->name,
                        'file_path' => $document->file_path,
                        'meeting_id' => $meeting->id,
                        'size' => $this->formatFileSize($document->file_size),
                        'type' => $document->document_type,
                        'uploaded_by' => $document->uploadedBy ? [
                            'id' => $document->uploadedBy->id,
                            'name' => $document->uploadedBy->name
                        ] : null,
                        'uploaded_at' => $document->created_at->toISOString(),
                        'status' => $document->status
                    ];
                })
            ];
        });
        
        // Debug temporaire
        Log::info('Nombre de réunions trouvées:', ['count' => $meetings->count()]);
        Log::info('Réunions formatées:', ['formatted' => $formattedMeetings->toArray()]);
        
        // Debug spécifique pour les participants
        foreach ($formattedMeetings as $meeting) {
            if (isset($meeting['participants_list'])) {
                Log::info("Participants pour réunion {$meeting['id']}:", $meeting['participants_list']);
            }
        }
        
        // Convertir en tableau pour JavaScript
        $formattedMeetings = $formattedMeetings->toArray();
        
        // Forcer la sérialisation JSON pour s'assurer que tous les champs sont inclus
        $formattedMeetings = json_decode(json_encode($formattedMeetings), true);
        
        // Actions liées aux réunions pour l'onglet Suivi actions (inclure toutes les actions, même sans réunion associée)
        $dbActions = ActionItem::with(['meeting', 'assignee'])
            ->orderBy('due_date', 'asc')
            ->get();
        $actionItems = $dbActions->map(function (ActionItem $a) {
            // Map FR -> EN pour le frontend
            $statusMap = [ 'nouveau' => 'pending', 'en_cours' => 'in-progress', 'terminé' => 'completed', 'annulé' => 'cancelled', 'en_attente' => 'pending' ];
            $priorityMap = [ 'faible' => 'low', 'moyenne' => 'medium', 'élevée' => 'high', 'critique' => 'high' ];
            return [
                'id' => $a->id,
                'title' => $a->title,
                'description' => $a->description ?? '',
                'assignee' => $a->assignee?->name ?? '',
                'assigneeAvatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
                'dueDate' => optional($a->due_date)->format('Y-m-d'),
                'status' => $statusMap[$a->status] ?? 'pending',
                'priority' => $priorityMap[$a->priority] ?? 'medium',
                'meetingId' => $a->meeting_id,
                'meetingTitle' => $a->meeting_id ? 'Réunion associée' : 'Action générale',
                'createdDate' => optional($a->created_at)->format('Y-m-d'),
                'progress' => (int) $a->progress,
                'comments' => (int) ($a->comments_count ?? 0),
                'attachments' => (int) ($a->attachments_count ?? 0)
            ];
        })->values()->toArray();
        
        // Statistiques des réunions
        $stats = [
            'total' => Meeting::count(),
            'confirmed' => Meeting::where('status', 'confirmed')->count(),
            'draft' => Meeting::where('status', 'draft')->count(),
            'cancelled' => Meeting::where('status', 'cancelled')->count(),
        ];

        // Actions à suivre (toutes actions)
        $allActionItems = ActionItem::with(['meeting', 'assignee'])
            ->orderBy('due_date', 'asc')
            ->get();

        // Statistiques des actions (adapter aux statuts FR stockés)
        $actionStats = [
            'total' => $allActionItems->count(),
            'completed' => $allActionItems->where('status', 'terminé')->count(),
            'overdue' => $allActionItems->filter(function ($a) { return $a->due_date && $a->due_date->isPast() && $a->status !== 'terminé'; })->count(),
            'in-progress' => $allActionItems->where('status', 'en_cours')->count(),
        ];

        // Données pour le header dynamique
        $headerData = [
            'committees' => [
                [
                    'value' => 'audit',
                    'label' => 'Comité d\'Audit',
                    'icon' => 'Shield',
                    'description' => 'Contrôle et supervision financière',
                    'color' => 'text-blue-600',
                    'bg_color' => 'bg-blue-100'
                ],
                [
                    'value' => 'governance',
                    'label' => 'Comité de Gouvernance',
                    'icon' => 'Settings',
                    'description' => 'Politiques et procédures',
                    'color' => 'text-green-600',
                    'bg_color' => 'bg-green-100'
                ],
                [
                    'value' => 'strategic',
                    'label' => 'Comité des Orientations Stratégiques',
                    'icon' => 'Target',
                    'description' => 'Vision et stratégie long terme',
                    'color' => 'text-purple-600',
                    'bg_color' => 'bg-purple-100'
                ],
                [
                    'value' => 'board',
                    'label' => 'Conseil d\'Administration',
                    'icon' => 'Crown',
                    'description' => 'Direction exécutive',
                    'color' => 'text-amber-600',
                    'bg_color' => 'bg-amber-100'
                ]
            ],
            'notifications' => [
                [
                    'id' => 1,
                    'title' => 'Nouvelle réunion programmée',
                    'message' => 'Réunion Comité d\'Audit - Q1 2025',
                    'timestamp' => now()->subHours(2),
                    'isRead' => false,
                    'type' => 'meeting',
                    'committee' => 'Comité d\'Audit',
                    'priority' => 'high'
                ],
                [
                    'id' => 2,
                    'title' => 'Document en attente d\'approbation',
                    'message' => 'Rapport trimestriel Q2 2025',
                    'timestamp' => now()->subHours(4),
                    'isRead' => false,
                    'type' => 'document',
                    'committee' => 'Comité de Gouvernance',
                    'priority' => 'medium'
                ],
                [
                    'id' => 3,
                    'title' => 'Action en retard',
                    'message' => 'Préparer présentation stratégie 2026',
                    'timestamp' => now()->subHours(6),
                    'isRead' => false,
                    'type' => 'action',
                    'committee' => 'Comité des Orientations Stratégiques',
                    'priority' => 'high'
                ]
            ],
            'user' => [
                'name' => Auth::user()?->name ?? 'Utilisateur',
                'role' => Auth::user()?->role ?? 'admin',
            ]
        ];

        // Documents de la bibliothèque (derniers 100)
        $libraryDocuments = Document::orderBy('created_at', 'desc')
            ->limit(100)
            ->get(['id','name','path','size','type','status','committee_id','created_at']);
        
        return view('meetings.index', compact(
            'meetings',
            'formattedMeetings',
            'committees',
            'stats',
            'actionItems',
            'actionStats',
            'headerData',
            'users',
            'libraryDocuments'
        ));
    }

    public function debug()
    {
        $meetings = Meeting::with(['committee', 'meetingDocuments', 'participants.user'])->get();
        $documents = \App\Models\MeetingDocument::all();
        
        return response()->json([
            'meetings' => $meetings,
            'documents' => $documents,
            'total_meetings' => $meetings->count(),
            'total_documents' => $documents->count()
        ]);
    }

    public function create()
{
    $committees = Committee::all();
    $users = User::all();

    // Données minimales pour le header
    $headerData = [
        'user' => [
            'name' => Auth::user()?->name ?? 'Utilisateur',
            'role' => Auth::user()?->role?->name ?? 'Utilisateur'
        ]
    ];

    // Variables attendues par la vue (utilisées par calendarData)
    $formattedMeetings = [];
    $actionItems = [];

    // Documents pour la sélection “Document existant” dans la modale
    $libraryDocuments = Document::orderBy('created_at', 'desc')
        ->limit(100)
        ->get(['id','name','path','size','type','status','committee_id','created_at']);

    return view('meetings.create', compact(
        'committees',
        'users',
        'headerData',
        'formattedMeetings',
        'actionItems',
        'libraryDocuments'
    ));
}
    public function store(Request $request)
    {
        // Validation plus flexible
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'nullable|string',
            'duration' => 'nullable|integer|min:15|max:480',
            'location' => 'nullable|string|max:255',
            'committee_id' => 'required|exists:committees,id',
            'status' => 'nullable|in:draft,confirmed,cancelled',
            'type' => 'nullable|in:regular,extraordinary,quarterly,monthly',
            'preparation_status' => 'nullable|in:pending,in-progress,complete',
            'participants_count' => 'nullable|integer|min:0',
            'agenda' => 'nullable|string',
            // dynamic arrays for participants/documents will be handled without strict validation here
        ]);

        // Données avec valeurs par défaut
        $meetingData = $request->all();
        $meetingData['status'] = $meetingData['status'] ?? 'draft';
        $meetingData['type'] = $meetingData['type'] ?? 'regular';
        $meetingData['preparation_status'] = $meetingData['preparation_status'] ?? 'pending';
        $meetingData['duration'] = $meetingData['duration'] ?? 120;
        $meetingData['participants_count'] = $meetingData['participants_count'] ?? 0;

        try {
            $meeting = Meeting::create($meetingData);

            // Créer des participants si fournis
            $names = $request->input('participants_names', []);
            $emails = $request->input('participants_emails', []);
            $roles = $request->input('participants_roles', []);
            $requiredFlags = $request->input('participants_required', []);

            foreach ($names as $idx => $name) {
                if (empty($name) && empty($emails[$idx] ?? null)) {
                    continue;
                }
                $meeting->participants()->create([
                    'name' => $name ?: null,
                    'email' => $emails[$idx] ?? null,
                    'role' => $roles[$idx] ?? 'Participant',
                    'status' => 'pending',
                    'is_required' => isset($requiredFlags[$idx]) && (bool)$requiredFlags[$idx],
                ]);
            }

            // Traiter les documents si fournis
            $docNames = $request->input('documents_names', []);
            $docTypes = $request->input('documents_types', []);
            $files = $request->file('documents_files', []);

            foreach ($files as $i => $file) {
                if (!$file) { continue; }
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('meeting-documents', $fileName, 'public');

                $meeting->meetingDocuments()->create([
                    'name' => $docNames[$i] ?? $file->getClientOriginalName(),
                    'document_type' => $docTypes[$i] ?? 'other',
                    'file_path' => $filePath,
                    'file_size' => $this->formatFileSize($file->getSize()),
                    'file_type' => $file->getClientOriginalExtension(),
                    'status' => 'draft',
                    'uploaded_by' => Auth::id(),
                ]);
            }
            
            return redirect()->route('meetings.index')
                ->with('success', 'Réunion créée avec succès.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }

    public function show(Meeting $meeting): JsonResponse
    {
        $meeting->load(['committee', 'participants.user', 'meetingDocuments.uploadedBy']);
        
        $formattedMeeting = [
            'id' => $meeting->id,
            'title' => $meeting->title,
            'committee' => $meeting->committee->type ?? 'audit',
            'date' => $meeting->date->format('Y-m-d'),
            'time' => $meeting->time,
            'duration' => $meeting->duration,
            'status' => $meeting->status,
            'participants' => $meeting->participants_count,
            'preparationStatus' => $meeting->preparation_status,
            'location' => $meeting->location,
            'type' => $meeting->type,
            'description' => $meeting->description,
            'participants_list' => $meeting->participants->map(function ($participant) {
                return [
                    'id' => $participant->id,
                    'user' => $participant->user ? [
                        'id' => $participant->user->id,
                        'name' => $participant->user->name,
                        'avatar' => $participant->user->avatar
                    ] : null,
                    'role' => $participant->role,
                    'email' => $participant->email,
                    'status' => $participant->status,
                    'is_required' => $participant->is_required
                ];
            }),
            'documents_list' => $meeting->meetingDocuments->map(function ($document) use ($meeting) {
                return [
                    'id' => $document->id,
                    'name' => $document->name,
                    'file_path' => $document->file_path,
                    'meeting_id' => $meeting->id,
                    'size' => $this->formatFileSize($document->file_size),
                    'type' => $document->document_type,
                    'uploaded_by' => $document->uploadedBy ? [
                        'id' => $document->uploadedBy->id,
                        'name' => $document->uploadedBy->name
                    ] : null,
                    'uploaded_at' => $document->created_at->toISOString(),
                    'status' => $document->status
                ];
            }),
            'agenda_items' => $this->parseAgendaItems($meeting->agenda)
        ];
        
        return response()->json($formattedMeeting);
    }

    public function showPage(Meeting $meeting)
    {
        $meeting->load(['committee', 'participants.user', 'meetingDocuments.uploadedBy']);
        return view('meetings.show', compact('meeting'));
    }

    public function edit(Meeting $meeting)
    {
        $committees = Committee::all();
        return view('meetings.edit', compact('meeting', 'committees'));
    }

    public function update(Request $request, Meeting $meeting)
    {
        try {
            // Log des données reçues pour debug
            Log::info('Données reçues pour mise à jour:', $request->all());
            $request->validate([
                'title' => 'required|string|max:255',
                'date' => 'required|date',
                'time' => 'nullable|string',
                'duration' => 'nullable|integer|min:15|max:480',
                'location' => 'nullable|string|max:255',
                'committee' => 'required|string',
                'status' => 'required|in:draft,confirmed,cancelled',
                'type' => 'required|in:regular,extraordinary,quarterly,monthly',
                'preparation_status' => 'nullable|in:pending,in-progress,complete',
                'participants_count' => 'nullable|integer|min:0',
                'agenda' => 'nullable|string',
                'minutes' => 'nullable|string',
            ]);

            // Formater le temps si présent
            $formattedTime = null;
            if ($request->time) {
                // Essayer de parser différents formats de temps
                $timeStr = $request->time;
                if (preg_match('/(\d{1,2}):(\d{2})(?::\d{2})?/', $timeStr, $matches)) {
                    $formattedTime = sprintf('%02d:%02d', $matches[1], $matches[2]);
                }
            }

            // Mapper les champs
            $updateData = [
                'title' => $request->title,
                'date' => $request->date,
                'time' => $formattedTime,
                'duration' => $request->duration ?? 60,
                'location' => $request->location,
                'committee_id' => Committee::where('name', 'like', '%' . $request->committee . '%')->first()->id ?? 1,
                'status' => $request->status,
                'type' => $request->type,
                'preparation_status' => $request->preparation_status ?? 'pending',
                'participants_count' => $request->participants_count ?? 0,
                'agenda' => $request->agenda,
                'minutes' => $request->minutes,
            ];

            $meeting->update($updateData);
            
            return response()->json([
                'success' => true,
                'message' => 'Réunion mise à jour avec succès',
                'meeting' => $meeting->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Meeting $meeting): JsonResponse
    {
        try {
            // Vérifier si la réunion existe
            if (!$meeting) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réunion non trouvée'
                ], 404);
            }

            // Supprimer les participants associés
            $meeting->participants()->delete();
            
            // Supprimer les documents associés
            foreach ($meeting->meetingDocuments as $document) {
                if (Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }
            }
            $meeting->meetingDocuments()->delete();
            
            // Supprimer la réunion
            $meeting->delete();

            return response()->json([
                'success' => true,
                'message' => 'Réunion supprimée avec succès',
                'meeting_id' => $meeting->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ], 500);
        }
    }

    public function calendar(Request $request)
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        
        $meetings = Meeting::with('committee')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get();
            
        $committees = Committee::all();
        
        return view('meetings.calendar', compact('meetings', 'committees', 'year', 'month'));
    }

    public function agenda(Meeting $meeting)
    {
        return view('meetings.agenda', compact('meeting'));
    }

    public function updateAgenda(Request $request, Meeting $meeting)
    {
        $request->validate([
            'agenda' => 'required|string',
        ]);

        $meeting->update(['agenda' => $request->agenda]);
        
        return redirect()->route('meetings.agenda', $meeting)
            ->with('success', 'Ordre du jour mis à jour avec succès.');
    }

    public function minutes(Meeting $meeting)
    {
        return view('meetings.minutes', compact('meeting'));
    }

    public function updateMinutes(Request $request, Meeting $meeting)
    {
        $request->validate([
            'minutes' => 'required|string',
        ]);

        $meeting->update(['minutes' => $request->minutes]);
        
        return redirect()->route('meetings.minutes', $meeting)
            ->with('success', 'Procès-verbal mis à jour avec succès.');
    }

    public function duplicate(Meeting $meeting): JsonResponse
    {
        try {
            // Créer une nouvelle réunion basée sur l'existante
            $newMeeting = $meeting->replicate();
            $newMeeting->title = $meeting->title . ' (Copie)';
            // Conserver la même date au lieu de décaler
            $newMeeting->date = $meeting->date; 
            $newMeeting->status = 'draft';
            $newMeeting->save();

            // Dupliquer les participants
            foreach ($meeting->participants as $participant) {
                $newParticipant = $participant->replicate();
                $newParticipant->meeting_id = $newMeeting->id;
                $newParticipant->status = 'pending'; // Remettre en attente
                $newParticipant->save();
            }

            // Dupliquer les documents
            foreach ($meeting->meetingDocuments as $document) {
                $newDocument = $document->replicate();
                $newDocument->meeting_id = $newMeeting->id;
                $newDocument->status = 'draft'; // Remettre en brouillon
                $newDocument->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Réunion dupliquée avec succès',
                'meeting_id' => $newMeeting->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la duplication: ' . $e->getMessage()
            ], 500);
        }
    }

    private function formatFileSize($bytes)
    {
        // Vérifier si $bytes est numérique
        if (!is_numeric($bytes)) {
            return '0 bytes';
        }
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return $bytes . ' byte';
        } else {
            return '0 bytes';
        }
    }

    /**
     * Parse agenda JSON text into a normalized array of items.
     */
    private function parseAgendaItems(?string $agendaText): array
    {
        if (empty($agendaText)) {
            return [];
        }
        try {
            $items = json_decode($agendaText, true);
            if (!is_array($items)) {
                return [];
            }
            // Normalize structure
            $order = 1;
            foreach ($items as &$item) {
                $item['id'] = $item['id'] ?? (string) Str::uuid();
                $item['order'] = $item['order'] ?? $order;
                $item['title'] = $item['title'] ?? '';
                $item['duration'] = (int) ($item['duration'] ?? 0);
                $item['speaker'] = $item['speaker'] ?? '';
                $item['type'] = $item['type'] ?? 'discussion';
                $item['notes'] = $item['notes'] ?? '';
                $item['documents'] = is_array($item['documents'] ?? null) ? $item['documents'] : [];
                $order++;
            }
            return $items;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Return agenda items for a meeting.
     */
    public function getAgendaItems(Meeting $meeting): JsonResponse
    {
        return response()->json([
            'success' => true,
            'items' => $this->parseAgendaItems($meeting->agenda)
        ]);
    }

    /**
     * Save agenda items (replace all) for a meeting.
     */
    public function saveAgendaItems(Request $request, Meeting $meeting): JsonResponse
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.title' => 'required|string|max:255',
            'items.*.duration' => 'nullable|integer|min:0',
            'items.*.speaker' => 'nullable|string|max:255',
            'items.*.type' => 'nullable|string|max:50',
            'items.*.notes' => 'nullable|string',
            'items.*.order' => 'nullable|integer|min:1',
            'items.*.documents' => 'nullable|array',
        ]);

        // Normalize orders
        $items = $validated['items'];
        usort($items, function ($a, $b) { return ($a['order'] ?? 0) <=> ($b['order'] ?? 0); });
        foreach ($items as $index => &$item) {
            $item['order'] = $index + 1;
        }

        $meeting->agenda = json_encode($items, JSON_UNESCAPED_UNICODE);
        $meeting->save();

        return response()->json([
            'success' => true,
            'message' => 'Agenda sauvegardé',
            'items' => $items
        ]);
    }

    /**
     * Export agenda as PDF and return as download.
     */
    public function exportAgendaPdf(Meeting $meeting)
    {
        if (!class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            abort(501, 'PDF non disponible: installer barryvdh/laravel-dompdf');
        }
        $pdfClass = \Barryvdh\DomPDF\Facade\Pdf::class;
        $items = $this->parseAgendaItems($meeting->agenda);
        $pdf = $pdfClass::loadView('meetings.agenda-pdf', [
            'meeting' => $meeting,
            'items' => $items,
        ])->setPaper('a4');
        $safeTitle = preg_replace('/[^\p{L}\p{N}_-]+/u', '_', $meeting->title ?? 'Agenda');
        return $pdf->download("Agenda_{$safeTitle}.pdf");
    }

    /**
     * Share agenda PDF to all participants by email.
     */
    public function shareAgenda(Meeting $meeting): JsonResponse
    {
        if (!class_exists('Barryvdh\\DomPDF\\Facade\\Pdf')) {
            return response()->json(['success' => false, 'message' => 'PDF non disponible: installer barryvdh/laravel-dompdf'], 501);
        }
        try {
            $pdfClass = \Barryvdh\DomPDF\Facade\Pdf::class;
            $items = $this->parseAgendaItems($meeting->agenda);
            $pdf = $pdfClass::loadView('meetings.agenda-pdf', [
                'meeting' => $meeting,
                'items' => $items,
            ])->setPaper('a4');

            $pdfData = $pdf->output();
            $recipients = $meeting->participants()->whereNotNull('email')->pluck('email')->filter()->unique()->values();

            if ($recipients->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun destinataire trouvé parmi les participants'
                ], 422);
            }

            foreach ($recipients as $email) {
                Mail::send([], [], function ($message) use ($email, $meeting, $pdfData) {
                    $message->to($email)
                        ->subject('Agenda: ' . ($meeting->title ?? 'Réunion'))
                        ->html('Veuillez trouver ci-joint l\'agenda de la réunion.')
                        ->attachData($pdfData, 'agenda.pdf', [
                            'mime' => 'application/pdf',
                        ]);
                });
            }

            return response()->json([
                'success' => true,
                'message' => 'Agenda partagé avec succès à ' . $recipients->count() . ' destinataire(s)'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du partage: ' . $e->getMessage()
            ], 500);
        }
    }

    public function sendInvitations(Meeting $meeting)
    {
        try {
            // Récupérer tous les participants de la réunion
            $participants = $meeting->participants()->with('user')->get();
            
            if ($participants->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun participant à inviter'
                ]);
            }

            $invitationsSent = 0;
            $errors = [];

            foreach ($participants as $participant) {
                try {
                    // Générer un token unique pour cette invitation
                    $token = Str::random(64);
                    
                    // Créer ou mettre à jour l'invitation
                    $invitation = MeetingInvitation::updateOrCreate(
                        [
                            'meeting_id' => $meeting->id,
                            'participant_id' => $participant->id
                        ],
                        [
                            'token' => $token,
                            'status' => 'pending',
                            'sent_at' => now()
                        ]
                    );

                    // Envoyer l'email d'invitation
                    $email = $participant->email ?? $participant->user->email ?? null;
                    
                    if ($email) {
                        Mail::to($email)->send(new MeetingInvitationMail($meeting, $participant, $invitation));
                        $invitationsSent++;
                        
                        // Mettre à jour le statut du participant à 'pending'
                        $participant->update(['status' => 'pending']);
                    } else {
                        $errors[] = "Email manquant pour {$participant->name}";
                    }
                    
                } catch (\Exception $e) {
                    $errors[] = "Erreur pour {$participant->name}: " . $e->getMessage();
                    Log::error('Erreur envoi invitation: ' . $e->getMessage());
                }
            }

            $message = "{$invitationsSent} invitation(s) envoyée(s) avec succès";
            if (!empty($errors)) {
                $message .= ". Erreurs: " . implode(', ', $errors);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'invitations_sent' => $invitationsSent,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur envoi invitations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi des invitations: ' . $e->getMessage()
            ]);
        }
    }

    public function addParticipant(Request $request, Meeting $meeting): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'role' => 'required|string|max:255',
                'status' => 'nullable|in:pending,confirmed,declined,attended,absent',
                'is_required' => 'boolean'
            ]);

            // Créer un nouvel utilisateur ou récupérer un existant
            $user = User::firstOrCreate(
                ['email' => $request->email],
                [
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => bcrypt('password123') // Mot de passe temporaire
                ]
            );

            // Créer le participant
            $participant = $meeting->participants()->create([
                'user_id' => $user->id,
                'role' => $request->role,
                'email' => $request->email,
                'status' => $request->status ?? 'pending',
                'is_required' => $request->is_required ?? false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Participant ajouté avec succès',
                'participant' => [
                    'id' => $participant->id,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'avatar' => $user->avatar
                    ],
                    'role' => $participant->role,
                    'email' => $participant->email,
                    'status' => $participant->status,
                    'is_required' => $participant->is_required
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du participant: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addDocument(Request $request, Meeting $meeting): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'document_type' => 'required|string|in:agenda,minutes,report,presentation,other',
                'status' => 'nullable|in:draft,in_review,approved,final',
                'file' => 'required|file|max:10240' // 10MB max
            ]);

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('meeting-documents', $fileName, 'public');

            // Créer le document
            $document = $meeting->meetingDocuments()->create([
                'name' => $request->name,
                'document_type' => $request->document_type,
                'file_path' => $filePath,
                'file_size' => $file->getSize(),
                'status' => $request->status ?? 'draft',
                'uploaded_by' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document ajouté avec succès',
                'document' => [
                    'id' => $document->id,
                    'name' => $document->name,
                    'size' => $this->formatFileSize($document->file_size),
                    'type' => $document->document_type,
                    'uploaded_by' => [
                        'id' => Auth::id(),
                        'name' => Auth::user()->name
                    ],
                    'uploaded_at' => $document->created_at->toISOString(),
                    'status' => $document->status
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du document: ' . $e->getMessage()
            ], 500);
        }
    }

    // Méthodes pour la gestion des actions depuis la page meetings
    public function storeActionAjax(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'assignee_id' => 'required|exists:users,id',
                'due_date' => 'required|date',
                'priority' => 'required|in:low,medium,high',
                'meeting_id' => 'nullable|exists:meetings,id'
            ]);

            // Mapping priorités EN -> FR pour stockage
            $priorityMap = [
                'low' => 'faible',
                'medium' => 'moyenne',
                'high' => 'élevée'
            ];

            // Normaliser la date en Y-m-d
            $dueDate = \Carbon\Carbon::parse($request->due_date)->format('Y-m-d');

            // Assignee par ID
            $assigneeUser = \App\Models\User::find($request->assignee_id);

            $action = ActionItem::create([
                'title' => $request->title,
                'description' => $request->description,
                'assigned_to' => $request->assignee_id,
                'due_date' => $dueDate,
                'priority' => $priorityMap[$request->priority],
                'status' => 'nouveau',
                'progress' => 0,
                'meeting_id' => $request->meeting_id,
                'created_by' => Auth::id()
            ]);

            // Réponse formatée pour le frontend (toujours avec valeurs par défaut sûres)
            $formattedAction = [
                'id' => $action->id,
                'title' => $action->title,
                'description' => $action->description ?? '',
                'assignee' => $assigneeUser?->name ?? '',
                'assigneeAvatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
                'dueDate' => $action->due_date?->format('Y-m-d') ?? $dueDate,
                'status' => 'pending',
                'priority' => $request->priority,
                'meetingId' => $action->meeting_id,
                'meetingTitle' => $action->meeting_id ? 'Réunion associée' : 'Action générale',
                'createdDate' => $action->created_at?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'progress' => 0,
                'comments' => 0,
                'attachments' => 0
            ];

            return response()->json([
                'success' => true,
                'message' => 'Action créée avec succès',
                'action' => $formattedAction
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la création de l\'action:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de l\'action: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateActionAjax(Request $request, $actionId): JsonResponse
    {
        try {
            $action = ActionItem::findOrFail($actionId);

            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'assignee' => 'nullable|string|max:255',
                'assignee_id' => 'nullable|exists:users,id',
                'due_date' => 'required|date',
                'status' => 'required|in:pending,in_progress,in-progress,completed,cancelled',
                'priority' => 'required|in:low,medium,high',
                'progress' => 'required|integer|min:0|max:100'
            ]);

            // Mapping des priorités anglaises vers françaises
            $priorityMap = [
                'low' => 'faible',
                'medium' => 'moyenne',
                'high' => 'élevée'
            ];

            // Mapping des statuts anglais vers français (normaliser tiret/underscore)
            $statusKey = str_replace('-', '_', $request->status);
            $statusMap = [
                'pending' => 'nouveau',
                'in_progress' => 'en_cours',
                'completed' => 'terminé',
                'cancelled' => 'annulé'
            ];

            // Normaliser la date
            $dueDate = \Carbon\Carbon::parse($request->due_date)->format('Y-m-d');

            // Déterminer l'assigné: prioriser assignee_id si fourni, sinon chercher par nom, sinon garder l'actuel
            $assignedUser = null;
            if ($request->filled('assignee_id')) {
                $assignedUser = \App\Models\User::find($request->assignee_id);
            }
            if (!$assignedUser && $request->filled('assignee')) {
                $assignedUser = \App\Models\User::where('name', 'LIKE', '%' . $request->assignee . '%')->first();
            }
            if (!$assignedUser) {
                $assignedUser = $action->assignee; // peut être null, on ne change pas
            }

            $action->update([
                'title' => $request->title,
                'description' => $request->description,
                'assigned_to' => $assignedUser?->id ?? $action->assigned_to,
                'due_date' => $dueDate,
                'priority' => $priorityMap[$request->priority],
                'status' => $statusMap[$statusKey] ?? $action->status,
                'progress' => $request->progress
            ]);

            // Réponse formatée uniforme pour le frontend
            $formattedAction = [
                'id' => $action->id,
                'title' => $action->title,
                'description' => $action->description ?? '',
                'assignee' => $assignedUser?->name ?? ($request->assignee ?? ''),
                'assigneeAvatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150',
                'dueDate' => $action->due_date?->format('Y-m-d') ?? $dueDate,
                'status' => str_replace('_', '-', $statusKey),
                'priority' => $request->priority,
                'meetingId' => $action->meeting_id,
                'meetingTitle' => $action->meeting_id ? 'Réunion associée' : 'Action générale',
                'createdDate' => $action->created_at?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'progress' => (int) $action->progress,
                'comments' => (int) ($action->comments_count ?? 0),
                'attachments' => (int) ($action->attachments_count ?? 0)
            ];

            return response()->json([
                'success' => true,
                'message' => 'Action mise à jour avec succès',
                'action' => $formattedAction
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour de l\'action:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'action: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteActionAjax($actionId): JsonResponse
    {
        try {
            $action = ActionItem::findOrFail($actionId);
            $action->delete();

            Log::info('Action supprimée avec succès:', ['actionId' => $actionId]);

            return response()->json([
                'success' => true,
                'message' => 'Action supprimée avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de l\'action:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'action: ' . $e->getMessage()
            ], 500);
        }
    }
}