<?php

use App\Http\Controllers\Api\VisaDossierController;
use App\Http\Controllers\Api\VisaFileController;
use Illuminate\Support\Facades\Route;


// Routes VisaDossier
Route::get('/visa-dossiers', [VisaDossierController::class, 'index']);
Route::get('/visa-dossiers/{id}', [VisaDossierController::class, 'show']);
Route::post('/visa-dossiers', [VisaDossierController::class, 'store']);
Route::put('/visa-dossiers/{id}', [VisaDossierController::class, 'update']);
Route::delete('/visa-dossiers/{id}', [VisaDossierController::class, 'destroy']);

// Routes fichiers liées aux dossiers
Route::prefix('visa-dossiers')->group(function () {
    Route::post('{dossier}/files', [VisaFileController::class, 'store']);
    Route::get('{dossier}/files', [VisaFileController::class, 'index']);
});

Route::delete('visa-dossiers/files/{file}', [VisaFileController::class, 'destroy']);
Route::get('/ping', fn () => response()->json(['ok' => true]));
