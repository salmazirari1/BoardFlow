<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meeting;
use App\Models\MeetingParticipant;

class MeetingParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $meetings = Meeting::all();
        
        foreach ($meetings as $meeting) {
            // Ajouter quelques participants de test
            MeetingParticipant::create([
                'meeting_id' => $meeting->id,
                'name' => 'Marie Dubois',
                'email' => 'marie.dubois@anep.fr',
                'role' => 'Présidente du Comité',
                'status' => 'confirmed',
                'is_required' => true,
            ]);
            
            MeetingParticipant::create([
                'meeting_id' => $meeting->id,
                'name' => 'Jean Martin',
                'email' => 'jean.martin@anep.fr',
                'role' => 'Directeur Audit',
                'status' => 'pending',
                'is_required' => true,
            ]);
            
            MeetingParticipant::create([
                'meeting_id' => $meeting->id,
                'name' => 'Sophie Laurent',
                'email' => 'sophie.laurent@anep.fr',
                'role' => 'Responsable Conformité',
                'status' => 'confirmed',
                'is_required' => false,
            ]);
        }
    }
}
