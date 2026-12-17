@extends('layouts.app')

@section('titulo', 'Editar Taller — Centro Cultural Casa Sur')

@section('contenido')
<div style="max-width: 760px; margin: 0 auto;">
    <div style="margin-bottom: 1.25rem;">
        <a href="{{ route('talleres.index') }}" style="color: var(--ink-muted); font-size: 0.9rem;">&larr; Volver a Gestión</a>
    </div>

    <div class="card">
        <h1 style="font-size: 2rem; margin-bottom: 1.5rem;">Editar Taller: {{ $taller->nombre }}</h1>

        <form action="{{ route('talleres.update', $taller) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nombre" class="form-label">Nombre del Taller *</label>
                <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $taller->nombre) }}" required>
                @error('nombre') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="categoria" class="form-label">Categoría *</label>
                    <select id="categoria" name="categoria" class="form-control @error('categoria') is-invalid @enderror" required>
                        @foreach(['Artes Plásticas', 'Música', 'Fotografía', 'Artes Escénicas'] as $cat)
                            <option value="{{ $cat }}" {{ old('categoria', $taller->categoria) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('categoria') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="docente_id" class="form-label">Docente *</label>
                    <select id="docente_id" name="docente_id" class="form-control @error('docente_id') is-invalid @enderror" required>
                        @foreach($docentes as $docente)
                            <option value="{{ $docente->id }}" {{ old('docente_id', $taller->docente_id) == $docente->id ? 'selected' : '' }}>
                                {{ $docente->nombre }} ({{ $docente->especialidad }})
                            </option>
                        @endforeach
                    </select>
                    @error('docente_id') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $taller->descripcion) }}</textarea>
                @error('descripcion') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="dia_semana" class="form-label">Día *</label>
                    <select id="dia_semana" name="dia_semana" class="form-control @error('dia_semana') is-invalid @enderror" required>
                        @foreach(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'] as $dia)
                            <option value="{{ $dia }}" {{ old('dia_semana', $taller->dia_semana) === $dia ? 'selected' : '' }}>{{ $dia }}</option>
                        @endforeach
                    </select>
                    @error('dia_semana') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="hora_inicio" class="form-label">Hora de Inicio *</label>
                    <input type="time" id="hora_inicio" name="hora_inicio" class="form-control @error('hora_inicio') is-invalid @enderror" value="{{ old('hora_inicio', substr($taller->hora_inicio, 0, 5)) }}" required>
                    @error('hora_inicio') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="duracion_minutos" class="form-label">Duración (min) *</label>
                    <input type="number" id="duracion_minutos" name="duracion_minutos" min="30" max="240" class="form-control @error('duracion_minutos') is-invalid @enderror" value="{{ old('duracion_minutos', $taller->duracion_minutos) }}" required>
                    @error('duracion_minutos') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label for="cupo" class="form-label">Cupo Máximo (1-30) *</label>
                    <input type="number" id="cupo" name="cupo" min="1" max="30" class="form-control @error('cupo') is-invalid @enderror" value="{{ old('cupo', $taller->cupo) }}" required>
                    @error('cupo') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="precio" class="form-label">Precio ($) *</label>
                    <input type="number" id="precio" name="precio" step="0.01" min="0" class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio', $taller->precio) }}" required>
                    @error('precio') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="fecha_inicio" class="form-label">Fecha de Inicio *</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" value="{{ old('fecha_inicio', $taller->fecha_inicio->format('Y-m-d')) }}" required>
                    @error('fecha_inicio') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1rem;">
                <a href="{{ route('talleres.index') }}" class="btn btn-outline">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar Taller</button>
            </div>
        </form>
    </div>
</div>
@endsection
