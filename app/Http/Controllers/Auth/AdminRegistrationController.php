<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\MFACodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminRegistrationController extends Controller
{
    /**
     * Handle admin registration
     */
    public function register(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'activation_code' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Check activation code (you can customize this)
            $validActivationCode = 'ANEP_ADMIN_2024'; // In production, this should be stored securely
            
            if ($request->activation_code !== $validActivationCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Code d\'activation invalide'
                ], 400);
            }

            // Check if admin already exists
            $existingAdmin = User::where('role', 'admin')->first();
            if ($existingAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Un administrateur existe déjà. Contactez l\'administrateur existant pour créer de nouveaux comptes.'
                ], 400);
            }

            // Create admin user
            $mfaSecret = $this->generateMFASecret();
            $tempMFACode = $this->generateTempMFACode(); // Code temporaire pour les tests
            
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
                'mfa_enabled' => true,
                'mfa_secret' => $mfaSecret,
                'permissions' => [
                    'users' => ['create', 'read', 'update', 'delete'],
                    'committees' => ['create', 'read', 'update', 'delete'],
                    'documents' => ['create', 'read', 'update', 'delete'],
                    'meetings' => ['create', 'read', 'update', 'delete'],
                    'actions' => ['create', 'read', 'update', 'delete'],
                    'reports' => ['create', 'read', 'update', 'delete'],
                    'audit' => ['read'],
                    'settings' => ['read', 'update']
                ],
                'committee_access' => ['audit', 'governance', 'strategic', 'board'],
                'is_active' => true,
                'last_login_at' => null,
                'login_attempts' => 0,
                'locked_until' => null
            ]);

            // Send MFA code via email
            try {
                $qrCodeUrl = $this->generateQRCodeURL($request->email, $mfaSecret);
                Mail::to($request->email)->send(new MFACodeMail($tempMFACode, $request->name, $qrCodeUrl, $mfaSecret));
                
                Log::info('MFA code email sent', [
                    'user_id' => $user->id,
                    'email' => $request->email,
                    'mfa_code_sent' => true
                ]);
            } catch (\Exception $emailError) {
                Log::error('Failed to send MFA code email', [
                    'user_id' => $user->id,
                    'email' => $request->email,
                    'error' => $emailError->getMessage()
                ]);
            }

            // Log the admin creation
            Log::info('Admin user created', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'mfa_secret' => $mfaSecret,
                'temp_mfa_code' => $tempMFACode
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Compte administrateur créé avec succès. Un email contenant votre code de vérification MFA a été envoyé à votre adresse email.',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role
                ],
                'mfa_info' => [
                    'secret' => $mfaSecret,
                    'temp_code' => $tempMFACode,
                    'qr_code_url' => $this->generateQRCodeURL($request->email, $mfaSecret)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Admin registration error', [
                'error' => $e->getMessage(),
                'email' => $request->email ?? 'unknown',
                'ip_address' => $request->ip()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du compte administrateur'
            ], 500);
        }
    }

    /**
     * Generate MFA secret for admin
     */
    private function generateMFASecret()
    {
        // Generate a random 32-character base32 string
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $secret;
    }

    /**
     * Generate a temporary MFA code for testing
     */
    private function generateTempMFACode()
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a QR code URL for MFA setup
     */
    private function generateQRCodeURL($email, $secret)
    {
        $issuer = config('app.name');
        $label = $email;
        $otpauthUrl = "otpauth://totp/{$issuer}:{$label}?secret={$secret}&issuer={$issuer}";
        return $otpauthUrl;
    }
} 