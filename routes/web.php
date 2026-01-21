<?php


use App\Http\Controllers\Api\VisaDossierController;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->group(function () {
    Route::get('/visa-dossiers', [VisaDossierController::class, 'index'])->withoutMiddleware('web');
    Route::get('/visa-dossiers/{id}', [VisaDossierController::class, 'show'])->withoutMiddleware('web');
    Route::post('/visa-dossiers', [VisaDossierController::class, 'store'])->withoutMiddleware('web');
    Route::put('/visa-dossiers/{id}', [VisaDossierController::class, 'update'])->withoutMiddleware('web');
    Route::delete('/visa-dossiers/{id}', [VisaDossierController::class, 'destroy'])->withoutMiddleware('web');
});
