<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Committee;

class CommitteeController extends Controller
{

    public function create()
    {
        return view('committees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:committees,name',
            'description' => 'nullable',
        ]);
        Committee::create($request->only('name', 'description'));
        return redirect()->route('committee-workspaces.index')->with('success', 'Comité créé avec succès.');
    }

    public function edit(Committee $committee)
    {
        return view('committees.edit', compact('committee'));
    }

    public function update(Request $request, Committee $committee)
    {
        $request->validate([
            'name' => 'required|unique:committees,name,' . $committee->id,
            'description' => 'nullable',
        ]);
        $committee->update($request->only('name', 'description'));
        return redirect()->route('committee-workspaces.index')->with('success', 'Comité mis à jour avec succès.');
    }

    public function destroy(Committee $committee)
    {
        $committee->delete();
        return redirect()->route('committee-workspaces.index')->with('success', 'Comité supprimé avec succès.');
    }

    public function indexJson()
    {
        $committees = Committee::with(['folders.documents'])->get();
        
        $committees = $committees->map(function($committee) {
            // Mapping des icônes et couleurs basé sur le type
            $icon = match($committee->type ?? 'audit') {
                'audit' => 'shield',
                'governance' => 'settings', 
                'strategic' => 'target',
                'board' => 'crown',
                default => 'folder',
            };
            
            $color = match($committee->type ?? 'audit') {
                'audit' => 'text-blue-600',
                'governance' => 'text-green-600',
                'strategic' => 'text-purple-600',
                'board' => 'text-amber-600',
                default => 'text-gray-600',
            };

            // Calculer le nombre total de documents pour ce comité
            $totalDocuments = $committee->folders->sum(function($folder) {
                return $folder->documents->count();
            });

            // Préparer les dossiers avec leurs compteurs
            $folders = $committee->folders->map(function($folder) {
                return [
                    'id' => $folder->id,
                    'name' => $folder->name,
                    'count' => $folder->documents->count(),
                ];
            });

            return [
                'id' => $committee->id,
                'name' => $committee->name,
                'type' => $committee->type,
                'icon' => $icon,
                'color' => $color,
                'totalDocuments' => $totalDocuments,
                'folders' => $folders,
            ];
        });
        
        return response()->json($committees);
    }

    /**
     * Endpoint léger: retourne uniquement {type, id} pour chaque comité
     */
    public function idsByType()
    {
        $data = Committee::select('id', 'type')->get()->map(function($c){
            return [ 'type' => $c->type, 'id' => $c->id ];
        });
        return response()->json($data);
    }
}