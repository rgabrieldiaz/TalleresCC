@extends('layouts.app')

@section('titulo', 'Centro Cultural Casa Sur — Inicio')

@push('estilos')
<style>
    .hero-slider {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        height: 440px;
        margin-bottom: 3rem;
        border: 1px solid var(--border);
        background: #1C1917;
    }
    .slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.6s ease;
        display: flex;
        align-items: flex-end;
    }
    .slide.active { opacity: 1; z-index: 2; }
    .slide img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .slide-overlay {
        position: relative;
        z-index: 3;
        width: 100%;
        padding: 3rem 2.5rem 2.5rem;
        background: linear-gradient(180deg, rgba(28,25,23,0.05) 0%, rgba(28,25,23,0.72) 45%, rgba(28,25,23,0.92) 100%);
        color: #FAF7F2;
    }
    .slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 5;
        background: rgba(255,255,255,0.9);
        color: var(--ink);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 1.2rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.25);
    }
    .slider-btn:hover { background: #fff; color: var(--accent); }
    .slider-prev { left: 1rem; }
    .slider-next { right: 1rem; }
    .slider-dots {
        position: absolute;
        bottom: 1.1rem;
        right: 2rem;
        z-index: 5;
        display: flex;
        gap: 0.5rem;
    }
    .slider-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255,255,255,0.4);
        border: none;
        cursor: pointer;
    }
    .slider-dot.active { background: var(--accent); transform: scale(1.2); }
    .taller-card {
        padding: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .taller-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(28,25,23,0.08);
    }
    .taller-thumb {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: var(--bg-soft);
    }
    .taller-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .taller-thumb .badge-float {
        position: absolute;
        top: 0.85rem;
        right: 0.85rem;
    }
</style>
@endpush

@section('contenido')
<!-- Hero Slider Fotográfico -->
<section class="hero-slider" id="heroSlider">
    <div class="slide active">
        <img src="https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=1400&q=80&auto=format&fit=crop" alt="Taller de Cerámica en Casa Sur">
        <div class="slide-overlay">
            <span class="badge" style="background: var(--accent); color: #fff; margin-bottom: 0.75rem;">Ciclo de Talleres 2026</span>
            <h1 style="font-size: clamp(2rem, 4vw, 3.1rem); line-height: 1.1; margin-bottom: 0.65rem;">
                Un espacio abierto para crear, aprender y compartir oficio.
            </h1>
            <p style="max-width: 640px; color: #E5DDD3; font-size: 1rem; margin-bottom: 1.25rem;">
                Artes plásticas, música popular, fotografía analógica y artes escénicas en grupos reducidos en San Telmo.
            </p>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <a href="{{ route('paginas.talleres') }}" class="btn btn-primary">Explorar Talleres</a>
                <a href="{{ route('paginas.contacto') }}" class="btn btn-outline" style="color: #fff; border-color: rgba(255,255,255,0.5);">Cómo Llegar</a>
            </div>
        </div>
    </div>

    <div class="slide">
        <img src="https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=1400&q=80&auto=format&fit=crop" alt="Talleres de Música en Casa Sur">
        <div class="slide-overlay">
            <span class="badge" style="background: var(--sage); color: #fff; margin-bottom: 0.75rem;">Música & Ensambles</span>
            <h2 style="font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; margin-bottom: 0.65rem;">
                Guitarra criolla, percusión rioplatense y canto colectivo.
            </h2>
            <p style="max-width: 640px; color: #E5DDD3; font-size: 1rem; margin-bottom: 1.25rem;">
                Aprendé haciendo música en conjunto con docentes en actividad y salas equipadas.
            </p>
            <a href="{{ route('paginas.talleres', ['categoria' => 'Música']) }}" class="btn btn-primary">Ver Talleres de Música</a>
        </div>
    </div>

    <div class="slide">
        <img src="https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=1400&q=80&auto=format&fit=crop" alt="Laboratorio de Fotografía Analógica">
        <div class="slide-overlay">
            <span class="badge" style="background: var(--accent); color: #fff; margin-bottom: 0.75rem;">Fotografía & Cuarto Oscuro</span>
            <h2 style="font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; margin-bottom: 0.65rem;">
                Revelado analógico, retrato documental y cianotipia.
            </h2>
            <p style="max-width: 640px; color: #E5DDD3; font-size: 1rem; margin-bottom: 1.25rem;">
                Salidas prácticas por el casco histórico y laboratorio propio para tus copias en papel.
            </p>
            <a href="{{ route('paginas.talleres', ['categoria' => 'Fotografía']) }}" class="btn btn-primary">Ver Talleres de Fotografía</a>
        </div>
    </div>

    <button class="slider-btn slider-prev" type="button" onclick="moverSlide(-1)" aria-label="Anterior">&#8249;</button>
    <button class="slider-btn slider-next" type="button" onclick="moverSlide(1)" aria-label="Siguiente">&#8250;</button>

    <div class="slider-dots">
        <button class="slider-dot active" type="button" onclick="irSlide(0)" aria-label="Slide 1"></button>
        <button class="slider-dot" type="button" onclick="irSlide(1)" aria-label="Slide 2"></button>
        <button class="slider-dot" type="button" onclick="irSlide(2)" aria-label="Slide 3"></button>
    </div>
</section>

<!-- Próximos Talleres -->
<section style="margin-bottom: 3.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 style="font-size: 2.1rem;">Próximos Talleres</h2>
            <p style="color: var(--ink-muted); font-size: 0.95rem;">Propuestas destacadas con inscripción abierta en línea.</p>
        </div>
        <a href="{{ route('paginas.talleres') }}" style="color: var(--accent); font-weight: 600; font-size: 0.92rem;">Ver todos los talleres &rarr;</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        @foreach($destacados as $taller)
            <article class="card taller-card">
                <div class="taller-thumb">
                    <img src="{{ $taller->imagen_url }}" alt="{{ $taller->nombre }}" loading="lazy">
                    <span class="badge badge-float {{ $taller->cupos_disponibles > 0 ? 'badge-ok' : 'badge-full' }}">
                        {{ $taller->cupos_disponibles > 0 ? $taller->cupos_disponibles . ' cupos libres' : 'Completo' }}
                    </span>
                </div>
                <div style="padding: 1.35rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                    <div>
                        <span class="badge badge-cat" style="margin-bottom: 0.55rem;">{{ $taller->categoria }}</span>
                        <h3 style="font-size: 1.4rem; margin-bottom: 0.4rem;">{{ $taller->nombre }}</h3>
                        <p style="color: var(--ink-muted); font-size: 0.88rem; margin-bottom: 0.75rem;">{{ Str::limit($taller->descripcion, 95) }}</p>
                        <p style="font-size: 0.84rem; color: var(--ink-muted);">
                            <strong>Docente:</strong> {{ $taller->docente->nombre }}<br>
                            <strong>Cursada:</strong> {{ $taller->dia_semana }} · {{ substr($taller->hora_inicio, 0, 5) }} hs ({{ $taller->duracion_minutos }} min)
                        </p>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 0.85rem; border-top: 1px solid var(--border);">
                        <strong style="font-size: 1.15rem;">${{ number_format($taller->precio, 0, ',', '.') }}</strong>
                        <a href="{{ route('paginas.detalle', $taller) }}" class="btn btn-dark btn-sm">Ver programa e inscribirme</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- Disciplinas del Centro -->
<section>
    <h2 style="font-size: 2rem; margin-bottom: 1.25rem;">Nuestras Disciplinas</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.1rem;">
        @foreach([
            ['nombre' => 'Artes Plásticas', 'img' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=600&q=80&auto=format&fit=crop', 'desc' => 'Cerámica, acuarela, grabado y dibujo'],
            ['nombre' => 'Música', 'img' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=600&q=80&auto=format&fit=crop', 'desc' => 'Guitarra, percusión, canto y composición'],
            ['nombre' => 'Fotografía', 'img' => 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?w=600&q=80&auto=format&fit=crop', 'desc' => 'Analógica, retrato y cianotipia'],
            ['nombre' => 'Artes Escénicas', 'img' => 'https://images.unsplash.com/photo-1503095396549-807759245b35?w=600&q=80&auto=format&fit=crop', 'desc' => 'Teatro, dramaturgia, danza y narración'],
        ] as $disc)
            <a href="{{ route('paginas.talleres', ['categoria' => $disc['nombre']]) }}" class="card" style="padding: 0; overflow: hidden; display: block;">
                <img src="{{ $disc['img'] }}" alt="{{ $disc['nombre'] }}" style="width: 100%; height: 130px; object-fit: cover; display: block;">
                <div style="padding: 1rem;">
                    <strong style="font-size: 1.05rem; display: block; margin-bottom: 0.2rem;">{{ $disc['nombre'] }}</strong>
                    <span style="font-size: 0.82rem; color: var(--ink-muted);">{{ $disc['desc'] }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>

<script>
    let slideActual = 0;
    const slides = document.querySelectorAll('#heroSlider .slide');
    const dots = document.querySelectorAll('#heroSlider .slider-dot');

    function irSlide(n) {
        slides[slideActual].classList.remove('active');
        dots[slideActual].classList.remove('active');
        slideActual = (n + slides.length) % slides.length;
        slides[slideActual].classList.add('active');
        dots[slideActual].classList.add('active');
    }

    function moverSlide(delta) {
        irSlide(slideActual + delta);
    }

    setInterval(() => moverSlide(1), 6000);
</script>
@endsection
