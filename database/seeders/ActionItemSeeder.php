<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActionItem;
use App\Models\Committee;
use App\Models\User;
use App\Models\Meeting;
use Carbon\Carbon;

class ActionItemSeeder extends Seeder
{
    public function run(): void
    {
        $committees = Committee::all();
        $users = User::all();
        $meetings = Meeting::all();

        if ($committees->isEmpty() || $users->isEmpty()) {
            $this->command->warn('ActionItemSeeder: Committees or Users not found. Please run CommitteeSeeder and create users first.');
            return;
        }

        // Test simple avec une seule action
        try {
            $actionItem = ActionItem::create([
                'title' => 'Test Action',
                'description' => 'Description de test',
                'status' => 'nouveau',
                'priority' => 'moyenne',
                'progress' => 0,
                'due_date' => Carbon::now()->addDays(10),
                'committee_id' => $committees->first()->id,
                'assigned_to' => $users->first()->id,
                'created_by' => $users->first()->id,
                'meeting_id' => $meetings->isNotEmpty() ? $meetings->first()->id : null,
            ]);

            $this->command->info('Test action created successfully with ID: ' . $actionItem->id);

            // Si le test fonctionne, créons les vraies données
            $actionItems = [
                [
                    'title' => 'Révision des politiques de sécurité informatique',
                    'description' => "Mise à jour complète des politiques de sécurité informatique suite aux nouvelles réglementations RGPD.",
                    'status' => 'en_cours',
                    'priority' => 'critique',
                    'progress' => 65,
                    'due_date' => Carbon::now()->addDays(10),
                    'committee_id' => $committees->where('name', 'like', '%audit%')->first()?->id ?? $committees->first()->id,
                    'assigned_to' => $users->first()->id,
                    'created_by' => $users->first()->id,
                    'meeting_id' => $meetings->isNotEmpty() ? $meetings->random()->id : null,
                ],
                [
                    'title' => 'Préparation budget 2026',
                    'description' => "Élaboration du budget prévisionnel 2026 avec analyse des investissements prioritaires.",
                    'status' => 'nouveau',
                    'priority' => 'élevée',
                    'progress' => 15,
                    'due_date' => Carbon::now()->addDays(20),
                    'committee_id' => $committees->where('name', 'like', '%stratégique%')->first()?->id ?? $committees->first()->id,
                    'assigned_to' => $users->count() > 1 ? $users->get(1)->id : $users->first()->id,
                    'created_by' => $users->first()->id,
                    'meeting_id' => $meetings->isNotEmpty() ? $meetings->random()->id : null,
                ],
                [
                    'title' => 'Mise en conformité RGPD - Phase 2',
                    'description' => "Finalisation de la mise en conformité RGPD avec focus sur la gestion des données personnelles.",
                    'status' => 'en_attente',
                    'priority' => 'critique',
                    'progress' => 80,
                    'due_date' => Carbon::now()->addDays(5),
                    'committee_id' => $committees->where('name', 'like', '%gouvernance%')->first()?->id ?? $committees->first()->id,
                    'assigned_to' => $users->count() > 2 ? $users->get(2)->id : $users->first()->id,
                    'created_by' => $users->first()->id,
                    'meeting_id' => $meetings->isNotEmpty() ? $meetings->random()->id : null,
                ],
                [
                    'title' => 'Optimisation processus RH',
                    'description' => "Révision complète des processus de recrutement et d'évaluation des performances.",
                    'status' => 'terminé',
                    'priority' => 'moyenne',
                    'progress' => 100,
                    'due_date' => Carbon::now()->subDays(5),
                    'committee_id' => $committees->where('name', 'like', '%conseil%')->first()?->id ?? $committees->first()->id,
                    'assigned_to' => $users->count() > 3 ? $users->get(3)->id : $users->first()->id,
                    'created_by' => $users->first()->id,
                    'meeting_id' => $meetings->isNotEmpty() ? $meetings->random()->id : null,
                ],
                [
                    'title' => 'Audit financier Q2 2025',
                    'description' => "Réalisation de l'audit financier du deuxième trimestre 2025.",
                    'status' => 'en_cours',
                    'priority' => 'élevée',
                    'progress' => 45,
                    'due_date' => Carbon::now()->addDays(15),
                    'committee_id' => $committees->where('name', 'like', '%audit%')->first()?->id ?? $committees->first()->id,
                    'assigned_to' => $users->count() > 4 ? $users->get(4)->id : $users->first()->id,
                    'created_by' => $users->first()->id,
                    'meeting_id' => $meetings->isNotEmpty() ? $meetings->random()->id : null,
                ]
            ];

            foreach ($actionItems as $actionItemData) {
                ActionItem::create($actionItemData);
            }

            $this->command->info('ActionItemSeeder: ' . (count($actionItems) + 1) . ' action items created successfully.');

        } catch (\Exception $e) {
            $this->command->error('Error creating action items: ' . $e->getMessage());
            $this->command->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
}
