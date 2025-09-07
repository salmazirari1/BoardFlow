<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Folder;
use App\Models\Committee;

class FolderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Retourne l’arborescence complète ou filtrée par comité
        $query = Folder::query();
        if ($request->has('committee_id')) {
            $query->where('committee_id', $request->committee_id);
        }
        $folders = $query->with(['children', 'committee'])->whereNull('parent_id')->get();
        return response()->json($folders);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            \Log::info('Folder creation request:', $request->all());
            
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'parent_id' => 'nullable|exists:folders,id',
                'committee_id' => 'required|exists:committees,id',
                'description' => 'nullable|string',
            ]);
            
            \Log::info('Validation passed, creating folder:', $validated);
            
            $folder = Folder::create($validated);
            
            \Log::info('Folder created successfully:', $folder->toArray());
            
            return response()->json(['success' => true, 'folder' => $folder], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error:', $e->errors());
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error creating folder:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $folder = Folder::findOrFail($id);
            
            // Vérifier s'il y a des documents dans ce dossier
            if ($folder->documents()->count() > 0) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Impossible de supprimer le dossier car il contient des documents'
                ], 400);
            }
            
            // Vérifier s'il y a des sous-dossiers
            if ($folder->children()->count() > 0) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Impossible de supprimer le dossier car il contient des sous-dossiers'
                ], 400);
            }
            
            $folder->delete();
            
            return response()->json([
                'success' => true, 
                'message' => 'Dossier supprimé avec succès'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting folder:', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false, 
                'message' => 'Erreur lors de la suppression du dossier'
            ], 500);
        }
    }

    public function documentCounts()
    {
        $counts = 
            \App\Models\Document::selectRaw('folder_id, COUNT(*) as count')
            ->groupBy('folder_id')
            ->pluck('count', 'folder_id');
        return response()->json($counts);
    }
}
