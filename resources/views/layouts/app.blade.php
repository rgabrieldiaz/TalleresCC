<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Centro Cultural Casa Sur — Talleres & Formación')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-paper: #FAF7F2;
            --bg-card: #FFFFFF;
            --bg-soft: #F3EDE4;
            --ink: #1C1917;
            --ink-muted: #57534E;
            --accent: #C2410C;
            --accent-hover: #9A3412;
            --sage: #2F6F4E;
            --sage-soft: #E6F2EC;
            --danger: #B91C1C;
            --danger-soft: #FEE2E2;
            --border: #E5DDD3;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-paper);
            color: var(--ink);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        h1, h2, h3, .serif { font-family: 'Cormorant Garamond', serif; letter-spacing: -0.01em; }
        a { color: inherit; text-decoration: none; }

        /* Navbar */
        .navbar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .nav-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--ink);
        }
        .brand-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--accent);
            display: inline-block;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            list-style: none;
            flex-wrap: wrap;
        }
        .nav-links a {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink-muted);
            padding: 0.35rem 0;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
        }
        .nav-cta {
            background: var(--ink);
            color: #fff !important;
            padding: 0.5rem 1.1rem !important;
            border-radius: 6px;
            border-bottom: none !important;
        }
        .nav-cta:hover { background: var(--accent); }

        /* Main */
        .container {
            flex: 1;
            max-width: 1180px;
            width: 100%;
            margin: 0 auto;
            padding: 2.25rem 1.5rem;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.75rem;
            font-size: 0.94rem;
            font-weight: 500;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--sage-soft); color: var(--sage); border-color: #B7DEC9; }
        .alert-error { background: var(--danger-soft); color: var(--danger); border-color: #FCA5A5; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.65rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            font-family: inherit;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent-hover); }
        .btn-dark { background: var(--ink); color: #fff; }
        .btn-dark:hover { background: #332E2A; }
        .btn-outline { background: transparent; border-color: var(--border); color: var(--ink); }
        .btn-outline:hover { border-color: var(--ink); background: var(--bg-soft); }
        .btn-danger-outline { background: transparent; border-color: #FCA5A5; color: var(--danger); padding: 0.4rem 0.75rem; font-size: 0.82rem; }
        .btn-danger-outline:hover { background: var(--danger-soft); }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.82rem; }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .badge-cat { background: var(--bg-soft); color: var(--ink); }
        .badge-ok { background: var(--sage-soft); color: var(--sage); }
        .badge-full { background: var(--danger-soft); color: var(--danger); }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
        }

        /* Forms */
        .form-group { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 1.1rem; }
        .form-label { font-size: 0.86rem; font-weight: 600; color: var(--ink); }
        .form-control {
            width: 100%;
            padding: 0.65rem 0.9rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.92rem;
            background: #fff;
            color: var(--ink);
        }
        .form-control:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.12); }
        .form-control.is-invalid { border-color: var(--danger); }
        .error-text { color: var(--danger); font-size: 0.8rem; font-weight: 500; }

        /* Footer */
        .footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 2.25rem 1.5rem;
            margin-top: auto;
        }
        .footer-inner {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.85rem;
            color: var(--ink-muted);
        }
    </style>
    @stack('estilos')
</head>
<body>
    <header class="navbar">
        <div class="nav-inner">
            <a href="{{ route('paginas.inicio') }}" class="brand">
                <span class="brand-dot"></span> Casa Sur · Centro Cultural
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="{{ route('paginas.inicio') }}" class="{{ request()->routeIs('paginas.inicio') ? 'active' : '' }}">Inicio</a></li>
                    <li><a href="{{ route('paginas.talleres') }}" class="{{ request()->routeIs('paginas.talleres', 'paginas.detalle') ? 'active' : '' }}">Talleres</a></li>
                    <li><a href="{{ route('paginas.contacto') }}" class="{{ request()->routeIs('paginas.contacto') ? 'active' : '' }}">Contacto</a></li>
                    <li><a href="{{ route('talleres.index') }}" class="nav-cta">Gestión de Talleres</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Por favor revisá los siguientes errores:</strong>
                <ul style="margin-top: 0.4rem; padding-left: 1.2rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <div>
                <strong>Centro Cultural Casa Sur</strong> · Pasaje San Lorenzo 340, San Telmo, CABA
            </div>
            <div>
                <strong>Estudiante:</strong> Ricardo Gabriel Díaz · PP: Producción Web (S0D34) — Escuela Da Vinci
            </div>
        </div>
    </footer>
</body>
</html>
