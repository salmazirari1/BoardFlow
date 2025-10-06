<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\MFAService;
use App\Services\CommitteeStatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\MFACodeMail;

class RoleSelectionController extends Controller
{
    protected $mfaService;
    protected $committeeStatsService;

    public function __construct(MFAService $mfaService, CommitteeStatsService $committeeStatsService)
    {
        $this->mfaService = $mfaService;
        $this->committeeStatsService = $committeeStatsService;
    }

    /**
     * Affiche la page de connexion améliorée
     */
    public function showEnhancedLogin()
    {
        // Rediriger si déjà connecté
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }
        
        return view('auth.enhanced-login');
    }

    /**
     * Gérer la sélection de rôle après authentification
     */
    public function selectRole(Request $request)
    {
        $request->validate([
            'role' => 'required|in:admin,committee_member,staff,advisor',
            'committees' => 'required|array|min:1',
            'committees.*' => 'in:audit,governance,strategic,board',
            'permissions' => 'required|array'
        ]);

        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non authentifié'
            ], 401);
        }

        try {
            // Vérifier que l'utilisateur a le droit d'utiliser ce rôle
            $allowedRole = $this->validateUserRole($user, $request->role);
            
            if (!$allowedRole) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rôle non autorisé pour cet utilisateur'
                ], 403);
            }

            // Mettre à jour les informations de rôle et comités
            $user->role = $request->role;
            $user->assigned_committees = $request->committees;
            $user->permissions = $this->getValidatedPermissions($request->role, $request->permissions);
            $user->session_preferences = [
                'last_role_selection' => now()->toISOString(),
                'selected_committees' => $request->committees,
                'auth_method' => $request->input('authMethod', 'credentials')
            ];
            $user->save();

            // Mettre à jour les informations de connexion
            $user->updateLastLogin($request->ip());
            $user->save();

            // Stocker les informations de session
            Session::put('user_role', $request->role);
            Session::put('user_committees', $request->committees);
            Session::put('user_permissions', $user->permissions);

            // Log de l'activité
            Log::info('Role selection completed', [
                'user_id' => $user->id,
                'role' => $request->role,
                'committees' => $request->committees,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rôle configuré avec succès',
                'redirect_url' => $this->getRedirectUrl($request->role)
            ]);

        } catch (\Exception $e) {
            Log::error('Role selection failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la configuration du rôle'
            ], 500);
        }
    }

    /**
     * Authentification SSO simulée
     */
    public function ssoAuth(Request $request)
    {
        $request->validate([
            'provider' => 'required|in:microsoft,google'
        ]);

        // Dans un vrai système, ici on ferait l'authentification SSO
        // Pour la démo, on simule avec un utilisateur admin
        
        $user = User::where('email', 'admin@anep.ma')->first();
        
        if (!$user) {
            // Créer un utilisateur admin par défaut si il n'existe pas
            $user = User::create([
                'name' => 'Administrateur ANEP',
                'email' => 'admin@anep.ma',
                'password' => bcrypt('Admin123!'),
                'role' => User::ROLE_ADMIN,
                'assigned_committees' => [
                    User::COMMITTEE_AUDIT,
                    User::COMMITTEE_GOVERNANCE,
                    User::COMMITTEE_STRATEGIC,
                    User::COMMITTEE_BOARD
                ],
                'permissions' => $user ? $user->getDefaultPermissions() : [],
                'mfa_enabled' => true,
                'is_active' => true
            ]);
        }

        Auth::login($user);

        return response()->json([
            'success' => true,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'authMethod' => 'sso',
                'provider' => $request->provider
            ]
        ]);
    }

    /**
     * Authentification par identifiants
     */
    public function credentialsAuth(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Log email reçu
        Log::debug('Tentative de login', [
            'email_recu' => $request->email,
        ]);

        $user = User::where('email', $request->email)->first();

        Log::debug('Utilisateur trouvé', [
            'user_id' => $user ? $user->id : null,
            'email' => $request->email,
        ]);

        if (!$user) {
            Log::warning('Login échoué: utilisateur non trouvé', [
                'email' => $request->email,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        // Vérifier si le compte est verrouillé
        if ($user->isLocked()) {
            Log::warning('Login échoué: compte verrouillé', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Compte temporairement verrouillé. Réessayez plus tard.'
            ], 423);
        }

        // Vérifier les identifiants
        $passwordOk = Hash::check($request->password, $user->password);
        Log::debug('Vérification mot de passe', [
            'user_id' => $user->id,
            'result' => $passwordOk ? 'ok' : 'fail',
        ]);
        if (!$passwordOk) {
            $user->incrementFailedAttempts();
            Log::warning('Login échoué: mauvais mot de passe', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Identifiants incorrects',
                'attempts_remaining' => max(0, 5 - $user->failed_login_attempts)
            ], 401);
        }

        // Authentification réussie - préparer pour MFA si activé
        if ($user->mfa_enabled) {
            // Stocker temporairement l'ID utilisateur en session pour MFA
            Session::put('mfa_user_id', $user->id);
            
            // Envoyer immédiatement un code MFA par email (même logique que "renvoyer")
            try {
                if ($user->mfa_secret) {
                    $tempCode = $this->mfaService->generateTemporaryCode($user->mfa_secret);
                    // Optionnel: stocker le code courant (diagnostic/UX)
                    $user->temp_mfa_code = $tempCode;
                    $user->save();
                    
                    Mail::to($user->email)->send(new MFACodeMail($tempCode, $user->name));
                    Log::info('MFA TOTP code sent via email (initial login)', [
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'code' => $tempCode,
                        'time_remaining' => $this->mfaService->getTimeRemaining()
                    ]);
                } else {
                    Log::warning('MFA enabled but secret missing on initial login', [
                        'user_id' => $user->id,
                        'email' => $user->email,
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send initial MFA email', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage()
                ]);
            }
            
            return response()->json([
                'success' => true,
                'requires_mfa' => true,
                'message' => 'Code MFA requis'
            ]);
        }

        // Connexion directe si pas de MFA
        Auth::login($user);
        $user->updateLastLogin($request->ip());

        return response()->json([
            'success' => true,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'authMethod' => 'credentials'
            ]
        ]);
    }

    /**
     * Vérification MFA
     */
    public function verifyMFA(Request $request)
    {
        $request->validate([
            'mfa_code' => 'required|string|size:6'
        ]);

        $userId = Session::get('mfa_user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Session MFA expirée'
            ], 400);
        }

        $user = User::find($userId);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        // Vérifier si l'utilisateur a une clé secrète MFA
        if (!$user->mfa_secret) {
            return response()->json([
                'success' => false,
                'message' => 'Configuration MFA manquante'
            ], 400);
        }

        // Vérifier le code TOTP avec une fenêtre de tolérance de 2 périodes (60 secondes)
        $isValid = $this->mfaService->verifyCodeWithWindow($user->mfa_secret, $request->mfa_code, 2);
        
        Log::info('MFA verification attempt', [
            'user_id' => $user->id,
            'email' => $user->email,
            'provided_code' => $request->mfa_code,
            'is_valid' => $isValid,
            'time_remaining' => $this->mfaService->getTimeRemaining()
        ]);
        
        if (!$isValid) {
            return response()->json([
                'success' => false,
                'message' => 'Code MFA incorrect ou expiré'
            ], 401);
        }

        // MFA réussi
        Session::forget('mfa_user_id');
        Auth::login($user);
        $user->update([
            'last_mfa_verification' => now()
        ]);
        $user->updateLastLogin($request->ip());

        return response()->json([
            'success' => true,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'authMethod' => 'credentials'
            ]
        ]);
    }
    /**
     * Renvoyer le code MFA par email
     */
    public function resendMFA(Request $request)
    {
        $userId = Session::get('mfa_user_id');
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Session MFA expirée'
            ], 400);
        }
        
        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé'
            ], 404);
        }

        // Vérifier si l'utilisateur a une clé secrète MFA
        if (!$user->mfa_secret) {
            return response()->json([
                'success' => false,
                'message' => 'Configuration MFA manquante'
            ], 400);
        }
        
        // Générer un code TOTP temporaire
        $tempCode = $this->mfaService->generateTemporaryCode($user->mfa_secret);
        $user->temp_mfa_code = $tempCode;
        $user->save();
        
        // Envoyer le code par email
        try {
            \Mail::to($user->email)->send(new \App\Mail\MFACodeMail($tempCode, $user->name));
            Log::info('MFA TOTP code sent via email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'code' => $tempCode,
                'time_remaining' => $this->mfaService->getTimeRemaining()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Nouveau code MFA envoyé par email.',
                'time_remaining' => $this->mfaService->getTimeRemaining()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send MFA email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi de l\'email. Veuillez réessayer.'
            ], 500);
        }
    }

    /**
     * Obtenir les statistiques des comités
     */
    public function getCommitteeStats()
    {
        $stats = $this->committeeStatsService->getRoleSelectionStats();
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Valider que l'utilisateur peut utiliser ce rôle
     */
    private function validateUserRole(User $user, string $requestedRole): bool
    {
        // Admin peut choisir n'importe quel rôle
        if ($user->isAdmin()) {
            return true;
        }

        // Les autres utilisateurs ne peuvent utiliser que leur rôle attribué
        return $user->role === $requestedRole;
    }

    /**
     * Obtenir les permissions validées selon le rôle
     */
    private function getValidatedPermissions(string $role, array $requestedPermissions): array
    {
        $defaultPermissions = match($role) {
            User::ROLE_ADMIN => [
                'all_committees',
                'user_management', 
                'system_settings',
                'audit_trails',
                'document_full_access',
                'meeting_full_access'
            ],
            User::ROLE_MEMBER => [
                'assigned_committees',
                'document_access',
                'meeting_participation'
            ],
            User::ROLE_STAFF => [
                'document_management',
                'meeting_preparation',
                'scheduling'
            ],
            User::ROLE_ADVISOR => [
                'consultation_access',
                'specific_documents'
            ],
            default => []
        };

        // Retourner seulement les permissions valides pour ce rôle
        return array_intersect($requestedPermissions, $defaultPermissions);
    }

    /**
     * Obtenir l'URL de redirection selon le rôle
     */
    private function getRedirectUrl(string $role): string
    {
        return match($role) {
            User::ROLE_ADMIN => '/executive-dashboard',
            User::ROLE_MEMBER => '/committee-specific-workspaces',
            User::ROLE_STAFF => '/document-management-center',
            User::ROLE_ADVISOR => '/document-management-center',
            default => '/dashboard'
        };
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        if ($user) {
            Log::info('User logout', [
                'user_id' => $user->id,
                'ip' => $request->ip()
            ]);
        }

        Auth::logout();
        Session::flush();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }
}