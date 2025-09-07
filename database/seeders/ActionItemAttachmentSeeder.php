<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActionItemAttachmentSeeder extends Seeder
{
    public function run(): void
    {
        $attachments = [
            [
                'action_item_id' => 1,
                'original_filename' => 'rapport_audit_2024.pdf',
                'stored_filename' => 'rapport_audit_2024.pdf',
                'file_path' => 'action-attachments/rapport_audit_2024.pdf',
                'file_size' => 2048576,
                'mime_type' => 'application/pdf',
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'action_item_id' => 1,
                'original_filename' => 'presentation_governance.pptx',
                'stored_filename' => 'presentation_governance.pptx',
                'file_path' => 'action-attachments/presentation_governance.pptx',
                'file_size' => 1536000,
                'mime_type' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'uploaded_by' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'action_item_id' => 2,
                'original_filename' => 'budget_2024.xlsx',
                'stored_filename' => 'budget_2024.xlsx',
                'file_path' => 'action-attachments/budget_2024.xlsx',
                'file_size' => 512000,
                'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'action_item_id' => 3,
                'original_filename' => 'plan_strategique.doc',
                'stored_filename' => 'plan_strategique.doc',
                'file_path' => 'action-attachments/plan_strategique.doc',
                'file_size' => 768000,
                'mime_type' => 'application/msword',
                'uploaded_by' => 2,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'action_item_id' => 4,
                'original_filename' => 'analyse_risques.pdf',
                'stored_filename' => 'analyse_risques.pdf',
                'file_path' => 'action-attachments/analyse_risques.pdf',
                'file_size' => 1024000,
                'mime_type' => 'application/pdf',
                'uploaded_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('action_item_attachments')->insert($attachments);
    }
} 