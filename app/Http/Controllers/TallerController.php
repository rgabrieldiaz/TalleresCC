<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTallerRequest;
use App\Http\Requests\UpdateTallerRequest;
use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TallerController extends Controller
{
    public function index(): View
    {
        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('fecha_inicio')
            ->get();

        return view('talleres.index', compact('talleres'));
    }

    public function create(): View
    {
        $docentes = Docente::orderBy('nombre')->get();

        return view('talleres.create', compact('docentes'));
    }

    public function store(StoreTallerRequest $request): RedirectResponse
    {
        $taller = Taller::create($request->validated());

        return redirect()->route('talleres.index')
            ->with('success', "Taller \"{$taller->nombre}\" creado correctamente.");
    }

    public function edit(Taller $taller): View
    {
        $docentes = Docente::orderBy('nombre')->get();

        return view('talleres.edit', compact('taller', 'docentes'));
    }

    public function update(UpdateTallerRequest $request, Taller $taller): RedirectResponse
    {
        $taller->update($request->validated());

        return redirect()->route('talleres.index')
            ->with('success', "Taller \"{$taller->nombre}\" actualizado correctamente.");
    }

    /**
     * RN-04: No se puede eliminar un taller que tenga inscripciones.
     */
    public function destroy(Taller $taller): RedirectResponse
    {
        if ($taller->inscripciones()->exists()) {
            return redirect()->route('talleres.index')
                ->with('error', "No se puede eliminar el taller \"{$taller->nombre}\" porque tiene alumnos inscriptos.");
        }

        $nombre = $taller->nombre;
        $taller->delete();

        return redirect()->route('talleres.index')
            ->with('success', "Taller \"{$nombre}\" eliminado correctamente.");
    }
}
