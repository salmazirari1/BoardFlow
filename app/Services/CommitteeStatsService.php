<?php

namespace App\Services;

use App\Models\Committee;
use App\Models\Document;
use App\Models\Meeting;
use App\Models\ActionItem;
use Illuminate\Support\Facades\DB;

class CommitteeStatsService
{
    /**
     * Obtenir les statistiques réelles d'un comité
     */
    public function getCommitteeStats(string $committeeType): array
    {
        $committee = Committee::where('type', $committeeType)->first();
        
        if (!$committee) {
            return [
                'documents' => 0,
                'meetings' => 0,
                'actions' => 0
            ];
        }

        $documents = Document::where('committee_id', $committee->id)->count();
        $meetings = Meeting::where('committee_id', $committee->id)->count();
        $actions = ActionItem::where('committee_id', $committee->id)->count();

        return [
            'documents' => $documents,
            'meetings' => $meetings,
            'actions' => $actions
        ];
    }

    /**
     * Obtenir les statistiques de tous les comités
     */
    public function getAllCommitteesStats(): array
    {
        $committees = Committee::all();
        $stats = [];

        foreach ($committees as $committee) {
            $stats[$committee->type] = $this->getCommitteeStats($committee->type);
        }

        return $stats;
    }

    /**
     * Obtenir les statistiques pour l'interface de sélection des rôles
     */
    public function getRoleSelectionStats(): array
    {
        return [
            'audit' => $this->getCommitteeStats('audit'),
            'governance' => $this->getCommitteeStats('governance'),
            'strategic' => $this->getCommitteeStats('strategic'),
            'board' => $this->getCommitteeStats('board')
        ];
    }
}
