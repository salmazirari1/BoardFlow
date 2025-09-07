<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FolderSeeder extends Seeder
{
    public function run()
    {
        $committees = DB::table('committees')->get();
        $folders = [];
        foreach ($committees as $committee) {
            $base = [
                'committee_id' => $committee->id,
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if ($committee->type === 'audit') {
                $folders[] = array_merge($base, ['name' => "Rapports d'audit"]);
                $folders[] = array_merge($base, ['name' => 'Recommandations']);
                $folders[] = array_merge($base, ['name' => 'Procédures']);
                $folders[] = array_merge($base, ['name' => 'Réunions']);
                $folders[] = array_merge($base, ['name' => 'Archives']);
            } elseif ($committee->type === 'governance') {
                $folders[] = array_merge($base, ['name' => 'Politiques']);
                $folders[] = array_merge($base, ['name' => 'Procédures']);
                $folders[] = array_merge($base, ['name' => 'Conformité']);
                $folders[] = array_merge($base, ['name' => 'Réunions']);
                $folders[] = array_merge($base, ['name' => 'Rapports']);
            } elseif ($committee->type === 'strategic') {
                $folders[] = array_merge($base, ['name' => 'Plans stratégiques']);
                $folders[] = array_merge($base, ['name' => 'Analyses']);
                $folders[] = array_merge($base, ['name' => 'Présentations']);
                $folders[] = array_merge($base, ['name' => 'Réunions']);
                $folders[] = array_merge($base, ['name' => 'Rapports']);
            } elseif ($committee->type === 'board') {
                $folders[] = array_merge($base, ['name' => 'Procès-verbaux']);
                $folders[] = array_merge($base, ['name' => 'Résolutions']);
                $folders[] = array_merge($base, ['name' => 'Présentations']);
                $folders[] = array_merge($base, ['name' => 'Rapports']);
                $folders[] = array_merge($base, ['name' => 'Documents légaux']);
            }
        }
        DB::table('folders')->insert($folders);
    }
} 