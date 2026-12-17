<?php

use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\TallerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Centro Cultural Casa Sur
|--------------------------------------------------------------------------
*/

// Páginas Públicas
Route::get('/', [PaginaController::class, 'inicio'])->name('paginas.inicio');
Route::get('/talleres', [PaginaController::class, 'talleres'])->name('paginas.talleres');
Route::get('/talleres/{taller}', [PaginaController::class, 'detalle'])->name('paginas.detalle');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('paginas.contacto');

// Gestión de Talleres (ABM completo)
Route::resource('gestion/talleres', TallerController::class)
    ->parameters(['talleres' => 'taller'])
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

// Inscripciones
Route::get('/gestion/talleres/{taller}/inscripciones', [InscripcionController::class, 'index'])
    ->name('inscripciones.index');
Route::post('/talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])
    ->name('inscripciones.store');
Route::delete('/inscripciones/{inscripcion}', [InscripcionController::class, 'destroy'])
    ->name('inscripciones.destroy');
