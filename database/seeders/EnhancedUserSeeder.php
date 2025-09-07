<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EnhancedUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un administrateur
        $admin = User::updateOrCreate(
            ['email' => 'admin@anep.ma'],
            [
                'name' => 'Administrateur ANEP',
                'password' => Hash::make('Admin123!'),
                'role' => User::ROLE_ADMIN,
                'assigned_committees' => [
                    User::COMMITTEE_AUDIT,
                    User::COMMITTEE_GOVERNANCE,
                    User::COMMITTEE_STRATEGIC,
                    User::COMMITTEE_BOARD
                ],
                'permissions' => [
                    'all_committees',
                    'user_management',
                    'system_settings',
                    'audit_trails',
                    'document_full_access',
                    'meeting_full_access'
                ],
                'mfa_enabled' => true,
                'is_active' => true,
                'email_verified_at' => now()
            ]
        );

        // Créer un membre de comité
        $member = User::updateOrCreate(
            ['email' => 'membre@anep.ma'],
            [
                'name' => 'Marie Dubois',
                'password' => Hash::make('Membre123!'),
                'role' => User::ROLE_MEMBER,
                'assigned_committees' => [
                    User::COMMITTEE_AUDIT,
                    User::COMMITTEE_GOVERNANCE
                ],
                'permissions' => [
                    'assigned_committees',
                    'document_read',
                    'meeting_participation',
                    'personal_actions'
                ],
                'mfa_enabled' => false,
                'is_active' => true,
                'email_verified_at' => now()
            ]
        );

        // Créer un membre du staff
        $staff = User::updateOrCreate(
            ['email' => 'staff@anep.ma'],
            [
                'name' => 'Ahmed Benali',
                'password' => Hash::make('Staff123!'),
                'role' => User::ROLE_STAFF,
                'assigned_committees' => [
                    User::COMMITTEE_AUDIT,
                    User::COMMITTEE_GOVERNANCE,
                    User::COMMITTEE_STRATEGIC
                ],
                'permissions' => [
                    'document_management',
                    'meeting_preparation',
                    'action_tracking',
                    'operational_access'
                ],
                'mfa_enabled' => false,
                'is_active' => true,
                'email_verified_at' => now()
            ]
        );

        // Créer quelques utilisateurs supplémentaires pour les tests
        $users = [
            [
                'name' => 'Fatima Zerrouk',
                'email' => 'fatima.zerrouk@anep.ma',
                'role' => User::ROLE_MEMBER,
                'committees' => [User::COMMITTEE_STRATEGIC, User::COMMITTEE_BOARD]
            ],
            [
                'name' => 'Karim Messaoudi',
                'email' => 'karim.messaoudi@anep.ma',
                'role' => User::ROLE_STAFF,
                'committees' => [User::COMMITTEE_GOVERNANCE, User::COMMITTEE_BOARD]
            ],
            [
                'name' => 'Amina Boudiaf',
                'email' => 'amina.boudiaf@anep.ma',
                'role' => User::ROLE_MEMBER,
                'committees' => [User::COMMITTEE_AUDIT]
            ]
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('Test123!'),
                    'role' => $userData['role'],
                    'assigned_committees' => $userData['committees'],
                    'permissions' => $this->getPermissionsByRole($userData['role']),
                    'mfa_enabled' => false,
                    'is_active' => true,
                    'email_verified_at' => now()
                ]
            );
        }

        $this->command->info('Utilisateurs créés avec succès !');
        $this->command->info('Admin: admin@anep.ma / Admin123!');
        $this->command->info('Membre: membre@anep.ma / Membre123!');
        $this->command->info('Staff: staff@anep.ma / Staff123!');
        $this->command->info('Code MFA pour tous: 123456');
    }

    /**
     * Obtenir les permissions par rôle
     */
    private function getPermissionsByRole(string $role): array
    {
        return match($role) {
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
                'document_read',
                'meeting_participation',
                'personal_actions'
            ],
            User::ROLE_STAFF => [
                'document_management',
                'meeting_preparation',
                'action_tracking',
                'operational_access'
            ],
            default => []
        };
    }
}
