<?php

use App\Http\Controllers\Api\InscripcionController as ApiInscripcionController;
use App\Http\Controllers\Api\TallerController as ApiTallerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Centro Cultural Casa Sur
|--------------------------------------------------------------------------
*/

Route::apiResource('talleres', ApiTallerController::class)
    ->parameters(['talleres' => 'taller']);

Route::post('/talleres/{taller}/inscripciones', [ApiInscripcionController::class, 'store'])
    ->name('api.talleres.inscripciones.store');
