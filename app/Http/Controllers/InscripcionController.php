<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInscripcionRequest;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InscripcionController extends Controller
{
    public function index(Taller $taller): View
    {
        $taller->load('docente')->loadCount('inscripciones');
        $inscripciones = $taller->inscripciones()->orderBy('created_at', 'asc')->get();

        return view('inscripciones.index', compact('taller', 'inscripciones'));
    }

    public function store(StoreInscripcionRequest $request, Taller $taller): RedirectResponse
    {
        $inscripcion = $taller->inscripciones()->create($request->validated());

        return redirect()->route('paginas.detalle', $taller)
            ->with('success', "¡Inscripción confirmada para {$inscripcion->nombre_alumno} en \"{$taller->nombre}\"!");
    }

    public function destroy(Inscripcion $inscripcion): RedirectResponse
    {
        $taller = $inscripcion->taller;
        $nombre = $inscripcion->nombre_alumno;
        $inscripcion->delete();

        return redirect()->route('inscripciones.index', $taller)
            ->with('success', "Se canceló la inscripción de {$nombre}.");
    }
}
