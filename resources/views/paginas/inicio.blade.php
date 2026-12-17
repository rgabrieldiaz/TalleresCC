@extends('layouts.app')

@section('titulo', 'Centro Cultural Casa Sur — Inicio')

@section('contenido')
<section style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; padding: 3.5rem 2.5rem; margin-bottom: 3rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; align-items: center;">
    <div>
        <span class="badge badge-cat" style="margin-bottom: 1rem;">Ciclo de Talleres 2026</span>
        <h1 style="font-size: clamp(2.2rem, 4vw, 3.2rem); line-height: 1.1; margin-bottom: 1rem;">
            Un espacio abierto para crear, aprender y compartir oficio.
        </h1>
        <p style="color: var(--ink-muted); font-size: 1.05rem; margin-bottom: 1.75rem;">
            Artes plásticas, música popular, fotografía analógica y artes escénicas en grupos reducidos con docentes en actividad.
        </p>
        <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
            <a href="{{ route('paginas.talleres') }}" class="btn btn-primary">Explorar Talleres</a>
            <a href="{{ route('paginas.contacto') }}" class="btn btn-outline">Horarios y Ubicación</a>
        </div>
    </div>
    <div style="background: var(--bg-soft); border-radius: 10px; padding: 2rem; border: 1px solid var(--border);">
        <h3 style="font-size: 1.4rem; margin-bottom: 0.75rem;">Inscripciones Abiertas</h3>
        <p style="color: var(--ink-muted); font-size: 0.92rem; margin-bottom: 1rem;">
            Elegí tu taller, consultá los cupos disponibles en tiempo real y reservá tu lugar sin trámites presenciales.
        </p>
        <ul style="list-style: none; font-size: 0.9rem; color: var(--ink); display: grid; gap: 0.5rem;">
            <li>✓ Grupos de 5 a 30 participantes</li>
            <li>✓ Materiales iniciales incluidos según disciplina</li>
            <li>✓ Lunes a Sábados en San Telmo</li>
        </ul>
    </div>
</section>

<section>
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 2rem;">Próximos Talleres</h2>
            <p style="color: var(--ink-muted); font-size: 0.95rem;">Selección de propuestas con inicio próximo.</p>
        </div>
        <a href="{{ route('paginas.talleres') }}" style="color: var(--accent); font-weight: 600; font-size: 0.92rem;">Ver todos los talleres &rarr;</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        @foreach($destacados as $taller)
            <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <span class="badge badge-cat">{{ $taller->categoria }}</span>
                        @if($taller->cupos_disponibles > 0)
                            <span class="badge badge-ok">{{ $taller->cupos_disponibles }} cupos libres</span>
                        @else
                            <span class="badge badge-full">Completo</span>
                        @endif
                    </div>
                    <h3 style="font-size: 1.4rem; margin-bottom: 0.4rem;">{{ $taller->nombre }}</h3>
                    <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 0.75rem;">{{ Str::limit($taller->descripcion, 100) }}</p>
                    <p style="font-size: 0.85rem; color: var(--ink-muted);">
                        <strong>Docente:</strong> {{ $taller->docente->nombre }}<br>
                        <strong>Cursada:</strong> {{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} hs ({{ $taller->duracion_minutos }} min)
                    </p>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.9rem; border-top: 1px solid var(--border);">
                    <strong style="font-size: 1.1rem;">${{ number_format($taller->precio, 0, ',', '.') }}</strong>
                    <a href="{{ route('paginas.detalle', $taller) }}" class="btn btn-dark btn-sm">Ver detalle</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
