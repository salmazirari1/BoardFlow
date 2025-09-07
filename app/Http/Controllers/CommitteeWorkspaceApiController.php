<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Document;
use App\Models\User;
use App\Models\ActionItem;
use App\Models\Meeting;
use App\Models\MeetingParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CommitteeWorkspaceApiController extends Controller
{
    public function documents(Request $request, Committee $committee)
    {
        $documents = Document::with(['folder', 'committee', 'user'])
            ->where('committee_id', $committee->id)
            ->orderBy('updated_at', 'desc')
            ->get()
            // Désactiver le filtre disque pour éviter les 500 si stockage non configuré
            // ->filter(function ($doc) {
            //     return $doc->path && Storage::disk('public')->exists($doc->path);
            // })
            ->map(function ($doc) {
                $publicUrl = $doc->path ? asset('storage/' . ltrim($doc->path, '/')) : null;
                $type = $doc->type ?: strtolower(pathinfo($doc->name, PATHINFO_EXTENSION));
                return [
                    'id' => $doc->id,
                    'name' => $doc->name,
                    'type' => strtoupper($type ?: 'file'),
                    'size' => (int) ($doc->size ?? 0),
                    'status' => $doc->status ?? 'draft',
                    'author' => $doc->author ?? optional($doc->user)->name,
                    'modified' => optional($doc->updated_at)->toISOString(),
                    'uploadDate' => optional($doc->created_at)->toISOString(),
                    'url' => $publicUrl,
                    'folder' => optional($doc->folder)->name,
                    'category' => $committee->type, // pour compatibilité front
                ];
            })
            ->values();

        return response()->json(['documents' => $documents]);
    }

    public function members(Request $request, Committee $committee)
    {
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

        $users = $usersQuery->orderBy('name')->get()->map(function ($user) use ($committee) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->is_active ? 'active' : 'inactive',
                'committees' => $user->assigned_committees,
            ];
        })->values();

        return response()->json(['members' => $users]);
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