<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;

class SSOController extends Controller
{
    /**
     * Rediriger vers le fournisseur SSO
     */
    public function redirect($provider)
    {
        if (!in_array($provider, ['google', 'microsoft'])) {
            return redirect()->back()->with('error', 'Fournisseur SSO non supporté.');
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Gérer le callback SSO
     */
    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
            
            // Chercher l'utilisateur par email
            $user = User::where('email', $socialUser->getEmail())->first();
            
            if (!$user) {
                // Créer un nouvel utilisateur
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'password' => Hash::make(Str::random(16)), // Mot de passe aléatoire
                    'role' => 'committee_member', // Rôle par défaut
                    'assigned_committees' => ['audit', 'governance'],
                    'permissions' => [
                        'assigned_committees',
                        'document_access',
                        'meeting_participation'
                    ],
                    'is_active' => true,
                ]);
                
                Log::info('Nouvel utilisateur créé via SSO', [
                    'provider' => $provider,
                    'email' => $socialUser->getEmail(),
                    'user_id' => $user->id
                ]);
            }
            
            // Connecter l'utilisateur
            Auth::login($user);
            
            // Stocker les informations de session
            session([
                'auth_provider' => $provider,
                'sso_user_id' => $socialUser->getId(),
                'sso_user_name' => $socialUser->getName(),
                'sso_user_email' => $socialUser->getEmail()
            ]);
            
            Log::info('Connexion SSO réussie', [
                'provider' => $provider,
                'user_id' => $user->id,
                'email' => $user->email
            ]);
            
            // Rediriger vers la sélection de rôle
            return redirect()->route('enhanced-login')->with('sso_success', true);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'authentification SSO', [
                'provider' => $provider,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('enhanced-login')->with('error', 'Erreur lors de l\'authentification SSO. Veuillez réessayer.');
        }
    }

    /**
     * Déconnexion SSO
     */
    public function logout()
    {
        Auth::logout();
        session()->forget(['auth_provider', 'sso_user_id', 'sso_user_name', 'sso_user_email']);
        
        return redirect()->route('enhanced-login')->with('success', 'Déconnexion réussie.');
    }
}
