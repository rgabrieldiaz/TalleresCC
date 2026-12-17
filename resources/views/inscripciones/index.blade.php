@extends('layouts.app')

@section('titulo', 'Inscriptos en ' . $taller->nombre . ' — Centro Cultural Casa Sur')

@section('contenido')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('talleres.index') }}" style="color: var(--ink-muted); font-size: 0.9rem;">&larr; Volver a Gestión de Talleres</a>
</div>

<div style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.75rem;">
    <div>
        <span class="badge badge-cat">{{ $taller->categoria }}</span>
        <h1 style="font-size: 2.1rem; margin-top: 0.35rem;">Inscriptos: {{ $taller->nombre }}</h1>
        <p style="color: var(--ink-muted); font-size: 0.92rem;">
            Docente: {{ $taller->docente->nombre }} · Ocupación: <strong>{{ $taller->inscripciones_count }} / {{ $taller->cupo }}</strong>
        </p>
    </div>
    <a href="{{ route('paginas.detalle', $taller) }}" class="btn btn-outline btn-sm">Ver Ficha Pública</a>
</div>

<div class="card" style="padding: 0; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
        <thead>
            <tr style="background: var(--bg-soft); border-bottom: 1px solid var(--border);">
                <th style="padding: 0.9rem 1rem;">#</th>
                <th style="padding: 0.9rem 1rem;">Alumno</th>
                <th style="padding: 0.9rem 1rem;">Email</th>
                <th style="padding: 0.9rem 1rem;">Teléfono</th>
                <th style="padding: 0.9rem 1rem;">Fecha de Inscripción</th>
                <th style="padding: 0.9rem 1rem; text-align: right;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inscripciones as $inscripcion)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.9rem 1rem; color: var(--ink-muted);">{{ $loop->iteration }}</td>
                    <td style="padding: 0.9rem 1rem;"><strong>{{ $inscripcion->nombre_alumno }}</strong></td>
                    <td style="padding: 0.9rem 1rem;">{{ $inscripcion->email }}</td>
                    <td style="padding: 0.9rem 1rem;">{{ $inscripcion->telefono ?? '—' }}</td>
                    <td style="padding: 0.9rem 1rem;">{{ $inscripcion->created_at->format('d/m/Y H:i') }}</td>
                    <td style="padding: 0.9rem 1rem; text-align: right;">
                        <form action="{{ route('inscripciones.destroy', $inscripcion) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Cancelar la inscripción de {{ $inscripcion->nombre_alumno }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline">Cancelar inscripción</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 2.5rem; text-align: center; color: var(--ink-muted);">
                        Este taller aún no tiene alumnos inscriptos.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
