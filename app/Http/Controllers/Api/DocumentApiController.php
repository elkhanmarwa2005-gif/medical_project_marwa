<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $documents = Document::where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(function($doc) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'type' => $doc->type,
                    'notes' => $doc->notes,
                    'url' => route('documents.download', $doc->id),
                    'date_formatted' => $doc->created_at->format('d/m/Y')
                ];
            });

        return response()->json($documents);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:50',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $path = $file->store('documents', 'public');

        $doc = Document::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'original_name' => $originalName,
            'file_path' => $path,
            'mime_type' => $mimeType,
            'type' => $request->type,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'message' => 'Document uploadé avec succès',
            'document' => [
                'id' => $doc->id,
                'title' => $doc->title,
                'type' => $doc->type,
                'notes' => $doc->notes,
                'url' => route('documents.download', $doc->id),
                'date_formatted' => $doc->created_at->format('d/m/Y')
            ]
        ], 201);
    }

    public function destroy(Request $request, $id)
    {
        $document = Document::where('user_id', $request->user()->id)->findOrFail($id);

        // Delete physical file
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return response()->json([
            'message' => 'Document supprimé avec succès'
        ]);
    }
}
