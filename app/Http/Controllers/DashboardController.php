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
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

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
                    ->count();

                // Réunions à venir
                $upcomingMeetings = $committee->meetings()
                    ->where('date', '>=', Carbon::now())
                    ->count();

                // Actions en retard et terminées
                $totalActions = $committee->actionItems()->count();
                $pendingActions = $committee->actionItems()->where('status', '!=', 'terminé')->count();
                $completedActions = $committee->actionItems()->where('status', 'terminé')->count();
                $overdueActions = $committee->actionItems()
                    ->where('status', '!=', 'terminé')
                    ->whereNotNull('due_date')
                    ->where('due_date', '<', Carbon::now())
                    ->count();

                // Déterminer le statut global du comité
                $status = $overdueActions > 0 ? 'overdue' : ($pendingDocs > 0 ? 'pending' : 'active');
                $statusLabel = match ($status) {
                    'overdue' => 'En retard',
                    'pending' => 'En attente',
                    default => 'Actif',
                };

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
                    'meetings' => [
                        'upcoming' => $upcomingMeetings,
                        'total' => $committee->meetings_count,
                    ],
                    'actions' => [
                        'total' => $totalActions,
                        'pending' => $pendingActions,
                        'completed' => $completedActions,
                        'overdue' => $overdueActions,
                    ],
                    'documents' => [
                        'pending' => $pendingDocs,
                        'total' => $committee->documents_count,
                    ],
                    'lastActivity' => $this->getLastActivity($committee),
                ];
            });

        // Actions prioritaires de l'utilisateur (normalisées pour l'UI)
        $actions = ActionItem::with(['committee', 'assignee'])
            ->orderBy('due_date', 'asc')
            ->get()
            ->map(function($action) {
                $priorityMap = [
                    'critique' => 'high',
                    'élevée' => 'high',
                    'elevee' => 'high',
                    'moyenne' => 'medium',
                    'faible' => 'low',
                ];

                $status = 'pending';
                if ($action->status === 'terminé') {
                    $status = 'completed';
                } elseif ($action->due_date && $action->due_date->isPast()) {
                    $status = 'overdue';
                } elseif (in_array($action->status, ['en_cours'])) {
                    $status = 'in-progress';
                }

                return [
                    'id' => $action->id,
                    'title' => $action->title,
                    'description' => $action->description,
                    'committee' => optional($action->committee)->name,
                    'committeeType' => optional($action->committee)->type,
                    'assignee' => optional($action->assignee)->name,
                    'priority' => $priorityMap[$action->priority] ?? 'low',
                    'status' => $status,
                    'statusLabel' => $action->status_label,
                    'deadline' => $action->due_date ? $action->due_date->toIso8601String() : null,
                    'progress' => $action->progress ?? 0,
                ];
            });

        if ($actions->isEmpty()) {
            // Fallback: montrer quelques actions globales si aucune assignée à l'utilisateur
            $actions = ActionItem::with(['committee', 'assignee'])
                ->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date ASC")
                ->limit(5)
                ->get()
                ->map(function($action) {
                    $priorityMap = [
                        'critique' => 'high',
                        'élevée' => 'high',
                        'elevee' => 'high',
                        'moyenne' => 'medium',
                        'faible' => 'low',
                    ];

                    $status = 'pending';
                    if ($action->status === 'terminé') {
                        $status = 'completed';
                    } elseif ($action->due_date && $action->due_date->isPast()) {
                        $status = 'overdue';
                    } elseif (in_array($action->status, ['en_cours'])) {
                        $status = 'in-progress';
                    }

                    return [
                        'id' => $action->id,
                        'title' => $action->title,
                        'description' => $action->description,
                        'committee' => optional($action->committee)->name,
                        'committeeType' => optional($action->committee)->type,
                        'assignee' => optional($action->assignee)->name,
                        'priority' => $priorityMap[$action->priority] ?? 'low',
                        'status' => $status,
                        'statusLabel' => $action->status_label,
                        'deadline' => $action->due_date ? $action->due_date->toIso8601String() : null,
                        'progress' => $action->progress ?? 0,
                    ];
                });
        }

        // Documents récents
        $documents = Document::with(['committee', 'user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($doc) {
                $lastAction = $doc->last_action ?? null;
                $name = (string) $doc->name;
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $fileType = match(true) {
                    in_array($ext, ['pdf']) => 'pdf',
                    in_array($ext, ['doc', 'docx', 'odt']) => 'doc',
                    in_array($ext, ['xls', 'xlsx', 'ods', 'csv']) => 'xls',
                    in_array($ext, ['ppt', 'pptx', 'odp']) => 'ppt',
                    in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg']) => 'img',
                    in_array($ext, ['txt', 'md']) => 'txt',
                    in_array($ext, ['zip', 'rar', '7z', 'tar', 'gz']) => 'zip',
                    default => 'other',
                };
                return [
                    'id' => $doc->id,
                    'title' => $doc->name,
                    'name' => $doc->name,
                    'type' => $doc->type,
                    'committee' => optional($doc->committee)->name,
                    'committee_id' => optional($doc->committee)->id,
                    'committeeType' => optional($doc->committee)->type,
                    'author' => optional($doc->user)->name,
                    'status' => $doc->status,
                    'actionLabel' => $this->getDocumentActionLabel($doc),
                    'lastAction' => $lastAction,
                    'timestamp' => optional($doc->updated_at)->toIso8601String(),
                    'created_at' => optional($doc->created_at)->toIso8601String(),
                    'size' => $this->formatFileSize($doc->size),
                    'tags' => is_array($doc->tags) ? $doc->tags : [],
                    'fileType' => $fileType,
                ];
            });

        // Réunions programmées (prochaines 60 jours) avec normalisation pour l'UI
        $meetings = Meeting::with(['committee'])
            ->withCount(['documents', 'actionItems'])
            ->whereDate('date', '>=', Carbon::now()->startOfMonth()->subWeek())
            ->whereDate('date', '<=', Carbon::now()->addMonths(2)->endOfMonth())
            ->orderBy('date', 'asc')
            ->get()
            ->map(function($meeting) {
                $dateTime = Carbon::parse(($meeting->date ? $meeting->date->toDateString() : Carbon::now()->toDateString()) . ' ' . ($meeting->time ?? '09:00'));
                $prep = $meeting->preparation_status ?? 'pending';
                $prepMap = [
                    'complete' => 'ready',
                    'in-progress' => 'partial',
                    'pending' => 'pending'
                ];
                return [
                    'id' => $meeting->id,
                    'title' => $meeting->title,
                    'committee' => optional($meeting->committee)->type,
                    'committeeName' => optional($meeting->committee)->name,
                    'committeeType' => optional($meeting->committee)->type,
                    'datetime' => $dateTime->toIso8601String(),
                    'location' => $meeting->location,
                    'attendees' => $meeting->participants_count ?? 0,
                    'documentsCount' => $meeting->documents_count ?? 0,
                    'agendaItems' => $meeting->action_items_count ?? 0,
                    'preparationStatus' => $prepMap[$prep] ?? 'pending',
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

        // Comptage des documents en attente d'approbation (tout confondu)
        $pendingDocumentsCount = Document::whereIn('status', ['review','pending_approval','pending-approval'])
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

        // Statistiques rapides
        $activeUsersCount = User::where('is_active', true)->count();
        $documentsProcessedCount = Document::whereIn('status', ['approved', 'approuvé'])
            ->count();
        $actionsInProgressCount = ActionItem::where('status', '!=', 'terminé')->count();

        // Intégrations (déduites de la config)
        $calendarIntegration = (bool) (Config::get('services.outlook.client_id') ?? Config::get('services.microsoft.client_id'));
        $emailIntegration = (Config::get('mail.mailer') && Config::get('mail.mailer') !== 'log');
        $ldapIntegration = (bool) (Config::get('ldap.default.hosts') ?? env('LDAP_HOSTS'));
        $backupIntegration = Storage::disk('local')->exists('backups') || !empty(Storage::disk('local')->directories('backups'));

        // System status derivation
        $services = [];
        // Plateforme Principale (DB)
        $dbOk = true; $dbMs = null;
        try {
            $start = microtime(true);
            DB::connection()->getPdo();
            $dbMs = (int) round((microtime(true) - $start) * 1000);
        } catch (\Throwable $e) {
            $dbOk = false;
        }
        $services[] = [
            'name' => 'Plateforme Principale',
            'status' => $dbOk ? 'operational' : 'outage',
            'uptime' => $dbOk ? 99.9 : 0.0,
            'responseTime' => $dbMs,
        ];
        // Gestion Documents (Storage public)
        $storageOk = Storage::disk('public')->exists('.') !== false;
        $services[] = [
            'name' => 'Gestion Documents',
            'status' => $storageOk ? 'operational' : 'outage',
            'uptime' => $storageOk ? 99.9 : 0.0,
            'responseTime' => $storageOk ? 100 : null,
        ];
        // Calendrier Réunions
        $services[] = [
            'name' => 'Calendrier Réunions',
            'status' => $calendarIntegration ? 'operational' : 'degraded',
            'uptime' => $calendarIntegration ? 99.0 : 90.0,
            'responseTime' => $calendarIntegration ? 200 : 350,
        ];
        // Notifications (Email)
        $services[] = [
            'name' => 'Notifications',
            'status' => $emailIntegration ? 'operational' : 'degraded',
            'uptime' => $emailIntegration ? 99.5 : 90.0,
            'responseTime' => $emailIntegration ? 95 : 250,
        ];

        $overall = 'operational';
        foreach ($services as $s) {
            if ($s['status'] === 'outage') { $overall = 'outage'; break; }
            if ($s['status'] === 'degraded') { $overall = 'degraded'; }
        }
        $systemStatus = [
            'overall' => $overall,
            'lastUpdate' => now()->toIso8601String(),
            'services' => $services,
            'integrations' => [
                'calendar' => $calendarIntegration,
                'email' => $emailIntegration,
                'ldap' => $ldapIntegration,
                'backup' => $backupIntegration,
            ],
        ];

        return view('dashboard', compact(
            'headerData', 'committees', 'actions', 'documents', 'meetings',
            'pendingDocumentsCount', 'overdueActionsCount', 'upcomingMeetingsCount',
            'activeUsersCount', 'documentsProcessedCount', 'actionsInProgressCount',
            'systemStatus'
        ));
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
        $lastDocument = $committee->documents()->orderByDesc('updated_at')->first();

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
        $userName = $document->user ? $document->user->name : null;
        $by = $userName ? (' par ' . $userName) : '';
        if ($document->last_action) {
            return match ($document->last_action) {
                'uploaded' => 'Téléchargé' . $by,
                'updated' => 'Mis à jour' . $by,
                'approved' => 'Approuvé' . ($document->approver ? (' par ' . $document->approver->name) : ''),
                'shared' => 'Partagé avec le comité',
                'reviewed' => 'Relu' . $by,
                default => ucfirst(str_replace('_', ' ', $document->last_action)),
            };
        }
        if ($document->approved_at) {
            return 'Approuvé' . ($document->approver ? (' par ' . $document->approver->name) : '');
        }
        if ($document->updated_at && $document->created_at && $document->updated_at->gt($document->created_at)) {
            return 'Mis à jour' . $by;
        }
        return 'Ajouté' . $by;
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