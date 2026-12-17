@extends('layouts.app')

@section('titulo', $taller->nombre . ' — Centro Cultural Casa Sur')

@section('contenido')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('paginas.talleres') }}" style="color: var(--ink-muted); font-size: 0.9rem;">&larr; Volver al catálogo</a>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; align-items: start;">
    <!-- Información del Taller -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <span class="badge badge-cat">{{ $taller->categoria }}</span>
            @if($taller->cupos_disponibles > 0)
                <span class="badge badge-ok">{{ $taller->cupos_disponibles }} cupos disponibles</span>
            @else
                <span class="badge badge-full">Taller Completo</span>
            @endif
        </div>

        <h1 style="font-size: 2.2rem; line-height: 1.15; margin-bottom: 0.85rem;">{{ $taller->nombre }}</h1>
        <p style="color: var(--ink-muted); margin-bottom: 1.5rem;">{{ $taller->descripcion }}</p>

        <div style="background: var(--bg-soft); border-radius: 8px; padding: 1.25rem; display: grid; gap: 0.6rem; font-size: 0.92rem;">
            <div><strong>Docente a cargo:</strong> {{ $taller->docente->nombre }} ({{ $taller->docente->especialidad }})</div>
            <div><strong>Día y horario:</strong> {{ $taller->dia_semana }} a las {{ substr($taller->hora_inicio, 0, 5) }} hs</div>
            <div><strong>Duración:</strong> {{ $taller->duracion_minutos }} minutos por encuentro</div>
            <div><strong>Fecha de inicio:</strong> {{ $taller->fecha_inicio->format('d/m/Y') }}</div>
            <div><strong>Cupo total:</strong> {{ $taller->cupo }} lugares ({{ $taller->inscripciones_count }} inscriptos)</div>
            <div><strong>Arancel mensual:</strong> <span style="font-size: 1.15rem; font-weight: 700; color: var(--accent);">${{ number_format($taller->precio, 2, ',', '.') }}</span></div>
        </div>
    </div>

    <!-- Formulario de Inscripción -->
    <div class="card">
        <h2 style="font-size: 1.65rem; margin-bottom: 0.35rem;">Formulario de Inscripción</h2>
        <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 1.5rem;">Completá tus datos para reservar tu vacante en este taller.</p>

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
