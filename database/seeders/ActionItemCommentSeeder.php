<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ActionItem;
use App\Models\User;
use App\Models\ActionItemComment;

class ActionItemCommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actionItems = ActionItem::all();
        $users = User::all();

        if ($actionItems->isEmpty()) {
            $this->command->warn('Aucune action trouvée. Exécutez d\'abord ActionItemSeeder.');
            return;
        }

        if ($users->isEmpty()) {
            $this->command->warn('Aucun utilisateur trouvé. Créez d\'abord des utilisateurs.');
            return;
        }

        $comments = [
            'Les nouvelles procédures ont été validées par l\'équipe juridique.',
            'Besoin de clarification sur les accès externes.',
            'Formation planifiée pour la semaine prochaine.',
            'Audit en cours de finalisation.',
            'Documentation mise à jour avec les nouvelles réglementations.',
            'Réunion de suivi prévue pour le 15 du mois prochain.',
            'Budget approuvé pour l\'implémentation.',
            'Tests de sécurité en cours.',
            'Validation par la direction en attente.',
            'Intégration avec le système existant terminée.'
        ];

        foreach ($actionItems as $actionItem) {
            // Ajouter 1 à 3 commentaires par action
            $commentCount = rand(1, 3);
            
            for ($i = 0; $i < $commentCount; $i++) {
                ActionItemComment::create([
                    'action_item_id' => $actionItem->id,
                    'user_id' => $users->random()->id,
                    'content' => $comments[array_rand($comments)],
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30))
                ]);
            }
        }

        $this->command->info('Commentaires d\'actions créés avec succès !');
    }
} 