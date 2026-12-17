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
        <article class="card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
            <div style="position: relative; height: 190px; background: var(--bg-soft);">
                <img src="{{ $taller->imagen_url }}" alt="{{ $taller->nombre }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                <span class="badge {{ $taller->cupos_disponibles > 0 ? 'badge-ok' : 'badge-full' }}" style="position: absolute; top: 0.85rem; right: 0.85rem;">
                    {{ $taller->cupos_disponibles > 0 ? $taller->cupos_disponibles . ' / ' . $taller->cupo . ' disponibles' : 'Sin cupo (Completo)' }}
                </span>
            </div>
            <div style="padding: 1.35rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                <div>
                    <span class="badge badge-cat" style="margin-bottom: 0.5rem;">{{ $taller->categoria }}</span>
                    <h2 style="font-size: 1.45rem; margin-bottom: 0.45rem;">{{ $taller->nombre }}</h2>
                    <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 0.9rem;">{{ $taller->descripcion }}</p>
                    <div style="font-size: 0.85rem; color: var(--ink-muted); display: grid; gap: 0.25rem;">
                        <span><strong>Docente:</strong> {{ $taller->docente->nombre }}</span>
                        <span><strong>Horario:</strong> {{ $taller->dia_semana }} {{ substr($taller->hora_inicio, 0, 5) }} hs ({{ $taller->duracion_minutos }} min)</span>
                        <span><strong>Inicio:</strong> {{ $taller->fecha_inicio->format('d/m/Y') }}</span>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.9rem; border-top: 1px solid var(--border);">
                    <strong style="font-size: 1.15rem;">${{ number_format($taller->precio, 0, ',', '.') }}</strong>
                    <a href="{{ route('paginas.detalle', $taller) }}" class="btn btn-primary btn-sm">
                        {{ $taller->cupos_disponibles > 0 ? 'Ver programa e inscribirme' : 'Ver detalle' }}
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <p style="color: var(--ink-muted);">No hay talleres disponibles en esta categoría.</p>
        </div>
    @endforelse
</div>
@endsection
