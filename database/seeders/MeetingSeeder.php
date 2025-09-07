<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Meeting;
use App\Models\Committee;
use Carbon\Carbon;

class MeetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $committees = Committee::all();

        if ($committees->isEmpty()) {
            $this->command->warn('Aucun comité trouvé. Veuillez d\'abord exécuter CommitteeSeeder.');
            return;
        }

        // Vérifier si des réunions existent déjà
        if (Meeting::count() > 0) {
            $this->command->warn('Des réunions existent déjà. Skipping...');
            return;
        }

        $meetings = [
            [
                'title' => 'Réunion Comité d\'Audit - Q1 2025',
                'committee_id' => $committees->where('name', 'Comité d\'Audit')->first()->id,
                'date' => Carbon::now()->addDays(5),
                'time' => '14:00:00',
                'duration' => 120,
                'location' => 'Salle de Conférence A',
                'status' => 'confirmed',
                'type' => 'quarterly',
                'preparation_status' => 'complete',
                'participants_count' => 8,
                'agenda' => "1. Présentation des résultats d'audit Q4 2024\n2. Planification des audits Q1 2025\n3. Révision des procédures internes\n4. Questions diverses",
                'minutes' => null,
            ],
            [
                'title' => 'Session Gouvernance Extraordinaire',
                'committee_id' => $committees->where('name', 'Comité de Gouvernance')->first()->id,
                'date' => Carbon::now()->addDays(8),
                'time' => '09:30:00',
                'duration' => 180,
                'location' => 'Salle du Conseil',
                'status' => 'draft',
                'type' => 'extraordinary',
                'preparation_status' => 'pending',
                'participants_count' => 12,
                'agenda' => "1. Révision de la stratégie de gouvernance\n2. Mise à jour des politiques internes\n3. Évaluation des risques\n4. Plan d'action pour les prochains mois",
                'minutes' => null,
            ],
            [
                'title' => 'Comité des Orientations Stratégiques Q3',
                'committee_id' => $committees->where('name', 'Comité des Orientations Stratégiques')->first()->id,
                'date' => Carbon::now()->addDays(12),
                'time' => '10:00:00',
                'duration' => 240,
                'location' => 'Amphithéâtre',
                'status' => 'confirmed',
                'type' => 'quarterly',
                'preparation_status' => 'in-progress',
                'participants_count' => 15,
                'agenda' => "1. Bilan des orientations stratégiques Q2\n2. Définition des objectifs Q3\n3. Analyse de l'environnement concurrentiel\n4. Validation du plan d'action",
                'minutes' => null,
            ],
            [
                'title' => 'Conseil d\'Administration',
                'committee_id' => $committees->where('name', 'Conseil d\'Administration')->first()->id,
                'date' => Carbon::now()->addDays(15),
                'time' => '15:00:00',
                'duration' => 150,
                'location' => 'Salle du Conseil',
                'status' => 'confirmed',
                'type' => 'monthly',
                'preparation_status' => 'complete',
                'participants_count' => 10,
                'agenda' => "1. Approbation des comptes mensuels\n2. Validation des décisions importantes\n3. Suivi des projets en cours\n4. Prochaines étapes",
                'minutes' => null,
            ],
            [
                'title' => 'Réunion Comité d\'Audit - Audit Interne',
                'committee_id' => $committees->where('name', 'Comité d\'Audit')->first()->id,
                'date' => Carbon::now()->addDays(20),
                'time' => '13:30:00',
                'duration' => 90,
                'location' => 'Salle de Conférence B',
                'status' => 'draft',
                'type' => 'regular',
                'preparation_status' => 'pending',
                'participants_count' => 6,
                'agenda' => "1. Présentation des résultats d'audit interne\n2. Identification des points d'amélioration\n3. Plan d'action correctif\n4. Suivi des recommandations",
                'minutes' => null,
            ],
            [
                'title' => 'Gouvernance - Révision des Procédures',
                'committee_id' => $committees->where('name', 'Comité de Gouvernance')->first()->id,
                'date' => Carbon::now()->addDays(25),
                'time' => '11:00:00',
                'duration' => 120,
                'location' => 'Salle de Réunion 3',
                'status' => 'confirmed',
                'type' => 'regular',
                'preparation_status' => 'in-progress',
                'participants_count' => 8,
                'agenda' => "1. Révision des procédures de gouvernance\n2. Mise à jour des chartes\n3. Formation des nouveaux membres\n4. Questions diverses",
                'minutes' => null,
            ],
        ];

        foreach ($meetings as $meetingData) {
            Meeting::create($meetingData);
        }

        $this->command->info('Réunions créées avec succès !');
    }
}
