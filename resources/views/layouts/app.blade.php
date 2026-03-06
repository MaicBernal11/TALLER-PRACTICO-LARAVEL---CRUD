<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión De Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --mk-red:      #C0392B;
            --mk-red-hover:#E74C3C;
            --mk-dark:     #1C1C1E;
            --mk-dark2:    #2C2C2E;
            --mk-mid:      #48484A;
            --mk-light:    #F5F5F7;
            --mk-border:   #E5E5EA;
            --mk-muted:    #8A8A8E;
            --mk-radius:   10px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F0F0F2;
            color: var(--mk-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* ══ HEADER ══ */
        header {
            background: var(--mk-dark);
            border-bottom: 3px solid var(--mk-red);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 16px rgba(0,0,0,.35);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .85rem 1.5rem;
            flex-wrap: wrap;
            gap: .75rem;
        }

        /* Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: .7rem;
            text-decoration: none;
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: var(--mk-red);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff;
            box-shadow: 0 3px 10px rgba(192,57,43,.4);
            flex-shrink: 0;
        }
        .brand-text { line-height: 1.15; }
        .brand-title {
            font-size: 1rem; font-weight: 700;
            color: #fff; letter-spacing: -.2px;
            display: block;
        }
        .brand-sub {
            font-size: .65rem; color: var(--mk-red);
            text-transform: uppercase; letter-spacing: 2px;
            display: block;
        }

        /* Nav */
        .main-nav {
            display: flex;
            align-items: center;
            gap: .2rem;
        }
        .main-nav a {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            color: rgba(255,255,255,.65);
            text-decoration: none;
            padding: .42rem .9rem;
            border-radius: 7px;
            font-size: .83rem;
            font-weight: 500;
            transition: all .2s;
            border: 1.5px solid transparent;
        }
        .main-nav a:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
            border-color: rgba(255,255,255,.1);
        }
        .main-nav a.active {
            color: var(--mk-red);
            background: rgba(192,57,43,.12);
            border-color: rgba(192,57,43,.25);
        }

        /* ══ PAGE BAND ══ */
        .page-band {
            background: var(--mk-dark2);
            border-bottom: 1px solid rgba(255,255,255,.06);
            padding: .6rem 0;
        }
        .page-band .breadcrumb {
            margin: 0; font-size: .78rem;
        }
        .page-band .breadcrumb-item a {
            color: rgba(255,255,255,.4);
            text-decoration: none;
            transition: color .2s;
        }
        .page-band .breadcrumb-item a:hover { color: rgba(255,255,255,.7); }
        .page-band .breadcrumb-item.active { color: var(--mk-red); }
        .page-band .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255,255,255,.2);
        }

        /* ══ MAIN ══ */
        main {
            flex: 1;
            padding: 2rem 0;
        }

        /* ══ FOOTER ══ */
        footer {
            background: var(--mk-dark);
            border-top: 3px solid var(--mk-red);
            padding: 1.25rem 0;
        }
        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .5rem;
        }
        .footer-brand {
            display: flex; align-items: center; gap: .5rem;
            font-size: .8rem; color: rgba(255,255,255,.45);
        }
        .footer-brand i { color: var(--mk-red); }
        .footer-copy {
            font-size: .78rem;
            color: rgba(255,255,255,.3);
            margin: 0;
        }
        .footer-links {
            display: flex; gap: 1rem;
        }
        .footer-links a {
            font-size: .76rem;
            color: rgba(255,255,255,.35);
            text-decoration: none;
            transition: color .2s;
        }
        .footer-links a:hover { color: var(--mk-red); }
    </style>
</head>

<body>

    <!-- ══ HEADER ══ -->
    <header>
        <div class="header-inner container-fluid">

            <!-- Brand -->
            <a href="/" class="brand">
                <div class="brand-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <div class="brand-text">
                    <span class="brand-title">GestiónVeh</span>
                    <span class="brand-sub">CRUD con Laravel</span>
                </div>
            </a>

            <!-- Nav -->
            <nav class="main-nav">
                <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Inicio
                </a>
                <a href="/marcas" class="{{ request()->is('marcas*') ? 'active' : '' }}">
                    <i class="bi bi-bookmark-star"></i> Marcas
                </a>
                <a href="/vehiculos" class="{{ request()->is('vehiculos*') ? 'active' : '' }}">
                    <i class="bi bi-car-front"></i> Vehículos
                </a>
            </nav>

        </div>

        <!-- Breadcrumb band -->
        <div class="page-band">
            <div class="container-fluid px-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/"><i class="bi bi-house-door me-1"></i>Inicio</a></li>
                        @if(request()->is('marcas*'))
                            <li class="breadcrumb-item"><a href="/marcas">Marcas</a></li>
                            @if(request()->is('marcas/create'))
                                <li class="breadcrumb-item active">Nueva Marca</li>
                            @elseif(request()->is('marcas/edit/*'))
                                <li class="breadcrumb-item active">Editar</li>
                            @elseif(request()->is('marcas/show/*'))
                                <li class="breadcrumb-item active">Detalle</li>
                            @endif
                        @elseif(request()->is('vehiculos*'))
                            <li class="breadcrumb-item"><a href="/vehiculos">Vehículos</a></li>
                            @if(request()->is('vehiculos/create'))
                                <li class="breadcrumb-item active">Nuevo Vehículo</li>
                            @elseif(request()->is('vehiculos/edit/*'))
                                <li class="breadcrumb-item active">Editar</li>
                            @elseif(request()->is('vehiculos/show/*'))
                                <li class="breadcrumb-item active">Detalle</li>
                            @endif
                        @else
                            <li class="breadcrumb-item active">Inicio</li>
                        @endif
                    </ol>
                </nav>
            </div>
        </div>
    </header>

    <!-- ══ CONTENT ══ -->
    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- ══ FOOTER ══ -->
    <footer>
        <div class="container">
            <div class="footer-inner">
                <div class="footer-brand">
                    <i class="bi bi-car-front-fill"></i>
                    <span><strong style="color:rgba(255,255,255,.6)">GestiónVeh</strong> · CRUD de Vehículos con Laravel</span>
                </div>
                <p class="footer-copy">© 2026 Gestión De Vehículos. All rights reserved.</p>
                <div class="footer-links">
                    <a href="/marcas"><i class="bi bi-bookmark-star me-1"></i>Marcas</a>
                    <a href="/vehiculos"><i class="bi bi-car-front me-1"></i>Vehículos</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>