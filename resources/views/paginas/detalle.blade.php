@extends('layouts.app')

@section('titulo', $taller->nombre . ' — Centro Cultural Casa Sur')

@section('contenido')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('paginas.talleres') }}" style="color: var(--ink-muted); font-size: 0.9rem;">&larr; Volver al catálogo</a>
</div>

<div style="display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(300px, 1fr); gap: 2rem; align-items: start;">
    <!-- Columna Izquierda: Banner, Info y Programa -->
    <div style="display: grid; gap: 1.5rem;">
        <div class="card" style="padding: 0; overflow: hidden;">
            <div style="position: relative; height: 280px; background: var(--bg-soft);">
                <img src="{{ $taller->imagen_url }}" alt="{{ $taller->nombre }}" style="width: 100%; height: 100%; object-fit: cover;">
                <div style="position: absolute; top: 1rem; left: 1rem; display: flex; gap: 0.5rem;">
                    <span class="badge badge-cat">{{ $taller->categoria }}</span>
                    @if($taller->cupos_disponibles > 0)
                        <span class="badge badge-ok">{{ $taller->cupos_disponibles }} cupos disponibles</span>
                    @else
                        <span class="badge badge-full">Taller Completo</span>
                    @endif
                </div>
            </div>

            <div style="padding: 1.75rem;">
                <h1 style="font-size: 2.25rem; line-height: 1.15; margin-bottom: 0.75rem;">{{ $taller->nombre }}</h1>
                <p style="color: var(--ink-muted); margin-bottom: 1.5rem; font-size: 1rem;">{{ $taller->descripcion }}</p>

                <div style="background: var(--bg-soft); border-radius: 8px; padding: 1.25rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0.75rem; font-size: 0.9rem;">
                    <div><strong>Docente:</strong> {{ $taller->docente->nombre }}</div>
                    <div><strong>Especialidad:</strong> {{ $taller->docente->especialidad }}</div>
                    <div><strong>Día y horario:</strong> {{ $taller->dia_semana }} {{ substr($taller->hora_inicio, 0, 5) }} hs</div>
                    <div><strong>Duración:</strong> {{ $taller->duracion_minutos }} minutos</div>
                    <div><strong>Inicio:</strong> {{ $taller->fecha_inicio->format('d/m/Y') }}</div>
                    <div><strong>Ocupación:</strong> {{ $taller->inscripciones_count }} / {{ $taller->cupo }} inscriptos</div>
                </div>
            </div>
        </div>

        <!-- Programa del Taller -->
        <div class="card">
            <h2 style="font-size: 1.75rem; margin-bottom: 0.35rem;">Programa del Taller — ¿Qué vas a aprender?</h2>
            <p style="color: var(--ink-muted); font-size: 0.9rem; margin-bottom: 1.25rem;">Recorrido cuatrimestral teórico-práctico con seguimiento personalizado.</p>

            <div style="display: grid; gap: 0.85rem; margin-bottom: 1.25rem;">
                @foreach($taller->programa['modulos'] as $modulo)
                    <div style="border-left: 3px solid var(--accent); padding: 0.65rem 1rem; background: var(--bg-paper); border-radius: 0 6px 6px 0;">
                        <strong style="display: block; font-size: 0.95rem; margin-bottom: 0.2rem;">{{ $modulo['titulo'] }}</strong>
                        <span style="font-size: 0.86rem; color: var(--ink-muted);">{{ $modulo['detalle'] }}</span>
                    </div>
                @endforeach
            </div>

            <div style="background: var(--sage-soft); color: var(--sage); padding: 0.85rem 1rem; border-radius: 8px; font-size: 0.88rem;">
                <strong>Materiales y equipamiento:</strong> {{ $taller->programa['materiales'] }}
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Formulario de Inscripción -->
    <div class="card" style="position: sticky; top: 92px;">
        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 0.5rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border);">
            <span style="font-size: 0.88rem; color: var(--ink-muted);">Arancel mensual</span>
            <strong style="font-size: 1.5rem; color: var(--accent);">${{ number_format($taller->precio, 2, ',', '.') }}</strong>
        </div>

        <h2 style="font-size: 1.65rem; margin-top: 0.75rem; margin-bottom: 0.35rem;">Inscripción en Línea</h2>
        <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 1.25rem;">Completá tus datos para reservar tu vacante en este taller.</p>

        @if($taller->cupos_disponibles <= 0)
            <div class="alert alert-error" style="margin-bottom: 1rem;">
                Este taller alcanzó su cupo máximo ({{ $taller->cupo }}/{{ $taller->cupo }}). No admite nuevas inscripciones por el momento.
            </div>
        @endif

        <form action="{{ route('inscripciones.store', $taller) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nombre_alumno" class="form-label">Nombre y Apellido *</label>
                <input type="text" id="nombre_alumno" name="nombre_alumno" class="form-control @error('nombre_alumno') is-invalid @enderror" value="{{ old('nombre_alumno') }}" placeholder="Ej. Sofía Martínez" required>
                @error('nombre_alumno') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Correo Electrónico *</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="sofia@ejemplo.com" required>
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="telefono" class="form-label">Teléfono (Opcional)</label>
                <input type="text" id="telefono" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono') }}" placeholder="11 5555-1234">
                @error('telefono') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                Confirmar Inscripción
            </button>
        </form>
    </div>
</div>
@endsection
