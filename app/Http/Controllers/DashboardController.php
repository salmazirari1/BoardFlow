<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Committee;
use App\Models\ActionItem;
use App\Models\Document;
use App\Models\Meeting;
use App\Models\Notification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Récupération des comités avec leurs statistiques
        $committees = Committee::withCount(['meetings', 'documents'])
            ->with(['actionItems' => function($query) {
                $query->where('status', '!=', 'terminé');
            }])
            ->get()
            ->map(function($committee) {
                // Compter les documents en attente d'approbation (avec fichier réel)
                $pendingDocs = Document::where('committee_id', $committee->id)
                    ->whereIn('status', ['review','pending_approval','pending-approval'])
                    ->get()
                    ->filter(function ($doc) {
                        return $doc->path && Storage::disk('public')->exists($doc->path);
                    })
                    ->count();

                $status = $pendingDocs > 0 ? 'pending' : 'active';
                $statusLabel = $pendingDocs > 0 ? 'En attente' : 'Actif';
                return [
                    'id' => $committee->id,
                    'value' => $committee->type,
                    'name' => $committee->name,
                    'label' => $committee->name,
                    'type' => $committee->type,
                    'description' => $committee->description,
                    'icon' => $this->getCommitteeIcon($committee->type),
                    'color' => $this->getCommitteeColor($committee->type),
                    'bg_color' => $this->getCommitteeBgColor($committee->type),
                    'iconPath' => $this->getCommitteeIconPath($committee->type),
                    'status' => $status,
                    'statusLabel' => $statusLabel,
                    'meetings_count' => $committee->meetings_count,
                    'documents_count' => $committee->documents_count,
                    'actions_count' => $committee->actionItems->count(),
                    'pending_documents' => $pendingDocs,
                    'lastActivity' => $this->getLastActivity($committee)
                ];
            });

        // Actions prioritaires de l'utilisateur
        $actions = ActionItem::with(['committee', 'assignee'])
            ->where('assigned_to', $user->id)
            ->where('status', '!=', 'terminé')
            ->orderBy('due_date', 'asc')
            ->get()
            ->map(function($action) {
                return [
                    'id' => $action->id,
                    'title' => $action->title,
                    'description' => $action->description,
                    'committee' => $action->committee,
                    'assignee' => $action->assignee,
                    'priority' => $action->priority,
                    'status' => $action->status,
                    'statusLabel' => $action->status_label,
                    'due_date' => $action->due_date,
                    'progress' => $action->progress ?? 0,
                    'isOverdue' => $action->is_overdue,
                    'daysUntilDue' => $action->days_until_due
                ];
            });

        // Documents récents
        $documents = Document::with(['committee'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($doc) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->name,
                    'name' => $doc->name,
                    'type' => $doc->type,
                    'committee' => $doc->committee,
                    'author' => null, // Pas de relation user dans la table
                    'status' => $doc->status,
                    'actionLabel' => 'Document ajouté', // Action par défaut
                    'created_at' => $doc->created_at,
                    'size' => $this->formatFileSize($doc->size),
                    'tags' => is_array($doc->tags) ? $doc->tags : []
                ];
            });

        // Réunions programmées
        $meetings = Meeting::with(['committee'])
            ->where('date', '>=', Carbon::now())
            ->orderBy('date', 'asc')
            ->limit(5)
            ->get()
            ->map(function($meeting) {
                return [
                    'id' => $meeting->id,
                    'title' => $meeting->title,
                    'committee' => $meeting->committee,
                    'date' => $meeting->date,
                    'location' => $meeting->location,
                    'attendees' => $meeting->participants_count ?? 0,
                    'documents_count' => $meeting->documents_count ?? 0,
                    'agenda_items_count' => $meeting->agenda_items_count ?? 0
                ];
            });

        // Notifications
        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($notif) {
                return [
                    'id' => $notif->id,
                    'type' => 'system', // Type par défaut
                    'title' => 'Notification',
                    'message' => $notif->content,
                    'timestamp' => $notif->created_at,
                    'isRead' => $notif->read,
                    'priority' => 'medium', // Priorité par défaut
                    'committee' => null
                ];
            });

        // Comptage des documents en attente d'approbation (uniquement ceux dont le fichier existe)
        $pendingDocumentsCount = Document::whereIn('status', ['review','pending_approval','pending-approval'])
            ->get()
            ->filter(function ($doc) {
                return $doc->path && Storage::disk('public')->exists($doc->path);
            })
            ->count();
        
        // Comptage des actions en retard
        $overdueActionsCount = ActionItem::where('assigned_to', $user->id)
            ->where('status', '!=', 'terminé')
            ->where('due_date', '<', Carbon::now())
            ->count();
        
        // Comptage des réunions à venir (cette semaine)
        $upcomingMeetingsCount = Meeting::where('date', '>=', Carbon::now())
            ->where('date', '<=', Carbon::now()->addWeek())
            ->count();

        // Données du header
        $headerData = [
            'committees' => $committees->toArray(),
            'notifications' => $notifications->toArray(),
            'user' => [
                'name' => $user->name,
                'role' => $user->role ?? 'admin',
                'avatar' => $user->avatar
            ]
        ];

        return view('dashboard', compact('headerData', 'committees', 'actions', 'documents', 'meetings', 'pendingDocumentsCount', 'overdueActionsCount', 'upcomingMeetingsCount'));
    }

    private function getCommitteeIcon($type)
    {
        $icons = [
            'audit' => 'Shield',
            'governance' => 'Settings',
            'strategic' => 'Target',
            'board' => 'Crown'
        ];
        return $icons[$type] ?? 'Shield';
    }

    private function getCommitteeColor($type)
    {
        $colors = [
            'audit' => 'text-blue-600',
            'governance' => 'text-green-600',
            'strategic' => 'text-purple-600',
            'board' => 'text-amber-600'
        ];
        return $colors[$type] ?? 'text-blue-600';
    }

    private function getCommitteeBgColor($type)
    {
        $colors = [
            'audit' => 'bg-blue-100',
            'governance' => 'bg-green-100',
            'strategic' => 'bg-purple-100',
            'board' => 'bg-amber-100'
        ];
        return $colors[$type] ?? 'bg-blue-100';
    }

    private function getCommitteeIconPath($type)
    {
        $paths = [
            'audit' => 'M12 2l7 4v6c0 5-3.5 9.74-7 10-3.5-.26-7-5-7-10V6z',
            'governance' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z',
            'strategic' => 'M12 2v20M2 12h20',
            'board' => 'M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z'
        ];
        return $paths[$type] ?? $paths['audit'];
    }

    private function getLastActivity($committee)
    {
        // Utiliser updated_at et ignorer les documents sans fichier physique
        $lastMeeting = $committee->meetings()->orderByDesc('updated_at')->first();
        $lastDocQuery = $committee->documents()->orderByDesc('updated_at')->get();
        $lastDocument = $lastDocQuery->first(function ($doc) {
            return $doc->path && Storage::disk('public')->exists($doc->path);
        });

        $lastMeetingTime = $lastMeeting ? $lastMeeting->updated_at : null;
        $lastDocumentTime = $lastDocument ? $lastDocument->updated_at : null;

        if ($lastMeetingTime && $lastDocumentTime) {
            return $lastMeetingTime->gt($lastDocumentTime)
                ? $lastMeetingTime->diffForHumans()
                : $lastDocumentTime->diffForHumans();
        }
        if ($lastMeetingTime) {
            return $lastMeetingTime->diffForHumans();
        }
        if ($lastDocumentTime) {
            return $lastDocumentTime->diffForHumans();
        }

        return 'Aucune activité récente';
    }

    private function getDocumentActionLabel($document)
    {
        $userName = $document->user ? $document->user->name : 'Utilisateur';
        
        $actions = [
            'uploaded' => 'Téléchargé par ' . $userName,
            'updated' => 'Mis à jour par ' . $userName,
            'approved' => 'Approuvé par ' . $userName,
            'shared' => 'Partagé avec le comité',
            'reviewed' => 'Relu par ' . $userName
        ];
        
        return $actions[$document->last_action] ?? 'Action inconnue';
    }

    private function formatFileSize($bytes)
    {
        if ($bytes === null) return '0 B';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 1) . ' ' . $units[$pow];
    }
}
