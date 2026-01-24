<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisaDossier;
use App\Models\VisaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisaFileController extends Controller
{
    /**
     * Liste des fichiers d'un dossier
     */
    public function index(VisaDossier $dossier)
    {
        $files = $dossier->files()->get()->map(function ($file) {
            return [
                'id'        => $file->id,
                'file_name' => $file->original_name,
                'url'       => url('storage/' . str_replace('public/', '', $file->path)),
                'size'      => $file->size,
                'mime_type' => $file->mime_type,
            ];
        });

        return response()->json($files);
    }

    /**
     * Upload d'un fichier pour un dossier
     */
    public function store(Request $request, VisaDossier $dossier)
    {
        //dd($dossier->id, $request->all(), $request->file('file'));
        // Validation
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096', // 4MB max
        ]);

        $file = $request->file('file');

        // Stocker le fichier avec un nom unique
        $path = $file->storeAs(
            'visa_files',                // chemin relatif au disque
            uniqid() . '_' . $file->getClientOriginalName(),
            'public'                     // <-- spécifie le disque public
        );

        // Créer l'enregistrement en DB
        $visaFile = VisaFile::create([
            'visa_dossier_id' => $dossier->id,
            'original_name'   => $file->getClientOriginalName(),
            'path'            => $path,
            'mime_type'       => $file->getClientMimeType(),  // PDF, PNG, etc
            'size'            => $file->getSize(),           // en bytes
        ]);

        return response()->json([
            'id' => $visaFile->id,
            'file_name' => $visaFile->original_name,
            'url' => Storage::url($visaFile->path),
            'size' => Storage::url($visaFile->size),
        ], 201);
    }

    /**
     * Supprimer un fichier
     */
    public function destroy(VisaFile $file)
    {
        // Supprimer le fichier du disque
        if (Storage::exists($file->path)) {
            Storage::delete($file->path);
        }

        // Supprimer en base
        $file->delete();

        return response()->json([
            'message' => 'File deleted successfully'
        ]);
    }
}
