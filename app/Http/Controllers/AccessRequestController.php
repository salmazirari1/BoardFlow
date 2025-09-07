<?php

namespace App\Http\Controllers;

use App\Models\AccessRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AccessRequestController extends Controller
{
    /**
     * Enregistrer une nouvelle demande d'accès (API)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'position' => 'required|string|max:255',
            'committees' => 'required|array',
            'reason' => 'required|string|max:1000',
        ]);

        $accessRequest = AccessRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'position' => $validated['position'],
            'committees' => $validated['committees'],
            'reason' => $validated['reason'],
            'status' => 'pending',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Optionnel : notifier les admins ici

        return response()->json(['success' => true, 'message' => 'Demande enregistrée avec succès.']);
    }
    /**
     * Afficher la liste des demandes d'accès
     */
    public function index()
    {
        $pendingRequests = AccessRequest::pending()->latest()->get();
        $approvedRequests = AccessRequest::approved()->latest()->get();
        $rejectedRequests = AccessRequest::rejected()->latest()->get();

        return view('admin.access-requests.index', compact('pendingRequests', 'approvedRequests', 'rejectedRequests'));
    }

    /**
     * Traiter une demande d'accès
     */
    public function process(Request $request, AccessRequest $accessRequest)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'admin_notes' => 'nullable|string|max:500'
        ]);

        $accessRequest->status = $request->action === 'approve' ? 'approved' : 'rejected';
        $accessRequest->admin_notes = $request->admin_notes;
        $accessRequest->processed_at = now();
        $accessRequest->processed_by = auth()->id();
        $accessRequest->save();

        // Envoyer un email de notification
        $this->sendNotificationEmail($accessRequest);

        if ($request->action === 'approve') {
            // Créer automatiquement le compte utilisateur
            $this->createUserAccount($accessRequest);
        }

        return redirect()->back()->with('success', 'Demande traitée avec succès.');
    }

    /**
     * Créer un compte utilisateur à partir d'une demande approuvée
     */
    private function createUserAccount(AccessRequest $accessRequest)
    {
        $user = User::create([
            'name' => $accessRequest->name,
            'email' => $accessRequest->email,
            'password' => Hash::make('password123'), // Mot de passe temporaire
            'role' => 'staff', // Rôle par défaut pour les demandes d'accès
            'assigned_committees' => $accessRequest->committees,
            'permissions' => [
                'document_management',
                'meeting_preparation',
                'scheduling'
            ],
            'is_active' => true,
        ]);

        // Envoyer un email avec les identifiants
        $this->sendWelcomeEmail($user, 'password123');

        Log::info('Compte utilisateur créé automatiquement', [
            'user_id' => $user->id,
            'email' => $user->email,
            'from_request_id' => $accessRequest->id
        ]);
    }

    /**
     * Envoyer un email de notification à l'administrateur
     */
    private function sendNotificationEmail(AccessRequest $accessRequest)
    {
        try {
            // Récupérer tous les emails des admins actifs
            $adminEmails = \App\Models\User::where('role', 'admin')->where('is_active', true)->pluck('email')->toArray();
            if (empty($adminEmails)) {
                Log::warning('Aucun administrateur actif trouvé pour la notification de demande d\'accès.');
                return;
            }
            Mail::send('emails.access-request-notification', [
                'accessRequest' => $accessRequest,
                'action' => $accessRequest->status === 'approved' ? 'approuvée' : 'rejetée'
            ], function ($message) use ($adminEmails, $accessRequest) {
                $message->to($adminEmails)
                        ->subject('Demande d\'accès ' . ($accessRequest->status === 'approved' ? 'approuvée' : 'rejetée'));
            });
            Log::info('Email de notification envoyé', [
                'request_id' => $accessRequest->id,
                'status' => $accessRequest->status,
                'admin_emails' => $adminEmails
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de l\'email de notification', [
                'error' => $e->getMessage(),
                'request_id' => $accessRequest->id
            ]);
        }
    }

    /**
     * Envoyer un email de bienvenue avec les identifiants
     */
    private function sendWelcomeEmail(User $user, string $temporaryPassword)
    {
        try {
            Mail::send('emails.welcome-user', [
                'user' => $user,
                'temporaryPassword' => $temporaryPassword
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Votre compte ANEP Governance a été créé');
            });

            Log::info('Email de bienvenue envoyé', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de l\'email de bienvenue', [
                'error' => $e->getMessage(),
                'user_id' => $user->id
            ]);
        }
    }

    /**
     * Afficher les détails d'une demande
     */
    public function show(AccessRequest $accessRequest)
    {
        return view('admin.access-requests.show', compact('accessRequest'));
    }

    /**
     * Supprimer une demande
     */
    public function destroy(AccessRequest $accessRequest)
    {
        $accessRequest->delete();
        return redirect()->back()->with('success', 'Demande supprimée avec succès.');
    }
}
