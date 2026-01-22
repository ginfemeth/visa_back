<?php


use App\Http\Controllers\Api\VisaDossierController;
use App\Http\Controllers\Api\VisaFileController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {

    // Routes VisaDossier
    Route::get('/visa-dossiers', [VisaDossierController::class, 'index'])->withoutMiddleware('web');
    Route::get('/visa-dossiers/{id}', [VisaDossierController::class, 'show'])->withoutMiddleware('web');
    Route::post('/visa-dossiers', [VisaDossierController::class, 'store'])->withoutMiddleware('web');
    Route::put('/visa-dossiers/{id}', [VisaDossierController::class, 'update'])->withoutMiddleware('web');
    Route::delete('/visa-dossiers/{id}', [VisaDossierController::class, 'destroy'])->withoutMiddleware('web');

    // Routes fichiers liées aux dossiers
    Route::prefix('visa-dossiers')->group(function () {
        Route::post('{dossier}/files', [VisaFileController::class, 'store'])->withoutMiddleware('web');
        Route::get('{dossier}/files', [VisaFileController::class, 'index'])->withoutMiddleware('web');
        Route::delete('files/{file}', [VisaFileController::class, 'destroy'])->withoutMiddleware('web');
    });

});
