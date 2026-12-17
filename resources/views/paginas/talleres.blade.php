@extends('layouts.app')

@section('titulo', 'Catálogo de Talleres — Centro Cultural Casa Sur')

@section('contenido')
<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.4rem; margin-bottom: 0.4rem;">Catálogo de Talleres</h1>
    <p style="color: var(--ink-muted);">Filtrá por disciplina para encontrar tu próximo espacio de formación.</p>
</div>

<!-- Filtro por categoría -->
<div style="display: flex; gap: 0.6rem; flex-wrap: wrap; margin-bottom: 2rem;">
    <a href="{{ route('paginas.talleres') }}" class="btn btn-sm {{ !$categoriaActiva ? 'btn-primary' : 'btn-outline' }}">
        Todas las categorías
    </a>
    @foreach($categorias as $cat)
        <a href="{{ route('paginas.talleres', ['categoria' => $cat]) }}" class="btn btn-sm {{ $categoriaActiva === $cat ? 'btn-primary' : 'btn-outline' }}">
            {{ $cat }}
        </a>
    @endforeach
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 1.5rem;">
    @forelse($talleres as $taller)
        <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <span class="badge badge-cat">{{ $taller->categoria }}</span>
                    @if($taller->cupos_disponibles > 0)
                        <span class="badge badge-ok">{{ $taller->cupos_disponibles }} / {{ $taller->cupo }} disponibles</span>
                    @else
                        <span class="badge badge-full">Sin cupo (Completo)</span>
                    @endif
                </div>
                <h2 style="font-size: 1.45rem; margin-bottom: 0.45rem;">{{ $taller->nombre }}</h2>
                <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 0.9rem;">{{ $taller->descripcion }}</p>
                <div style="font-size: 0.85rem; color: var(--ink-muted); display: grid; gap: 0.25rem;">
                    <span><strong>Docente:</strong> {{ $taller->docente->nombre }}</span>
                    <span><strong>Horario:</strong> {{ $taller->dia_semana }} {{ substr($taller->hora_inicio, 0, 5) }} hs</span>
                    <span><strong>Inicio:</strong> {{ $taller->fecha_inicio->format('d/m/Y') }}</span>
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.9rem; border-top: 1px solid var(--border);">
                <strong style="font-size: 1.15rem;">${{ number_format($taller->precio, 0, ',', '.') }}</strong>
                <a href="{{ route('paginas.detalle', $taller) }}" class="btn btn-primary btn-sm">
                    {{ $taller->cupos_disponibles > 0 ? 'Inscribirme' : 'Ver detalle' }}
                </a>
            </div>
        </article>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <p style="color: var(--ink-muted);">No hay talleres disponibles en esta categoría.</p>
        </div>
    @endforelse
</div>
@endsection
