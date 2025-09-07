<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;
use App\Models\Folder;
use App\Models\Committee;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer tous les dossiers
        $folders = Folder::all();
        $committees = Committee::all();
        
        // Types de documents par comité
        $documentTypes = [
            'audit' => [
                'Rapport d\'audit financier Q4 2024.pdf',
                'Rapport d\'audit Q1 2025.pdf',
                'Rapport d\'audit Q2 2025.pdf',
                'Recommandations audit interne.xlsx',
                'Recommandations Q4 2024.xlsx',
                'Plan d\'audit 2025.pdf',
                'Suivi des recommandations.xlsx',
                'Rapport de conformité.pdf',
                'Audit des processus.pdf',
                'Évaluation des risques.pdf'
            ],
            'governance' => [
                'Politique de gouvernance 2025.pdf',
                'Charte du comité.pdf',
                'Procédures internes.pdf',
                'Code de conduite.pdf',
                'Politique de rémunération.pdf',
                'Règlement intérieur.pdf',
                'Politique de confidentialité.pdf',
                'Procédures de contrôle.pdf',
                'Guide de bonnes pratiques.pdf',
                'Politique de gestion des conflits.pdf'
            ],
            'strategic' => [
                'Plan stratégique 2025-2030.pptx',
                'Analyse concurrentielle.pdf',
                'Étude de marché.xlsx',
                'Objectifs stratégiques.pdf',
                'Plan d\'action 2025.pdf',
                'Indicateurs de performance.xlsx',
                'Analyse SWOT.pdf',
                'Roadmap technologique.pdf',
                'Plan de transformation.pdf',
                'Évaluation des opportunités.pdf'
            ],
            'board' => [
                'Procès-verbal réunion CA 18-07-2025.docx',
                'Ordre du jour CA 25-07-2025.pdf',
                'PV réunion extraordinaire.docx',
                'Décisions du conseil.pdf',
                'Rapport d\'activité 2024.pdf',
                'Comptes annuels 2024.pdf',
                'Budget 2025.xlsx',
                'Nominations et révocations.pdf',
                'Approbation des comptes.pdf',
                'Délégations de pouvoir.pdf'
            ]
        ];

        // Statuts possibles
        $statuses = ['draft', 'review', 'approved', 'archived'];
        
        // Types de fichiers
        $fileTypes = ['pdf', 'docx', 'xlsx', 'pptx', 'jpg', 'png'];
        
        // Auteurs
        $authors = [
            'Marie Dubois',
            'Jean Martin', 
            'Sophie Laurent',
            'Pierre Moreau',
            'Claire Bernard',
            'Michel Durand',
            'Isabelle Petit',
            'François Leroy'
        ];

        $documentId = 1;

        foreach ($folders as $folder) {
            $committee = $committees->where('id', $folder->committee_id)->first();
            $committeeType = $committee->type ?? 'audit';
            
            // Nombre de documents par dossier (entre 3 et 8)
            $numDocuments = rand(3, 8);
            
            for ($i = 0; $i < $numDocuments; $i++) {
                $type = $fileTypes[array_rand($fileTypes)];
                $status = $statuses[array_rand($statuses)];
                $author = $authors[array_rand($authors)];
                
                // Nom du document basé sur le type de comité
                $baseNames = $documentTypes[$committeeType] ?? $documentTypes['audit'];
                $baseName = $baseNames[array_rand($baseNames)];
                
                // Modifier le nom pour éviter les doublons
                $name = str_replace(['.pdf', '.docx', '.xlsx', '.pptx'], '', $baseName);
                $name .= ' ' . ($i + 1) . '.' . $type;
                
                Document::create([
                    'name' => $name,
                    'type' => $type,
                    'path' => '/documents/' . $folder->name . '/' . $name,
                    'size' => rand(100000, 5000000), // Taille réaliste entre 100KB et 5MB
                    'status' => $status,
                    'version' => '1.' . rand(0, 9),
                    'author' => $author,
                    'description' => 'Document de ' . $folder->name . ' - ' . $committee->name,
                    'tags' => [$committeeType, $folder->name, 'document'],
                    'folder_id' => $folder->id,
                    'committee_id' => $committee->id,
                ]);
                
                $documentId++;
            }
        }
    }
} 