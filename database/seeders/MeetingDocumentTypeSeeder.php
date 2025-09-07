<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeetingDocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mettre à jour les documents existants avec des types appropriés
        DB::table('meeting_documents')->update([
            'document_type' => 'presentation'
        ]);

        // Ou si vous voulez des types différents selon le nom du fichier
        DB::table('meeting_documents')
            ->where('name', 'like', '%agenda%')
            ->update(['document_type' => 'agenda']);

        DB::table('meeting_documents')
            ->where('name', 'like', '%rapport%')
            ->update(['document_type' => 'report']);

        DB::table('meeting_documents')
            ->where('name', 'like', '%pv%')
            ->update(['document_type' => 'minutes']);

        DB::table('meeting_documents')
            ->where('name', 'like', '%presentation%')
            ->update(['document_type' => 'presentation']);

        $this->command->info('Types de documents mis à jour avec succès !');
    }
}
