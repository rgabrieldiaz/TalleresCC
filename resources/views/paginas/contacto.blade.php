@extends('layouts.app')

@section('titulo', 'Contacto — Centro Cultural Casa Sur')

@section('contenido')
<div style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.4rem; margin-bottom: 0.4rem;">Contacto y Ubicación</h1>
    <p style="color: var(--ink-muted);">Te esperamos en nuestra casona de San Telmo para consultas presenciales o recorridos por los talleres.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
    <div class="card">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Sede Central</h2>
        <p style="margin-bottom: 0.75rem;"><strong>Dirección:</strong> Pasaje San Lorenzo 340, San Telmo, CABA.</p>
        <p style="margin-bottom: 0.75rem;"><strong>Teléfono:</strong> +54 11 4300-8820</p>
        <p style="margin-bottom: 0.75rem;"><strong>Email:</strong> talleres@casasur.org.ar</p>
    </div>
    <div class="card">
        <h2 style="font-size: 1.5rem; margin-bottom: 1rem;">Horarios de Atención</h2>
        <p style="margin-bottom: 0.75rem;"><strong>Lunes a Viernes:</strong> 09:00 a 21:00 hs.</p>
        <p style="margin-bottom: 0.75rem;"><strong>Sábados:</strong> 09:30 a 19:00 hs.</p>
        <p style="color: var(--ink-muted); font-size: 0.9rem;">Domingos cerrado.</p>
    </div>
</div>
@endsection
