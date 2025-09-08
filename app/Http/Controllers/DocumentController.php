<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Committee;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage; // Added this import for Storage facade
use Illuminate\Support\Facades\Auth; // Added this import for Auth facade
use Illuminate\Support\Facades\Log;

class DocumentController extends Controller
{
    public function index()
    {
        // Récupérer tous les comités avec leurs dossiers et documents
        $committees = Committee::with(['folders.documents'])->get();
        
        // Récupérer tous les documents avec leurs relations (seulement ceux qui existent réellement sur le disque)
        $documents = Document::with(['folder', 'committee', 'user'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function ($doc) {
                return $doc->path && Storage::disk('public')->exists($doc->path);
            })
            ->map(function($doc) {
                // Déterminer le type à partir du champ ou de l'extension
                $type = $doc->type;
                if (!$type) {
                    $filename = $doc->path ?: $doc->name;
                    $ext = $filename ? strtolower(pathinfo($filename, PATHINFO_EXTENSION)) : null;
                    $type = $ext ?: 'file';
                }
                // Déterminer la taille réelle si possible
                $size = (int) ($doc->size ?? 0);
                try {
                    if ($doc->path && Storage::disk('public')->exists($doc->path)) {
                        $size = (int) Storage::disk('public')->size($doc->path);
                    }
                } catch (\Throwable $e) {
                    $size = (int) ($doc->size ?? 0);
                }
                $publicUrl = $doc->path ? asset('storage/' . ltrim($doc->path, '/')) : null;
                // Normaliser l'ancien statut "pending_approval" vers "review"
                $status = $doc->status ?? 'draft';
                if ($status === 'pending_approval' || $status === 'pending-approval') {
                    $status = 'review';
                }

                return [
                    'id' => $doc->id,
                    'name' => $doc->name,
                    'type' => $type,
                    'size' => $size,
                    'committee' => $doc->committee_id,
                    'committee_name' => optional($doc->committee)->name,
                    'folder' => $doc->folder_id,
                    'folder_name' => optional($doc->folder)->name,
                    'folder_id' => $doc->folder_id,
                    'status' => $status,
                    'version' => $doc->version ?? '1.0',
                    'uploadDate' => $doc->created_at ? $doc->created_at->toISOString() : null,
                    'lastModified' => $doc->updated_at ? $doc->updated_at->toISOString() : null,
                    'author' => $doc->author,
                    'description' => $doc->description,
                    'tags' => $doc->tags,
                    'path' => $doc->path,
                    'url' => $publicUrl,
                    'owner' => $doc->user ? [ 'id' => $doc->user->id, 'name' => $doc->user->name ] : null,
                ];
            });

        // Calculer les statistiques réelles
        $totalDocuments = $documents->count();
        $totalSize = $documents->sum('size');

        // Notifications pour la sidebar
        $notifications = [
            [
                'id' => 1,
                'title' => 'Nouveau document ajouté',
                'message' => 'Un nouveau document a été ajouté au dossier RH',
                'isRead' => false,
                'created_at' => now()->subHours(1)
            ],
            [
                'id' => 2,
                'title' => 'Document en attente de validation',
                'message' => 'Le document "Procédure Sécurité" attend votre validation',
                'isRead' => false,
                'created_at' => now()->subHours(3)
            ],
            [
                'id' => 3,
                'title' => 'Document archivé',
                'message' => 'Le document "PV Réunion 2024" a été archivé',
                'isRead' => true,
                'created_at' => now()->subDay()
            ]
        ];

        $headerData = [
            'notifications' => $notifications,
            'user' => [
                'name' => Auth::user()->name ?? 'Utilisateur',
                'role' => Auth::user()->role ?? 'admin',
            ]
        ];

        return view('documents.index', compact('committees', 'documents', 'totalDocuments', 'totalSize', 'headerData'));
    }

    public function getCommitteesJson()
    {
        $committees = Committee::with(['folders.documents'])->get();
        
        $result = $committees->map(function($committee) {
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

            // Préparer les dossiers avec compteurs de fichiers réels uniquement (ne pas filtrer les dossiers vides)
            $folders = $committee->folders->map(function($folder) {
                $realCount = $folder->documents->filter(function ($doc) {
                    return $doc->path && Storage::disk('public')->exists($doc->path);
                })->count();
                return [
                    'id' => $folder->id,
                    'name' => $folder->name,
                    'count' => $realCount,
                ];
            })->values();

            // Total réels
            $totalDocuments = $folders->sum('count');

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
        
        return response()->json($result);
    }
    
    public function download(Document $document)
    {
        // Vérifier les permissions (optionnel)
        // if (!auth()->user()->can('download', $document)) {
        //     abort(403);
        // }
        
        // Vérifier si le fichier existe dans le stockage
        if (!$document->path || !Storage::disk('public')->exists($document->path)) {
            abort(404, 'Fichier non trouvé');
        }
        
        // Télécharger le vrai fichier
        $filePath = Storage::disk('public')->path($document->path);
        $filename = $document->name;
        
        // Déterminer le type MIME basé sur l'extension
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'txt' => 'text/plain',
        ];
        
        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        return response()->download($filePath, $filename, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }
    
    public function edit(Document $document)
    {
        // Vérifier les permissions (optionnel)
        // if (!auth()->user()->can('edit', $document)) {
        //     abort(403);
        // }
        
        // Rediriger vers une page d'édition ou retourner une vue
        return view('documents.edit', compact('document'));
    }
    
    public function share(Request $request, Document $document)
    {
        // Vérifier les permissions (optionnel)
        // if (!auth()->user()->can('share', $document)) {
        //     abort(403);
        // }
        
        $request->validate([
            'email' => 'required|email',
            'message' => 'nullable|string|max:500'
        ]);
        
        // Simuler l'envoi d'un email de partage
        $email = $request->input('email');
        $message = $request->input('message', 'Document partagé avec vous');
        
        // En production, vous utiliseriez Mail::send() ou une autre méthode d'envoi
        Log::info("Document {$document->name} partagé avec {$email}: {$message}");
        
        return response()->json([
            'success' => true,
            'message' => "Document partagé avec succès avec {$email}"
        ]);
    }
    
    public function update(Request $request, Document $document)
    {
        // Vérifier les permissions (optionnel)
        // if (!auth()->user()->can('update', $document)) {
        //     abort(403);
        // }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'author' => 'nullable|string|max:255',
            'status' => 'required|in:draft,review,approved,archived',
        ]);
        
        // Mettre à jour le document
        $document->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'author' => $request->input('author'),
            'status' => $request->input('status'),
        ]);
        
        return redirect()->route('documents.index')
            ->with('success', 'Document mis à jour avec succès');
    }
    
    public function approve(Request $request, $documentId)
    {
        try {
            $document = Document::find($documentId);
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document non trouvé'
                ], 404);
            }
            $request->validate([
                'comment' => 'nullable|string|max:500'
            ]);

            $document->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'approval_comment' => $request->input('comment')
            ]);

            if ($document->user_id) {
                \App\Models\Notification::create([
                    'user_id' => $document->user_id,
                    'type' => 'document_approved',
                    'title' => 'Document approuvé',
                    'message' => "Votre document '{$document->name}' a été approuvé.",
                    'is_read' => false,
                    'priority' => null,
                    'committee_type' => optional($document->committee)->type,
                    'data' => [
                        'document_id' => $document->id,
                        'approved_by' => Auth::id(),
                    ],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document approuvé avec succès'
            ]);
        } catch (\Throwable $e) {
            Log::error('Erreur approbation document', [
                'document_id' => isset($document) ? $document->id : $documentId,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'approbation',
            ], 500);
        }
    }
    
    public function reject(Request $request, $documentId)
    {
        try {
            $document = Document::find($documentId);
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document non trouvé'
                ], 404);
            }
            $request->validate([
                'reason' => 'required|string|max:500'
            ]);

            $document->update([
                'status' => 'rejected',
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'rejection_reason' => $request->input('reason')
            ]);

            if ($document->user_id) {
                \App\Models\Notification::create([
                    'user_id' => $document->user_id,
                    'type' => 'document_rejected',
                    'title' => 'Document rejeté',
                    'message' => "Votre document '{$document->name}' a été rejeté. Raison: {$request->input('reason')}",
                    'is_read' => false,
                    'priority' => null,
                    'committee_type' => optional($document->committee)->type,
                    'data' => [
                        'document_id' => $document->id,
                        'rejected_by' => Auth::id(),
                    ],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document rejeté avec succès'
            ]);
        } catch (\Throwable $e) {
            Log::error('Erreur rejet document', [
                'document_id' => isset($document) ? $document->id : $documentId,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet',
            ], 500);
        }
    }
    
    // Ancienne page supprimée (flux pending-approval retiré)
} 