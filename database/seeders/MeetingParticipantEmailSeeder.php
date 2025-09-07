<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MeetingParticipant;

class MeetingParticipantEmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ajouter des emails aux participants existants
        $participants = MeetingParticipant::whereNull('email')->get();
        
        foreach ($participants as $participant) {
            $participant->update([
                'email' => 'participant' . $participant->id . '@anep.ma'
            ]);
        }
        
        $this->command->info('Emails ajoutés aux participants existants.');
    }
}
