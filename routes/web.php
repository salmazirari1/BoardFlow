<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\DocumentUploadController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ActionItemController;
use App\Http\Controllers\MeetingParticipantController;
use App\Http\Controllers\MeetingDocumentController;
use App\Http\Controllers\HomeController;

use Illuminate\Http\Request;

// Routes pour la page d'accueil professionnelle
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('homepage');
// Route::get('/solutions', [HomeController::class, 'solutions'])->name('solutions');
// Route::get('/ressources', [HomeController::class, 'ressources'])->name('ressources');
// Route::get('/about', [HomeController::class, 'about'])->name('about');
// Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/demo', [HomeController::class, 'demo'])->name('demo');

// Route pour l'authentification avancée
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('enhanced-login');
})->name('login');

// Route de test temporaire pour diagnostiquer le téléchargement
Route::get('/test-download/{filePath}', function($filePath) {
    return response()->json([
        'message' => 'Route de test fonctionne',
        'file_path' => $filePath,
        'decoded_path' => urldecode($filePath),
        'full_path' => storage_path('app/public/' . urldecode($filePath)),
        'file_exists' => file_exists(storage_path('app/public/' . urldecode($filePath)))
    ]);
});

// Route de téléchargement temporairement sans authentification pour tester
Route::get('/action-items/download/{filePath}', [ActionItemController::class, 'downloadAttachment'])->name('action-items.download-attachment');

// Routes d'authentification améliorée
Route::get('/enhanced-login', [App\Http\Controllers\Auth\RoleSelectionController::class, 'showEnhancedLogin'])->name('enhanced-login');

// Routes API d'authentification (sans middleware auth)
Route::prefix('api/auth')->group(function () {
    Route::post('/sso', [App\Http\Controllers\Auth\RoleSelectionController::class, 'ssoAuth'])->name('api.auth.sso');
    Route::post('/credentials', [App\Http\Controllers\Auth\RoleSelectionController::class, 'credentialsAuth'])->name('api.auth.credentials');
    Route::post('/mfa-verify', [App\Http\Controllers\Auth\RoleSelectionController::class, 'verifyMFA'])->name('api.auth.mfa-verify');
    Route::post('/mfa-resend', [App\Http\Controllers\Auth\RoleSelectionController::class, 'resendMFA'])->name('api.auth.mfa-resend');
    Route::get('/committee-stats', [App\Http\Controllers\Auth\RoleSelectionController::class, 'getCommitteeStats'])->name('api.auth.committee-stats');
    Route::post('/role-selection', [App\Http\Controllers\Auth\RoleSelectionController::class, 'selectRole'])->middleware('auth')->name('api.auth.role-selection');
    Route::post('/logout', [App\Http\Controllers\Auth\RoleSelectionController::class, 'logout'])->name('api.auth.logout');
});

// Access request routes
Route::post('/api/access-request', [App\Http\Controllers\AccessRequestController::class, 'store'])->name('api.access-request.store');
Route::post('/api/admin-registration', [App\Http\Controllers\Auth\AdminRegistrationController::class, 'register'])->name('api.admin-registration');

// Routes d'administration des demandes d'accès (admin uniquement)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/access-requests', [App\Http\Controllers\AccessRequestController::class, 'index'])->name('access-requests.index');
    Route::get('/access-requests/{accessRequest}', [App\Http\Controllers\AccessRequestController::class, 'show'])->name('access-requests.show');
    Route::post('/access-requests/{accessRequest}/process', [App\Http\Controllers\AccessRequestController::class, 'process'])->name('access-requests.process');
    Route::delete('/access-requests/{accessRequest}', [App\Http\Controllers\AccessRequestController::class, 'destroy'])->name('access-requests.destroy');
});

Route::middleware(['auth'])->group(function () {
    // Routes principales correspondant aux routes React
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/executive-dashboard', [DashboardController::class, 'index'])->name('executive-dashboard');
    Route::get('/authentication-and-role-selection', function() {
        return redirect()->route('login');
    })->name('authentication.index');
    Route::get('/meeting-management-workspace', [MeetingController::class, 'index'])->name('meeting-management.index');
    Route::get('/committee-specific-workspaces', [App\Http\Controllers\CommitteeWorkspaceController::class, 'index'])->name('committee-workspaces.index');
    Route::get('/document-management-center', [DocumentController::class, 'index'])->name('document-management.index');

    // API pour Espace Comités (données réelles)
    Route::prefix('/api/committee-workspaces')->name('api.committee-workspaces.')->group(function () {
        Route::get('/{committee}/documents', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'documents'])->name('documents');
        Route::get('/{committee}/members', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'members'])->name('members');
        Route::get('/{committee}/workflow', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'workflow'])->name('workflow');
        Route::post('/{committee}/workflow/items', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'addWorkflowItem'])->name('workflow.items.store');
        // Stats et réunions (réelles)
        Route::get('/{committee}/stats', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'stats'])->name('stats');
            Route::get('/{committee}/meetings', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'meetings'])->name('meetings.index');
        Route::get('/{committee}/upcoming-meetings', [App\Http\Controllers\CommitteeWorkspaceApiController::class, 'upcomingMeetings'])->name('meetings.upcoming');
        // endpoints additionnels utilisés par le front
        Route::post('/{committee}/members', function(\Illuminate\Http\Request $request, App\Models\Committee $committee) {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email',
                'role' => 'required|in:admin,committee_member,staff,advisor',
            ]);
            $user = App\Models\User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt(str()->random(12)),
                'role' => $data['role'],
                'assigned_committees' => array_values(array_unique([ $committee->type ])),
                'permissions' => [],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
            return response()->json(['success' => true, 'member' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->is_active ? 'active' : 'inactive'
            ]], 201);
        })->name('members.store');
        Route::get('/{committee}/recent-documents', function(App\Models\Committee $committee) {
            // Retourner les 5 documents les plus récents sans dépendre du disque pour éviter les 500
            $docs = App\Models\Document::where('committee_id', $committee->id)
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get()
                ->map(function($doc) {
                    $type = $doc->type ?: strtolower(pathinfo($doc->name, PATHINFO_EXTENSION));
                    return [
                        'id' => $doc->id,
                        'name' => $doc->name,
                        'type' => strtoupper($type ?: 'file'),
                        'size' => (int) ($doc->size ?? 0),
                        'status' => $doc->status ?? 'draft',
                        'author' => $doc->author ?? null,
                        'modified' => optional($doc->updated_at)->toISOString(),
                    ];
                })->values();
            return response()->json(['documents' => $docs]);
        })->name('documents.recent');
        Route::get('/{committee}/document-categories', function(App\Models\Committee $committee) {
            // Calcule des catégories à partir des documents réels
            $docs = App\Models\Document::where('committee_id', $committee->id)->get();
            // Si document_type est présent, on s'appuie dessus
            if ($docs->contains(fn($d) => !empty($d->document_type))) {
                $categories = [
                    ['name' => "Les dossiers des comités", 'icon' => 'FileText', 'color' => 'text-blue-600', 'count' => $docs->where('document_type','dossier_comite')->count()],
                    ['name' => 'PV', 'icon' => 'File', 'color' => 'text-blue-600', 'count' => $docs->where('document_type','pv')->count()],
                    ['name' => 'Outils de gouvernance', 'icon' => 'Shield', 'color' => 'text-green-600', 'count' => $docs->where('document_type','outil_gouvernance')->count()],
                ];
                return response()->json(['categories' => $categories]);
            }
            $name = fn($s) => strtolower($s ?? '');
            $categories = [];
            switch ($committee->type) {
                case 'governance':
                    $categories = [
                        ['name' => 'Politiques', 'icon' => 'BookOpen', 'color' => 'text-green-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'politique') || str_contains($name($d->name), 'sécurité'))->count()],
                        ['name' => 'Procédures', 'icon' => 'List', 'color' => 'text-blue-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'procédure') || str_contains($name($d->name), 'contrôle'))->count()],
                        ['name' => 'Workflows', 'icon' => 'GitBranch', 'color' => 'text-purple-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'workflow') || str_contains($name($d->name), 'processus'))->count()],
                        ['name' => 'Communications', 'icon' => 'MessageSquare', 'color' => 'text-amber-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'communication') || str_contains($name($d->name), 'diffusion'))->count()],
                    ];
                    break;
                case 'strategic':
                    $categories = [
                        ['name' => 'Plans stratégiques', 'icon' => 'Target', 'color' => 'text-purple-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'plan') || str_contains($name($d->name), 'stratégique'))->count()],
                        ['name' => 'Timelines', 'icon' => 'Calendar', 'color' => 'text-blue-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'timeline') || str_contains($name($d->name), 'calendrier'))->count()],
                        ['name' => 'Objectifs', 'icon' => 'Flag', 'color' => 'text-green-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'objectif') || str_contains($name($d->name), 'cible'))->count()],
                        ['name' => 'Analyses', 'icon' => 'BarChart3', 'color' => 'text-amber-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'analyse') || str_contains($name($d->name), 'étude'))->count()],
                    ];
                    break;
                case 'board':
                    $categories = [
                        ['name' => 'Résumés exécutifs', 'icon' => 'FileCheck', 'color' => 'text-amber-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'résumé') || str_contains($name($d->name), 'exécutif'))->count()],
                        ['name' => 'Décisions', 'icon' => 'Gavel', 'color' => 'text-blue-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'décision') || str_contains($name($d->name), 'conseil'))->count()],
                        ['name' => 'Résolutions', 'icon' => 'CheckCircle', 'color' => 'text-green-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'résolution') || str_contains($name($d->name), 'administration'))->count()],
                        ['name' => 'Gouvernance', 'icon' => 'Crown', 'color' => 'text-purple-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'gouvernance') || str_contains($name($d->name), 'directive'))->count()],
                    ];
                    break;
                default:
                    $categories = [
                        ['name' => "Les dossiers des comités", 'icon' => 'FileText', 'color' => 'text-blue-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'rapport') || str_contains($name($d->name), 'dossier') || str_contains($name($d->name), 'audit'))->count()],
                        ['name' => 'PV', 'icon' => 'File', 'color' => 'text-blue-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'pv') || str_contains($name($d->name), 'procès') || str_contains($name($d->name), 'proces') || str_contains($name($d->name), 'verbaux'))->count()],
                        ['name' => 'Outils de gouvernance', 'icon' => 'Shield', 'color' => 'text-green-600', 'count' => $docs->filter(fn($d)=> str_contains($name($d->name), 'réglementaire') || str_contains($name($d->name), 'reglementaire') || str_contains($name($d->name), 'conformité') || str_contains($name($d->name), 'conformite') || str_contains($name($d->name), 'charte') || str_contains($name($d->name), 'procédure') || str_contains($name($d->name), 'procedure'))->count()],
                    ];
            }
            return response()->json(['categories' => $categories]);
        })->name('documents.categories');
        Route::get('/{committee}/workflow/items', function(App\Models\Committee $committee) {
            $items = App\Models\ActionItem::with('assignee')
                ->where('committee_id', $committee->id)
                ->orderBy('due_date')
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'title' => $item->title,
                        'assignee' => optional($item->assignee)->name,
                        'priority' => match($item->priority){ 'critique'=>'high','élevée'=>'high','moyenne'=>'medium','faible'=>'low', default=>'medium' },
                        'dueDate' => optional($item->due_date)->toDateString(),
                        'status' => match($item->status){ 'terminé'=>'completed','en_cours'=>'in_progress', default=>'pending' },
                        'stage' => $item->workflow_stage,
                    ];
                })->values();
            return response()->json(['items' => $items]);
        })->name('workflow.items.index');
    });
    Route::get('/action-item-tracking-system', [ActionItemController::class, 'index'])->name('action-item-tracking.index');
    
    // Route principale pour les espaces comités (comme React) - déjà définie ci-dessus
    // Route::get('/committee-workspaces', [App\Http\Controllers\CommitteeWorkspaceController::class, 'index'])->name('committee-workspaces.index');
    // Redirection de /committees vers les espaces comités
    Route::get('/committees', function() {
        return redirect()->route('committee-workspaces.index');
    })->name('committees.index');
    // Routes pour la gestion des comités (admin uniquement)
    Route::resource('committees', CommitteeController::class)->except(['index', 'show']);
    // Ancienne page de détail supprimée - remplacée par /committee-workspaces
    Route::get('/committees/json', [CommitteeController::class, 'indexJson'])->name('committees.json');
    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
    Route::get('/meetings/debug', [MeetingController::class, 'debug'])->name('meetings.debug');
    Route::get('/meetings/create', [MeetingController::class, 'create'])->name('meetings.create');
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');
    Route::get('/meetings/{meeting}', [MeetingController::class, 'show'])->name('meetings.show');
    Route::get('/meetings/{meeting}/view', [MeetingController::class, 'showPage'])->name('meetings.view');
    // Page de préparation de réunion (utilisée par le dashboard)
    Route::get('/meetings/{meeting}/prepare', [MeetingController::class, 'agenda'])->name('meetings.prepare');
Route::get('/meetings/{meeting}/edit', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->name('meetings.update');
    Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    
    // Routes AJAX pour les actions depuis la page réunions
    Route::post('/meetings/actions/store-ajax', [MeetingController::class, 'storeActionAjax'])->name('meetings.actions.store-ajax');
    Route::put('/meetings/actions/{actionId}/update-ajax', [MeetingController::class, 'updateActionAjax'])->name('meetings.actions.update-ajax');
    Route::delete('/meetings/actions/{actionId}/delete-ajax', [MeetingController::class, 'deleteActionAjax'])->name('meetings.actions.delete-ajax');
    Route::post('/meetings/{meeting}/send-invitations', [MeetingController::class, 'sendInvitations'])->name('meetings.send-invitations');
    Route::post('/meetings/{meeting}/duplicate', [MeetingController::class, 'duplicate'])->name('meetings.duplicate');

    // Agenda builder routes
    Route::get('/meetings/{meeting}/agenda-items', [MeetingController::class, 'getAgendaItems'])->name('meetings.agenda-items.index');
    Route::post('/meetings/{meeting}/agenda-items', [MeetingController::class, 'saveAgendaItems'])->name('meetings.agenda-items.save');
    Route::get('/meetings/{meeting}/agenda/export', [MeetingController::class, 'exportAgendaPdf'])->name('meetings.agenda.export');
    Route::post('/meetings/{meeting}/agenda/share', [MeetingController::class, 'shareAgenda'])->name('meetings.agenda.share');

// Routes pour les changements de statut
Route::patch('/meetings/{meeting}/participants/{participant}/status', [MeetingParticipantController::class, 'updateStatus'])->name('meetings.participants.update-status');
Route::patch('/meetings/{meeting}/documents/{document}/status', [MeetingDocumentController::class, 'updateStatus'])->name('meetings.documents.update-status');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/committees-json', [DocumentController::class, 'getCommitteesJson'])->name('documents.committees-json');
    // Endpoint léger pour mapping type -> id
    Route::get('/api/committees/ids-by-type', [CommitteeController::class, 'idsByType'])->name('api.committees.ids-by-type');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::post('/documents/{document}/share', [DocumentController::class, 'share'])->name('documents.share');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    // API simple pour permissions d'un document
    Route::get('/api/documents/{document}/permissions', [DocumentController::class, 'permissions'])->name('documents.permissions');
    // Utiliser un paramètre ID simple pour éviter la résolution implicite et renvoyer 404 proprement
    Route::post('/documents/{documentId}/approve', [DocumentController::class, 'approve'])->name('documents.approve');
    Route::post('/documents/{documentId}/reject', [DocumentController::class, 'reject'])->name('documents.reject');
    // Action Items routes
    Route::resource('action-items', ActionItemController::class);
Route::post('/action-items/{actionItem}/update-status', [ActionItemController::class, 'updateStatus'])->name('action-items.update-status');
Route::post('/action-items/{actionItem}/update-progress', [ActionItemController::class, 'updateProgress'])->name('action-items.update-progress');
Route::post('/action-items/{actionItem}/update-assignee', [ActionItemController::class, 'updateAssignee'])->name('action-items.update-assignee');
Route::post('/action-items/{actionItem}/add-comment', [ActionItemController::class, 'addComment'])->name('action-items.add-comment');
Route::post('/action-items/{actionItem}/attachments', [ActionItemController::class, 'uploadAttachments'])->name('action-items.upload-attachments');
Route::put('/action-items/{actionItem}/comments/{commentId}', [ActionItemController::class, 'updateComment'])->name('action-items.update-comment');
Route::delete('/action-items/{actionItem}/comments/{commentId}', [ActionItemController::class, 'deleteComment'])->name('action-items.delete-comment');
Route::post('/action-items/bulk-update', [ActionItemController::class, 'bulkUpdate'])->name('action-items.bulk-update');
Route::get('/action-items/get-stats', [ActionItemController::class, 'getStats'])->name('action-items.get-stats');
Route::get('/action-items/{actionItem}/detail-panel', [ActionItemController::class, 'detailPanel'])->name('action-items.detail-panel');
// Dedicated AJAX delete route returning JSON
Route::delete('/action-items/{id}/delete-ajax', [ActionItemController::class, 'destroyAjax'])->name('action-items.destroy-ajax');

    
    // Routes de profil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Routes pour les notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/mark-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::post('/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::get('/counts', [App\Http\Controllers\NotificationController::class, 'counts'])->name('notifications.counts');
        Route::post('/create', [App\Http\Controllers\NotificationController::class, 'create'])->name('notifications.create');
    });
    
    Route::get('/notifications/page', function () {
        return view('notifications.index');
    })->name('notifications.page');
    
    Route::post('/user/change-role', function () {
        // Logique pour changer le rôle utilisateur
        return response()->json(['success' => true]);
    })->name('user.change-role');
    
    Route::post('/committee/select', function (\Illuminate\Http\Request $request) {
        $value = $request->input('committee_id');
        // Accept either type slug (audit, governance, strategic, board) or numeric id
        $type = null;
        if (is_numeric($value)) {
            $committee = \App\Models\Committee::find((int)$value);
            $type = $committee?->type;
        } else {
            $type = (string) $value;
        }
        if (!$type) {
            return response()->json(['success' => false, 'message' => 'Invalid committee'], 422);
        }
        session(['selected_committee' => $type]);
        return response()->json(['success' => true, 'committee' => $type]);
    })->name('committee.select');
    
    // API dossiers (folders)
    Route::get('/folders', [FolderController::class, 'index'])->name('folders.index');
    Route::post('/folders', [FolderController::class, 'store'])->name('folders.store');
    Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');
    Route::get('/folders/document-counts', [FolderController::class, 'documentCounts'])->name('folders.documentCounts');
    
    // API upload documents
    Route::post('/documents/upload', [DocumentUploadController::class, 'store'])->name('documents.upload');

    // Routes pour les participants des réunions
    Route::prefix('meetings/{meeting}')->group(function () {
        Route::get('/participants', [MeetingParticipantController::class, 'index'])->name('meetings.participants.index');
        Route::post('/participants', [MeetingParticipantController::class, 'store'])->name('meetings.participants.store');
        Route::put('/participants/{participant}', [MeetingParticipantController::class, 'update'])->name('meetings.participants.update');
        Route::delete('/participants/{participant}', [MeetingParticipantController::class, 'destroy'])->name('meetings.participants.destroy');
        Route::patch('/participants/{participant}/status', [MeetingParticipantController::class, 'updateStatus'])->name('meetings.participants.update-status');
        
        // Routes pour les documents des réunions
        Route::get('/documents', [MeetingDocumentController::class, 'index'])->name('meetings.documents.index');
        Route::post('/documents', [MeetingDocumentController::class, 'store'])->name('meetings.documents.store');
        Route::patch('/documents/{document}/status', [MeetingDocumentController::class, 'updateStatus'])->name('meetings.documents.update-status');

        Route::get('/documents/{document}', [MeetingDocumentController::class, 'show'])->name('meetings.documents.show');
        Route::put('/documents/{document}', [MeetingDocumentController::class, 'update'])->name('meetings.documents.update');
        Route::delete('/documents/{document}', [MeetingDocumentController::class, 'destroy'])->name('meetings.documents.destroy');
        Route::get('/documents/{document}/download', [MeetingDocumentController::class, 'download'])->name('meetings.documents.download');
    });

    // Routes pour les invitations aux réunions
    Route::get('/meetings/invitations/{token}/accept', [App\Http\Controllers\MeetingInvitationController::class, 'accept'])->name('meetings.invitations.accept');
    Route::get('/meetings/invitations/{token}/decline', [App\Http\Controllers\MeetingInvitationController::class, 'decline'])->name('meetings.invitations.decline');
});

require __DIR__.'/auth.php';

// Override default Breeze login to use enhanced login page
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('enhanced-login');
})->name('login');

// Routes SSO
Route::get('/auth/{provider}/redirect', [App\Http\Controllers\Auth\SSOController::class, 'redirect'])->name('sso.redirect');
Route::get('/auth/{provider}/callback', [App\Http\Controllers\Auth\SSOController::class, 'callback'])->name('sso.callback');
Route::post('/auth/sso/logout', [App\Http\Controllers\Auth\SSOController::class, 'logout'])->name('sso.logout');