<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'assigned_committees',
        'permissions',
        'mfa_enabled',
        'mfa_secret',
        'temp_mfa_code',
        'session_preferences',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'mfa_secret',
        'temp_mfa_code',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'assigned_committees' => 'array',
            'permissions' => 'array',
            'trusted_devices' => 'array',
            'session_preferences' => 'array',
            'mfa_enabled' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'last_mfa_verification' => 'datetime',
            'locked_until' => 'datetime',
        ];
    }

    /**
     * Constantes pour les rôles
     */
    const ROLE_ADMIN = 'admin';
    const ROLE_MEMBER = 'committee_member'; // Changé de 'member' à 'committee_member'
    const ROLE_STAFF = 'staff';
    const ROLE_ADVISOR = 'advisor'; // Ajouté pour correspondre à React

    /**
     * Constantes pour les comités
     */
    const COMMITTEE_AUDIT = 'audit';
    const COMMITTEE_GOVERNANCE = 'governance';
    const COMMITTEE_STRATEGIC = 'strategic';
    const COMMITTEE_BOARD = 'board';

    /**
     * Vérifier si l'utilisateur a un rôle spécifique
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Vérifier si l'utilisateur est administrateur
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Vérifier si l'utilisateur est membre
     */
    public function isMember(): bool
    {
        return $this->role === self::ROLE_MEMBER;
    }

    /**
     * Vérifier si l'utilisateur est staff
     */
    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    /**
     * Vérifier si l'utilisateur est conseiller
     */
    public function isAdvisor(): bool
    {
        return $this->role === self::ROLE_ADVISOR;
    }

    /**
     * Vérifier si l'utilisateur a accès à un comité
     */
    public function hasCommitteeAccess(string $committee): bool
    {
        if ($this->isAdmin()) {
            return true; // Admin a accès à tout
        }
        
        return in_array($committee, $this->assigned_committees ?? []);
    }

    /**
     * Vérifier si l'utilisateur a une permission spécifique
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true; // Admin a toutes les permissions
        }

        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Obtenir les permissions par défaut selon le rôle
     */
    public function getDefaultPermissions(): array
    {
        return match($this->role) {
            self::ROLE_ADMIN => [
                'all_committees',
                'user_management', 
                'system_settings',
                'audit_trails',
                'document_full_access',
                'meeting_full_access'
            ],
            self::ROLE_MEMBER => [
                'assigned_committees',
                'document_access',
                'meeting_participation'
            ],
            self::ROLE_STAFF => [
                'document_management',
                'meeting_preparation',
                'scheduling'
            ],
            self::ROLE_ADVISOR => [
                'consultation_access',
                'specific_documents'
            ],
            default => []
        };
    }

    /**
     * Obtenir les comités par défaut selon le rôle
     */
    public function getDefaultCommittees(): array
    {
        return match($this->role) {
            self::ROLE_ADMIN => [
                self::COMMITTEE_AUDIT,
                self::COMMITTEE_GOVERNANCE,
                self::COMMITTEE_STRATEGIC,
                self::COMMITTEE_BOARD
            ],
            self::ROLE_MEMBER => [
                self::COMMITTEE_AUDIT,
                self::COMMITTEE_GOVERNANCE
            ],
            self::ROLE_STAFF => [
                self::COMMITTEE_AUDIT,
                self::COMMITTEE_GOVERNANCE,
                self::COMMITTEE_STRATEGIC
            ],
            self::ROLE_ADVISOR => [
                self::COMMITTEE_AUDIT
            ],
            default => []
        };
    }

    /**
     * Vérifier si le compte est verrouillé
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * Incrémenter les tentatives de connexion échouées
     */
    public function incrementFailedAttempts(): void
    {
        $this->increment('failed_login_attempts');
        
        // Verrouiller le compte après 5 tentatives
        if ($this->failed_login_attempts >= 5) {
            $this->locked_until = now()->addMinutes(30);
            $this->save();
        }
    }

    /**
     * Réinitialiser les tentatives de connexion
     */
    public function resetFailedAttempts(): void
    {
        $this->failed_login_attempts = 0;
        $this->locked_until = null;
        $this->save();
    }

    /**
     * Mettre à jour les informations de dernière connexion
     */
    public function updateLastLogin(string $ip): void
    {
        $this->last_login_at = now();
        $this->last_login_ip = $ip;
        $this->resetFailedAttempts();
    }
}
