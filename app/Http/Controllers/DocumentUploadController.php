<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage;

class DocumentUploadController extends Controller
{
    public function store(Request $request)
    {
        try {
            \Log::info('Document upload request:', $request->all());
            
            $validated = $request->validate([
                'files.*' => 'required|file|max:20480', // 20MB max par fichier
                'folder_id' => 'nullable|exists:folders,id',
                'committee_id' => 'nullable|exists:committees,id',
            ]);
            
            \Log::info('Validation passed, processing files');
            
            $uploaded = [];
            foreach ($request->file('files', []) as $file) {
                $path = $file->store('documents', 'public');
                
                // Générer des données réalistes pour les champs manquants
                $doc = Document::create([
                    'name' => $file->getClientOriginalName(),
                    'type' => $file->getClientOriginalExtension(),
                    'path' => $path,
                    'folder_id' => $request->folder_id,
                    'committee_id' => $request->committee_id,
                    'size' => $file->getSize(),
                    'status' => 'draft',
                    'version' => 'v1.0',
                    'author' => auth()->user()->name ?? 'Utilisateur',
                    'description' => 'Document importé via l\'interface',
                    'tags' => ['importé'],
                ]);
                
                \Log::info('Document created:', $doc->toArray());
                $uploaded[] = $doc;
            }
            
            return response()->json(['success' => true, 'documents' => $uploaded], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error:', $e->errors());
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error uploading documents:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
}
