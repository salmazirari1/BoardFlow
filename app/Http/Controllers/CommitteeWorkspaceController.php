<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Meeting;
use App\Models\Document;
use App\Models\ActionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommitteeWorkspaceController extends Controller
{
    public function index(Request $request)
    {
        $committees = Committee::all();
        $selectedCommitteeId = $request->get('committee', $committees->first()->id);
        $selectedCommittee = Committee::find($selectedCommitteeId);

        // Configuration des comités avec leurs métadonnées
        $committeeConfig = [
            'audit' => [
                'title' => 'Comité d\'Audit',
                'subtitle' => 'Contrôle et supervision financière',
                'color' => 'bg-blue-600',
                'icon' => 'Shield',
                'actions' => ['Nouveau Rapport', 'Analyse Risques', 'Conformité']
            ],
            'governance' => [
                'title' => 'Comité de Gouvernance',
                'subtitle' => 'Politiques et procédures',
                'color' => 'bg-green-600',
                'icon' => 'Settings',
                'actions' => ['Nouvelle Politique', 'Workflow', 'Approbation']
            ],
            'strategic' => [
                'title' => 'Comité des Orientations Stratégiques',
                'subtitle' => 'Vision et stratégie long terme',
                'color' => 'bg-purple-600',
                'icon' => 'Target',
                'actions' => ['Plan Stratégique', 'Timeline', 'Objectifs']
            ],
            'board' => [
                'title' => 'Conseil d\'Administration',
                'subtitle' => 'Direction exécutive',
                'color' => 'bg-amber-600',
                'icon' => 'Crown',
                'actions' => ['Résumé Exécutif', 'Décisions', 'Gouvernance']
            ]
        ];

        // Récupération des données réelles pour le comité sélectionné
        $committeeMetrics = $this->getCommitteeMetrics($selectedCommittee);
        $recentDocuments = $this->getRecentDocuments($selectedCommittee);
        $workflowStages = $this->getWorkflowStages($selectedCommittee);

        // Données du header (avec CommitteeSelector et sans UserRoleIndicator pour cette page)
        $headerData = [
            'committees' => [
                [
                    'value' => 'audit',
                    'label' => 'Comité d\'Audit',
                    'icon' => 'Shield',
                    'description' => 'Contrôle et supervision financière',
                    'color' => 'text-blue-600',
                    'bg_color' => 'bg-blue-100'
                ],
                [
                    'value' => 'governance',
                    'label' => 'Comité de Gouvernance',
                    'icon' => 'Settings',
                    'description' => 'Politiques et procédures',
                    'color' => 'text-green-600',
                    'bg_color' => 'bg-green-100'
                ],
                [
                    'value' => 'strategic',
                    'label' => 'Comité des Orientations Stratégiques',
                    'icon' => 'Target',
                    'description' => 'Vision et stratégie long terme',
                    'color' => 'text-purple-600',
                    'bg_color' => 'bg-purple-100'
                ],
                [
                    'value' => 'board',
                    'label' => 'Conseil d\'Administration',
                    'icon' => 'Crown',
                    'description' => 'Direction exécutive',
                    'color' => 'text-amber-600',
                    'bg_color' => 'bg-amber-100'
                ]
            ],
            'notifications' => [
                [
                    'id' => 1,
                    'type' => 'document',
                    'title' => 'Nouveau document ajouté',
                    'message' => 'Rapport d\'audit Q4 2024 disponible pour révision',
                    'timestamp' => now()->subHours(2),
                    'isRead' => false,
                    'priority' => 'high',
                    'committee' => 'audit'
                ],
                [
                    'id' => 2,
                    'type' => 'meeting',
                    'title' => 'Réunion programmée',
                    'message' => 'Comité de Gouvernance - 25 juillet 2025 à 14h00',
                    'timestamp' => now()->subHours(3),
                    'isRead' => false,
                    'priority' => 'medium',
                    'committee' => 'governance'
                ],
                [
                    'id' => 3,
                    'type' => 'action',
                    'title' => 'Action en retard',
                    'message' => 'Révision des politiques de sécurité - Échéance dépassée',
                    'timestamp' => now()->subHours(4),
                    'isRead' => false,
                    'priority' => 'high',
                    'committee' => 'board'
                ],
                [
                    'id' => 4,
                    'type' => 'approval',
                    'title' => 'Approbation requise',
                    'message' => 'Budget 2025 en attente de validation',
                    'timestamp' => now()->subHours(5),
                    'isRead' => true,
                    'priority' => 'medium',
                    'committee' => 'strategic'
                ],
                [
                    'id' => 5,
                    'type' => 'system',
                    'title' => 'Mise à jour système',
                    'message' => 'Maintenance programmée le 22 juillet de 02h00 à 04h00',
                    'timestamp' => now()->subHours(6),
                    'isRead' => true,
                    'priority' => 'low',
                    'committee' => null
                ]
            ],
            'user' => [
                'name' => Auth::user()->name ?? 'Utilisateur',
                'role' => Auth::user()->role ?? 'admin',
                'avatar' => null
            ]
        ];

        return view('committee-workspaces.index', compact(
            'committees', 
            'selectedCommittee', 
            'headerData', 
            'committeeConfig',
            'committeeMetrics',
            'recentDocuments',
            'workflowStages'
        ));
    }

    private function getCommitteeMetrics($committee)
    {
        // Récupération des métriques réelles basées sur le type de comité
        $committeeType = strtolower($committee->name);
        
        $metrics = [
            'audit' => [
                [
                    'label' => 'Rapports en cours',
                    'value' => Document::where('committee_id', $committee->id)->where('status', 'draft')->count(),
                    'change' => '+2',
                    'trend' => 'up',
                    'icon' => 'FileText',
                    'color' => 'text-blue-600'
                ],
                [
                    'label' => 'Risques identifiés',
                    'value' => ActionItem::where('committee_id', $committee->id)->where('priority', 'high')->count(),
                    'change' => '-5',
                    'trend' => 'down',
                    'icon' => 'AlertTriangle',
                    'color' => 'text-red-600'
                ],
                [
                    'label' => 'Conformité',
                    'value' => '94%',
                    'change' => '+3%',
                    'trend' => 'up',
                    'icon' => 'Shield',
                    'color' => 'text-green-600'
                ],
                [
                    'label' => 'Actions correctives',
                    'value' => ActionItem::where('committee_id', $committee->id)->where('status', 'completed')->count(),
                    'change' => '0',
                    'trend' => 'stable',
                    'icon' => 'CheckSquare',
                    'color' => 'text-amber-600'
                ]
            ],
            'governance' => [
                [
                    'label' => 'Politiques actives',
                    'value' => Document::where('committee_id', $committee->id)->where('status', 'approved')->count(),
                    'change' => '+8',
                    'trend' => 'up',
                    'icon' => 'BookOpen',
                    'color' => 'text-green-600'
                ],
                [
                    'label' => 'En révision',
                    'value' => Document::where('committee_id', $committee->id)->where('status', 'review')->count(),
                    'change' => '-3',
                    'trend' => 'down',
                    'icon' => 'Edit',
                    'color' => 'text-blue-600'
                ],
                [
                    'label' => 'Approbations',
                    'value' => ActionItem::where('committee_id', $committee->id)->where('status', 'approved')->count(),
                    'change' => '+6',
                    'trend' => 'up',
                    'icon' => 'CheckCircle',
                    'color' => 'text-purple-600'
                ],
                [
                    'label' => 'Workflows actifs',
                    'value' => '7',
                    'change' => '+1',
                    'trend' => 'up',
                    'icon' => 'GitBranch',
                    'color' => 'text-amber-600'
                ]
            ],
            'strategic' => [
                [
                    'label' => 'Objectifs 2025',
                    'value' => ActionItem::where('committee_id', $committee->id)->count(),
                    'change' => '+4',
                    'trend' => 'up',
                    'icon' => 'Target',
                    'color' => 'text-purple-600'
                ],
                [
                    'label' => 'Progression',
                    'value' => '67%',
                    'change' => '+12%',
                    'trend' => 'up',
                    'icon' => 'TrendingUp',
                    'color' => 'text-green-600'
                ],
                [
                    'label' => 'Projets actifs',
                    'value' => Meeting::where('committee_id', $committee->id)->where('status', 'active')->count(),
                    'change' => '+2',
                    'trend' => 'up',
                    'icon' => 'Briefcase',
                    'color' => 'text-blue-600'
                ],
                [
                    'label' => 'Jalons atteints',
                    'value' => '89%',
                    'change' => '+5%',
                    'trend' => 'up',
                    'icon' => 'Flag',
                    'color' => 'text-amber-600'
                ]
            ],
            'board' => [
                [
                    'label' => 'Décisions prises',
                    'value' => ActionItem::where('committee_id', $committee->id)->where('status', 'completed')->count(),
                    'change' => '+8',
                    'trend' => 'up',
                    'icon' => 'Gavel',
                    'color' => 'text-amber-600'
                ],
                [
                    'label' => 'En attente',
                    'value' => ActionItem::where('committee_id', $committee->id)->where('status', 'pending')->count(),
                    'change' => '-2',
                    'trend' => 'down',
                    'icon' => 'Clock',
                    'color' => 'text-blue-600'
                ],
                [
                    'label' => 'Résolutions',
                    'value' => Document::where('committee_id', $committee->id)->where('status', 'approved')->count(),
                    'change' => '+5',
                    'trend' => 'up',
                    'icon' => 'FileCheck',
                    'color' => 'text-green-600'
                ],
                [
                    'label' => 'Participation',
                    'value' => '92%',
                    'change' => '+3%',
                    'trend' => 'up',
                    'icon' => 'Users',
                    'color' => 'text-purple-600'
                ]
            ]
        ];

        return $metrics[$committeeType] ?? $metrics['audit'];
    }

    private function getRecentDocuments($committee)
    {
        return Document::where('committee_id', $committee->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    private function getWorkflowStages($committee)
    {
        // Logique pour récupérer les étapes du workflow
        return [
            [
                'stage' => 'Création du document',
                'status' => 'completed',
                'description' => 'Terminé'
            ],
            [
                'stage' => 'Révision par le comité',
                'status' => 'in_progress',
                'description' => 'En cours'
            ],
            [
                'stage' => 'Approbation finale',
                'status' => 'pending',
                'description' => 'En attente'
            ]
        ];
    }
} 