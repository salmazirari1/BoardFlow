<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommitteeSeeder extends Seeder
{
    public function run()
    {
        DB::table('committees')->insert([
            [
                'name' => "Comité d'Audit",
                'type' => 'audit',
                'description' => 'Supervise les audits financiers et opérationnels.'
            ],
            [
                'name' => 'Comité de Gouvernance',
                'type' => 'governance',
                'description' => 'Pilote la gouvernance et la conformité.'
            ],
                    [
            'name' => 'Comité des Orientations Stratégiques',
            'type' => 'strategic',
            'description' => 'Vision et stratégie à long terme'
        ],
        [
            'name' => 'Conseil d\'Administration',
                'type' => 'board',
                'description' => 'Organe décisionnel principal.'
            ],
        ]);
    }
}
