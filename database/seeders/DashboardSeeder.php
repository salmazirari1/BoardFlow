<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Committee;
use App\Models\ActionItem;
use App\Models\Document;
use App\Models\Meeting;
use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Créer des comités s'ils n'existent pas
        $committees = [
            [
                'name' => 'Comité d\'Audit',
                'description' => 'Contrôle et supervision financière',
                'type' => 'audit'
            ],
            [
                'name' => 'Comité de Gouvernance',
                'description' => 'Politiques et procédures',
                'type' => 'governance'
            ],
            [
                'name' => 'Comité des Orientations Stratégiques',
                'description' => 'Vision et stratégie long terme',
                'type' => 'strategic'
            ],
            [
                'name' => 'Conseil d\'Administration',
                'description' => 'Direction exécutive',
                'type' => 'board'
            ]
        ];

        foreach ($committees as $committeeData) {
            Committee::firstOrCreate(
                ['type' => $committeeData['type']],
                $committeeData
            );
        }

        $user = User::first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Marie Dubois',
                'email' => 'marie.dubois@anep.com'
            ]);
        }

        // Créer des actions prioritaires
        $actionItems = [
            [
                'title' => 'Révision du rapport d\'audit Q4 2024',
                'description' => 'Examiner les conclusions et recommandations du rapport trimestriel',
                'committee_id' => Committee::where('type', 'audit')->first()->id,
                'assigned_to' => $user->id,
                'created_by' => $user->id,
                'status' => 'en_attente',
                'priority' => 'élevée',
                'due_date' => Carbon::now()->addDays(2),
                'progress' => 25
            ],
            [
                'title' => 'Approbation budget formation 2025',
                'description' => 'Valider l\'allocation budgétaire pour les programmes de formation',
                'committee_id' => Committee::where('type', 'governance')->first()->id,
                'assigned_to' => $user->id,
                'created_by' => $user->id,
                'status' => 'en_cours',
                'priority' => 'moyenne',
                'due_date' => Carbon::now()->addDays(5),
                'progress' => 60
            ],
            [
                'title' => 'Mise à jour politique sécurité',
                'description' => 'Réviser les procédures de sécurité informatique',
                'committee_id' => Committee::where('type', 'board')->first()->id,
                'assigned_to' => $user->id,
                'created_by' => $user->id,
                'status' => 'en_attente',
                'priority' => 'élevée',
                'due_date' => Carbon::now()->subDays(2),
                'progress' => 10
            ]
        ];

        foreach ($actionItems as $actionData) {
            ActionItem::firstOrCreate(
                ['title' => $actionData['title']],
                $actionData
            );
        }

        // Créer des documents récents
        $documents = [
            [
                'name' => 'Rapport d\'audit financier Q4 2024',
                'type' => 'report',
                'path' => 'documents/rapport_audit_q4_2024.pdf',
                'committee_id' => Committee::where('type', 'audit')->first()->id,
                'status' => 'pending_approval',
                'size' => 2500000,
                'tags' => json_encode(['audit', 'financier', 'Q4', 'rapport'])
            ],
            [
                'name' => 'Procès-verbal réunion gouvernance - 15 juillet',
                'type' => 'minutes',
                'path' => 'documents/pv_gouvernance_15_juillet.pdf',
                'committee_id' => Committee::where('type', 'governance')->first()->id,
                'status' => 'approved',
                'size' => 1800000,
                'tags' => json_encode(['pv', 'gouvernance', 'juillet'])
            ],
            [
                'name' => 'Présentation stratégie digitale 2025',
                'type' => 'presentation',
                'path' => 'documents/strategie_digitale_2025.pptx',
                'committee_id' => Committee::where('type', 'strategic')->first()->id,
                'status' => 'draft',
                'size' => 5200000,
                'tags' => json_encode(['stratégie', 'digital', '2025'])
            ]
        ];

        foreach ($documents as $docData) {
            Document::firstOrCreate(
                ['name' => $docData['name']],
                $docData
            );
        }

        // Créer des réunions programmées
        $meetings = [
            [
                'title' => 'Réunion Comité d\'Audit',
                'committee_id' => Committee::where('type', 'audit')->first()->id,
                'date' => Carbon::now()->addDays(2),
                'time' => '14:00',
                'location' => 'Salle de conférence A',
                'status' => 'confirmed',
                'participants_count' => 8
            ],
            [
                'title' => 'Conseil d\'Administration Mensuel',
                'committee_id' => Committee::where('type', 'board')->first()->id,
                'date' => Carbon::now()->addDays(5),
                'time' => '10:00',
                'location' => 'Salle du conseil',
                'status' => 'confirmed',
                'participants_count' => 12
            ],
            [
                'title' => 'Comité Gouvernance - Session extraordinaire',
                'committee_id' => Committee::where('type', 'governance')->first()->id,
                'date' => Carbon::now()->addDays(8),
                'time' => '16:00',
                'location' => 'Visioconférence',
                'status' => 'draft',
                'participants_count' => 6
            ]
        ];

        foreach ($meetings as $meetingData) {
            Meeting::firstOrCreate(
                ['title' => $meetingData['title']],
                $meetingData
            );
        }

        // Créer des notifications
        $notifications = [
            [
                'user_id' => $user->id,
                'content' => 'Nouveau document ajouté: Rapport d\'audit Q4 2024 disponible pour révision',
                'read' => false
            ],
            [
                'user_id' => $user->id,
                'content' => 'Réunion programmée: Comité de Gouvernance - 25 juillet 2025 à 14h00',
                'read' => false
            ],
            [
                'user_id' => $user->id,
                'content' => 'Action en retard: Révision des politiques de sécurité - Échéance dépassée',
                'read' => false
            ],
            [
                'user_id' => $user->id,
                'content' => 'Approbation requise: Budget 2025 en attente de validation',
                'read' => true
            ],
            [
                'user_id' => $user->id,
                'content' => 'Mise à jour système: Maintenance programmée le 22 juillet de 02h00 à 04h00',
                'read' => true
            ]
        ];

        foreach ($notifications as $notifData) {
            Notification::firstOrCreate(
                [
                    'user_id' => $notifData['user_id'],
                    'content' => $notifData['content']
                ],
                $notifData
            );
        }
    }
} 