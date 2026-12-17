@extends('layouts.app')

@section('titulo', 'Contacto — Centro Cultural Casa Sur')

@section('contenido')
<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.4rem; margin-bottom: 0.4rem;">Contacto y Ubicación</h1>
    <p style="color: var(--ink-muted);">Te esperamos en nuestra casona de San Telmo para consultas presenciales o recorridos por los talleres.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Sede Central</h2>
        <p style="margin-bottom: 0.75rem;"><strong>Dirección:</strong> Pasaje San Lorenzo 340, San Telmo, CABA.</p>
        <p style="margin-bottom: 0.75rem;"><strong>Teléfono:</strong> +54 11 4300-8820</p>
        <p style="margin-bottom: 0.75rem;"><strong>Email:</strong> talleres@casasur.org.ar</p>
        <p style="color: var(--ink-muted); font-size: 0.88rem;"><strong>Cómo llegar:</strong> Subte Línea E (Est. Independencia) · Línea C (Est. San Juan) · Colectivos 22, 24, 29, 86, 152.</p>
    </div>
    <div class="card">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Horarios de Atención</h2>
        <p style="margin-bottom: 0.75rem;"><strong>Lunes a Viernes:</strong> 09:00 a 21:00 hs.</p>
        <p style="margin-bottom: 0.75rem;"><strong>Sábados:</strong> 09:30 a 19:00 hs.</p>
        <p style="color: var(--ink-muted); font-size: 0.9rem;">Domingos cerrado.</p>
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
        <h2 style="font-size: 1.35rem;">Mapa de Ubicación — San Telmo, CABA</h2>
        <span class="badge badge-cat">Pasaje San Lorenzo 340</span>
    </div>
    <iframe
        title="Ubicación Centro Cultural Casa Sur"
        src="https://maps.google.com/maps?q=Pasaje%20San%20Lorenzo%20340,%20San%20Telmo,%20Buenos%20Aires&t=&z=16&ie=UTF8&iwloc=&output=embed"
        width="100%"
        height="380"
        style="border: 0; display: block;"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
@endsection
