<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Committee;

class DashboardSeeder extends Seeder
{
    public function run(): void
    {
        // Créer uniquement les comités s'ils n'existent pas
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
    }
} 