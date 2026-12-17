<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaginaController extends Controller
{
    public function inicio(): View
    {
        $destacados = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('fecha_inicio')
            ->take(3)
            ->get();

        return view('paginas.inicio', compact('destacados'));
    }

    public function talleres(Request $request): View
    {
        $categoriaActiva = $request->query('categoria');
        $categorias = Taller::select('categoria')->distinct()->orderBy('categoria')->pluck('categoria');

        $query = Taller::with('docente')->withCount('inscripciones')->orderBy('fecha_inicio');

        if ($categoriaActiva) {
            $query->where('categoria', $categoriaActiva);
        }

        $talleres = $query->get();

        return view('paginas.talleres', compact('talleres', 'categorias', 'categoriaActiva'));
    }

    public function detalle(Taller $taller): View
    {
        $taller->load('docente')->loadCount('inscripciones');

        return view('paginas.detalle', compact('taller'));
    }

    public function contacto(): View
    {
        return view('paginas.contacto');
    }
}
