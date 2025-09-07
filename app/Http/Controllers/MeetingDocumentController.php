<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingDocument;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\Document; // base library document

class MeetingDocumentController extends Controller
{
    public function index(Meeting $meeting): JsonResponse
    {
        $documents = $meeting->meetingDocuments()->with('uploadedBy')->get();
        
        return response()->json([
            'success' => true,
            'documents' => $documents
        ]);
    }

    public function store(Request $request, Meeting $meeting): JsonResponse
    {
        // Mode attachement d'un document existant
        if ($request->has('existing_id')) {
            $request->validate([
                'existing_id' => 'required|exists:documents,id',
                'document_type' => 'nullable|in:agenda,report,presentation,minutes,other'
            ]);

            $libraryDoc = Document::findOrFail($request->existing_id);

            $document = $meeting->meetingDocuments()->create([
                'name' => $libraryDoc->name,
                'file_path' => $libraryDoc->path,
                'file_size' => $libraryDoc->size,
                'file_type' => pathinfo($libraryDoc->path, PATHINFO_EXTENSION),
                'document_type' => $request->document_type ?? 'other',
                'status' => 'draft',
                'uploaded_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document joint depuis la bibliothèque',
                'document' => $document->load('uploadedBy')
            ]);
        }

        // Mode upload d'un nouveau fichier
        $request->validate([
            'document' => 'required|file|max:10240', // 10MB max
            'name' => 'required|string|max:255',
            'document_type' => 'required|in:agenda,report,presentation,minutes,other',
            'status' => 'nullable|in:draft,final'
        ]);

        $file = $request->file('document');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('meeting-documents', $fileName, 'public');

        $document = $meeting->meetingDocuments()->create([
            'name' => $request->name,
            'file_path' => $filePath,
            'file_size' => $this->formatFileSize($file->getSize()),
            'file_type' => $file->getClientOriginalExtension(),
            'document_type' => $request->document_type,
            'status' => $request->status ?? 'draft',
            'uploaded_by' => auth()->id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document ajouté avec succès',
            'document' => $document->load('uploadedBy')
        ]);
    }

    public function show(Meeting $meeting, MeetingDocument $document): JsonResponse
    {
        return response()->json([
            'success' => true,
            'document' => $document->load('uploadedBy')
        ]);
    }

    public function update(Request $request, Meeting $meeting, MeetingDocument $document): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'document_type' => 'required|in:agenda,report,presentation,minutes,other',
            'status' => 'required|in:draft,final'
        ]);

        $document->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Document mis à jour avec succès',
            'document' => $document->load('uploadedBy')
        ]);
    }

    public function destroy(Meeting $meeting, MeetingDocument $document): JsonResponse
    {
        // Supprimer le fichier physique
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Document supprimé avec succès'
        ]);
    }

    public function download(Meeting $meeting, MeetingDocument $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'Fichier non trouvé'
            ], 404);
        }

        return Storage::disk('public')->download($document->file_path, $document->name);
    }

    private function formatFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    public function updateStatus(Request $request, MeetingDocument $document): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:draft,final'
        ]);

        $document->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statut du document mis à jour avec succès',
            'document' => $document
        ]);
    }


}