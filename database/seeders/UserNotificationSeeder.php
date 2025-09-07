<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserNotification;
use App\Models\User;

class UserNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first user (or create one if none exists)
        $user = User::first();
        
        if (!$user) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        // Create sample notifications
        $notifications = [
            [
                'type' => 'document',
                'title' => 'Nouveau document ajouté',
                'message' => 'Rapport d\'audit Q4 2024 disponible pour révision',
                'priority' => 'high',
                'committee' => 'audit',
                'is_read' => false,
                'created_at' => now()->subHours(2)
            ],
            [
                'type' => 'meeting',
                'title' => 'Réunion programmée',
                'message' => 'Comité de Gouvernance - 25 juillet 2025 à 14h00',
                'priority' => 'medium',
                'committee' => 'governance',
                'is_read' => false,
                'created_at' => now()->subHours(4)
            ],
            [
                'type' => 'action',
                'title' => 'Action en retard',
                'message' => 'Révision des politiques de sécurité - Échéance dépassée',
                'priority' => 'high',
                'committee' => 'board',
                'is_read' => true,
                'created_at' => now()->subHours(6)
            ],
            [
                'type' => 'approval',
                'title' => 'Approbation requise',
                'message' => 'Budget 2025 en attente de validation',
                'priority' => 'medium',
                'committee' => 'strategic',
                'is_read' => false,
                'created_at' => now()->subHours(8)
            ],
            [
                'type' => 'system',
                'title' => 'Mise à jour système',
                'message' => 'Maintenance programmée le 22 juillet de 02h00 à 04h00',
                'priority' => 'low',
                'committee' => null,
                'is_read' => true,
                'created_at' => now()->subHours(12)
            ],
            [
                'type' => 'document',
                'title' => 'Document partagé',
                'message' => 'Procédures de sécurité mises à jour et partagées',
                'priority' => 'medium',
                'committee' => 'audit',
                'is_read' => false,
                'created_at' => now()->subHours(1)
            ],
            [
                'type' => 'meeting',
                'title' => 'Rappel de réunion',
                'message' => 'Réunion du comité d\'audit dans 30 minutes',
                'priority' => 'high',
                'committee' => 'audit',
                'is_read' => false,
                'created_at' => now()->subMinutes(30)
            ],
            [
                'type' => 'action',
                'title' => 'Nouvelle action assignée',
                'message' => 'Vous avez été assigné à la révision du plan stratégique',
                'priority' => 'medium',
                'committee' => 'strategic',
                'is_read' => false,
                'created_at' => now()->subMinutes(15)
            ]
        ];

        foreach ($notifications as $notificationData) {
            UserNotification::create([
                'user_id' => $user->id,
                'type' => $notificationData['type'],
                'title' => $notificationData['title'],
                'message' => $notificationData['message'],
                'priority' => $notificationData['priority'],
                'committee' => $notificationData['committee'],
                'is_read' => $notificationData['is_read'],
                'created_at' => $notificationData['created_at'],
                'updated_at' => $notificationData['created_at']
            ]);
        }

        $this->command->info('Sample notifications created successfully!');
    }
}
