<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Meeting;
use App\Models\MeetingDocument;
use Illuminate\Support\Facades\Storage;

class MeetingDocumentTestSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer toutes les réunions
        $meetings = Meeting::all();
        
        if ($meetings->isEmpty()) {
            $this->command->info('Aucune réunion trouvée. Créez d\'abord des réunions.');
            return;
        }
        
        foreach ($meetings as $meeting) {
            // Créer un document de test pour chaque réunion
            $document = MeetingDocument::create([
                'meeting_id' => $meeting->id,
                'name' => 'Document de test - ' . $meeting->title . '.pdf',
                'file_path' => 'meeting-documents/test_document.pdf',
                'file_size' => 1024 * 100, // 100KB
                'file_type' => 'pdf',
                'document_type' => 'agenda',
                'status' => 'final',
                'uploaded_by' => 1 // Premier utilisateur
            ]);
            
            $this->command->info("Document créé pour la réunion: {$meeting->title}");
        }
        
        $this->command->info('Documents de test créés avec succès!');
    }
} 