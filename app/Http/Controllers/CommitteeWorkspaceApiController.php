<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Document;
use App\Models\User;
use App\Models\ActionItem;
use App\Models\Meeting;
use App\Models\MeetingParticipant;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CommitteeWorkspaceApiController extends Controller
{
    public function documents(Request $request, Committee $committee)
    {
        $limit = (int) $request->query('limit', 30);
        $limit = $limit > 0 && $limit <= 200 ? $limit : 30;

        $documents = Document::with(['folder', 'user'])
            ->where('committee_id', $committee->id)
            ->orderByDesc('updated_at')
            ->limit($limit)
            ->get()
            ->map(function ($doc) use ($committee) {
                try {
                    $name = $doc->name;
                    if (!$name) {
                        $name = $doc->path ? basename($doc->path) : 'Document';
                    }
                    $rawType = $doc->type;
                    if (!$rawType) {
                        $ext = $name ? strtolower(pathinfo($name, PATHINFO_EXTENSION)) : null;
                        $rawType = $ext ?: 'file';
                    }
                    $status = $doc->status ?? 'Brouillon';
                    // Normaliser quelques statuts éventuels
                    $status = match(strtolower($status)) {
                        'draft' => 'Brouillon',
                        'review', 'pending_approval', 'pending-approval' => 'En révision',
                        'approved' => 'Approuvé',
                        'rejected' => 'Rejeté',
                        default => $status,
                    };

                    $publicUrl = $doc->path ? asset('storage/' . ltrim($doc->path, '/')) : null;

                    return [
                        'id' => (int) $doc->id,
                        'name' => (string) $name,
                        'type' => strtoupper($rawType ?: 'file'),
                        'size' => (int) ($doc->size ?? 0),
                        'status' => $status,
                        'author' => $doc->author ?: (optional($doc->user)->name ?? ''),
                        'modified' => optional($doc->updated_at)->toISOString(),
                        'uploadDate' => optional($doc->created_at)->toISOString(),
                        'url' => $publicUrl,
                        'folder' => optional($doc->folder)->name,
                        'category' => $committee->type ?? 'audit',
                    ];
                } catch (\Throwable $e) {
                    \Log::warning('Document mapping failed', [
                        'document_id' => $doc->id,
                        'error' => $e->getMessage(),
                    ]);
                    return [
                        'id' => (int) $doc->id,
                        'name' => (string) ($doc->name ?: 'Document'),
                        'type' => 'FILE',
                        'size' => (int) ($doc->size ?? 0),
                        'status' => (string) ($doc->status ?? 'Brouillon'),
                        'author' => (string) ($doc->author ?: (optional($doc->user)->name ?? '')),
                        'modified' => optional($doc->updated_at)->toISOString(),
                        'uploadDate' => optional($doc->created_at)->toISOString(),
                        'url' => null,
                        'folder' => optional($doc->folder)->name,
                        'category' => $committee->type ?? 'audit',
                    ];
                }
            })
            ->values();

        return response()->json(['documents' => $documents, 'limit' => $limit]);
    }

    public function members(Request $request, Committee $committee)
    {
        $limit = (int) $request->query('limit', 50);
        $limit = $limit > 0 && $limit <= 200 ? $limit : 50;
        // 1) Prendre les membres réellement liés par MeetingParticipant -> user
        $meetingIds = Meeting::where('committee_id', $committee->id)->pluck('id');
        $participantUserIds = MeetingParticipant::whereIn('meeting_id', $meetingIds)
            ->whereNotNull('user_id')
            ->pluck('user_id')
            ->unique()
            ->values();

        $usersQuery = User::query();
        if ($participantUserIds->isNotEmpty()) {
            $usersQuery->whereIn('id', $participantUserIds);
        } else {
            // fallback: utilisateurs assignés via assigned_committees
            $usersQuery->whereJsonContains('assigned_committees', $committee->type);
        }

        $users = $usersQuery->orderBy('name')->limit($limit)->get()->map(function ($user) use ($committee) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->is_active ? 'active' : 'inactive',
                'committees' => $user->assigned_committees,
                'lastActive' => optional($user->last_login_at)->toISOString()
                    ?? optional($user->updated_at)->toISOString()
                    ?? optional($user->created_at)->toISOString(),
            ];
        })->values();

        return response()->json(['members' => $users, 'limit' => $limit]);
    }

    public function workflow(Request $request, Committee $committee)
    {
        // Construire les étapes de workflow dynamiquement à partir des ActionItems
        $stages = [
            'Planification' => 'Target',
            'Collecte' => 'FolderOpen',
            'Analyse' => 'Search',
            'Rapport' => 'FileText',
        ];

        if ($committee->type === 'governance') {
            $stages = [
                'Proposition' => 'Edit',
                'Révision' => 'Eye',
                'Approbation' => 'CheckCircle',
                'Publication' => 'Send',
            ];
        } elseif ($committee->type === 'strategic') {
            $stages = [
                'Vision' => 'Eye',
                'Objectifs' => 'Target',
                'Exécution' => 'Play',
                'Suivi' => 'BarChart3',
            ];
        } elseif ($committee->type === 'board') {
            $stages = [
                'Préparation' => 'FileSearch',
                'Délibération' => 'MessageSquare',
                'Décision' => 'Gavel',
                'Suivi' => 'CheckSquare',
            ];
        }

        $items = ActionItem::with(['assignee'])
            ->where('committee_id', $committee->id)
            ->orderBy('due_date')
            ->get();

        $stageArray = [];
        foreach ($stages as $name => $icon) {
            $stageItems = $items->filter(function ($item) use ($name) {
                return $item->workflow_stage === $name || (!$item->workflow_stage && $name === 'Planification');
            })->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'assignee' => optional($item->assignee)->name,
                    'priority' => $this->mapPriority($item->priority),
                    'dueDate' => optional($item->due_date)->toDateString(),
                    'status' => $this->mapStatus($item->status),
                ];
            })->values();

            $stageArray[] = [
                'name' => $name,
                'description' => '',
                'status' => $stageItems->every(fn ($i) => $i['status'] === 'completed') && $stageItems->count() > 0 ? 'completed' : ($stageItems->isNotEmpty() ? 'active' : 'pending'),
                'items' => $stageItems->count(),
                'icon' => $icon,
            ];
        }

        return response()->json([
            'title' => 'Workflow du Comité',
            'stages' => $stageArray,
        ]);
    }

    public function stats(Request $request, Committee $committee)
    {
        $documentsCount = Document::where('committee_id', $committee->id)->count();
        $documentsApproved = Document::where('committee_id', $committee->id)->where('status', 'approved')->count();
        $documentsInReview = Document::where('committee_id', $committee->id)->whereIn('status', ['review','pending_approval','pending-approval'])->count();
        $tauxApprobation = $documentsCount > 0 ? round(($documentsApproved / $documentsCount) * 100) : 0;

        $meetingsTotal = Meeting::where('committee_id', $committee->id)->count();
        $meetingsUpcoming = Meeting::where('committee_id', $committee->id)->whereDate('date', '>=', now()->toDateString())->count();

        $members = User::whereJsonContains('assigned_committees', $committee->type)->count();

        return response()->json([
            'documents' => [
                'total' => $documentsCount,
                'approved' => $documentsApproved,
                'inReview' => $documentsInReview,
                'approvalRate' => $tauxApprobation,
            ],
            'meetings' => [
                'total' => $meetingsTotal,
                'upcoming' => $meetingsUpcoming,
            ],
            'members' => [
                'total' => $members,
            ],
        ]);
    }

    /**
     * Renvoie les réunions d'un comité, optionnellement filtrées par plage de dates.
     * Query params:
     *  - from: YYYY-MM-DD
     *  - to: YYYY-MM-DD
     */
    public function meetings(Request $request, Committee $committee)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Meeting::query()
            ->where('committee_id', $committee->id)
            ->orderBy('date');

        if (!empty($from)) {
            $query->whereDate('date', '>=', $from);
        }
        if (!empty($to)) {
            $query->whereDate('date', '<=', $to);
        }

        $meetings = $query->get()->map(function ($m) {
            // Construire start/end ISO 8601 pour le calendrier
            $date = optional($m->date)->toDateString();
            $time = $m->time ?: '00:00';
            $start = trim($date . 'T' . $time);

            // Calculer l'heure de fin si durée fournie
            $end = null;
            try {
                if ($date) {
                    $startCarbon = \Illuminate\Support\Carbon::parse($start);
                    $endCarbon = (int)($m->duration ?? 0) > 0 ? $startCarbon->copy()->addMinutes((int) $m->duration) : null;
                    $end = $endCarbon?->toIso8601String();
                }
            } catch (\Throwable $e) {
                $end = null;
            }

            return [
                'id' => $m->id,
                'title' => $m->title,
                'date' => $date,
                'time' => $m->time,
                'start' => $date ? ($start . (strlen($time) === 5 ? ':00' : '')) : null,
                'end' => $end,
                'duration' => $m->duration,
                'location' => $m->location,
                'status' => $m->status,
                'type' => 'meeting',
            ];
        })->values();

        return response()->json(['meetings' => $meetings]);
    }

    public function upcomingMeetings(Request $request, Committee $committee)
    {
        $meetings = Meeting::withCount('participants')
            ->where('committee_id', $committee->id)
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->limit(5)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'title' => $m->title,
                    'date' => optional($m->date)->toDateString(),
                    'time' => $m->time,
                    'location' => $m->location,
                    'participants' => $m->participants_count ?? $m->participants_count,
                    'status' => $m->status,
                ];
            })->values();

        return response()->json(['meetings' => $meetings]);
    }

    public function addWorkflowItem(Request $request, Committee $committee)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stage' => 'required|string',
            'assignee' => 'nullable|exists:users,id',
            'priority' => 'nullable|in:critique,élevée,moyenne,faible',
            'deadline' => 'nullable|date',
        ]);

        $actionItem = ActionItem::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'committee_id' => $committee->id,
            'workflow_stage' => $data['stage'],
            'assigned_to' => $data['assignee'] ?? null,
            'priority' => $data['priority'] ?? 'moyenne',
            'status' => 'nouveau',
            'due_date' => $data['deadline'] ?? null,
            'created_by' => optional(Auth::user())->id,
        ]);

        return response()->json([
            'success' => true,
            'item' => $actionItem->only(['id', 'title', 'workflow_stage']),
        ], 201);
    }

    private function mapPriority(?string $priority): string
    {
        // Convertir en codes front: high/medium/low
        return match ($priority) {
            'critique' => 'high',
            'élevée' => 'high',
            'moyenne' => 'medium',
            'faible' => 'low',
            default => 'medium',
        };
    }

    private function mapStatus(?string $status): string
    {
        // Convertir en codes front: pending/in_progress/completed
        return match ($status) {
            'terminé' => 'completed',
            'en_cours' => 'in_progress',
            default => 'pending',
        };
    }
}