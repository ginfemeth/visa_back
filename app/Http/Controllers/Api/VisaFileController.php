<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VisaDossier;
use App\Models\VisaFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VisaFileController extends Controller
{
    /**
     * Upload a file for a specific VisaDossier
     */
    public function store(Request $request, $dossierId)
    {
        // Vérifier que le dossier existe
        $dossier = VisaDossier::find($dossierId);
        if (!$dossier) {
            return response()->json(['error' => 'Dossier not found'], 404);
        }

        // Validation du fichier
        $request->validate([
            'file' => 'required|file|max:4096|mimes:pdf,jpg,jpeg,png',
        ]);

        $file = $request->file('file');

        // Générer un nom unique
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Stocker le fichier dans storage/app/uploads
        $path = $file->storeAs('uploads', $filename);

        // Créer l'enregistrement en DB
        $visaFile = $dossier->files()->create([
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return response()->json([
            'message' => 'File uploaded successfully',
            'file' => $visaFile
        ]);
    }

    /**
     * Delete a file
     */
    public function destroy($id)
    {
        $file = VisaFile::find($id);
        if (!$file) {
            return response()->json(['error' => 'File not found'], 404);
        }

        // Supprimer le fichier physique
        Storage::delete($file->path);

        // Supprimer l'enregistrement en DB
        $file->delete();

        return response()->json(['message' => 'File deleted successfully']);
    }
}
