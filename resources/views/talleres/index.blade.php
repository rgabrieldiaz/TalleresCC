@extends('layouts.app')

@section('titulo', 'Gestión de Talleres — Centro Cultural Casa Sur')

@section('contenido')
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.75rem;">
    <div>
        <h1 style="font-size: 2.2rem;">Gestión de Talleres</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">Administración de oferta cultural, cupos e inscriptos.</p>
    </div>
    <a href="{{ route('talleres.create') }}" class="btn btn-primary">+ Nuevo Taller</a>
</div>

<div class="card" style="padding: 0; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
        <thead>
            <tr style="background: var(--bg-soft); border-bottom: 1px solid var(--border);">
                <th style="padding: 0.9rem 1rem;">Taller</th>
                <th style="padding: 0.9rem 1rem;">Docente</th>
                <th style="padding: 0.9rem 1rem;">Horario</th>
                <th style="padding: 0.9rem 1rem;">Inscriptos / Cupo</th>
                <th style="padding: 0.9rem 1rem;">Precio</th>
                <th style="padding: 0.9rem 1rem; text-align: right;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($talleres as $taller)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.9rem 1rem;">
                        <strong>{{ $taller->nombre }}</strong><br>
                        <span style="font-size: 0.78rem; color: var(--ink-muted);">{{ $taller->categoria }}</span>
                    </td>
                    <td style="padding: 0.9rem 1rem;">{{ $taller->docente->nombre }}</td>
                    <td style="padding: 0.9rem 1rem;">
                        {{ $taller->dia_semana }} {{ substr($taller->hora_inicio, 0, 5) }} hs<br>
                        <span style="font-size: 0.78rem; color: var(--ink-muted);">Inicio: {{ $taller->fecha_inicio->format('d/m/Y') }}</span>
                    </td>
                    <td style="padding: 0.9rem 1rem;">
                        @if($taller->cupos_disponibles === 0)
                            <span class="badge badge-full">{{ $taller->inscripciones_count }} / {{ $taller->cupo }} (Completo)</span>
                        @else
                            <span class="badge badge-ok">{{ $taller->inscripciones_count }} / {{ $taller->cupo }}</span>
                        @endif
                    </td>
                    <td style="padding: 0.9rem 1rem;">${{ number_format($taller->precio, 0, ',', '.') }}</td>
                    <td style="padding: 0.9rem 1rem; text-align: right; white-space: nowrap;">
                        <a href="{{ route('inscripciones.index', $taller) }}" class="btn btn-outline btn-sm">Inscriptos</a>
                        <a href="{{ route('talleres.edit', $taller) }}" class="btn btn-outline btn-sm">Editar</a>
                        <form action="{{ route('talleres.destroy', $taller) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Eliminar el taller {{ $taller->nombre }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 2rem; text-align: center; color: var(--ink-muted);">No hay talleres cargados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
