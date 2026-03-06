<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestiónVeh · Plataforma de Gestión Automotriz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --mk-red: #C0392B;
            --mk-red-hover: #E74C3C;
            --mk-dark: #1C1C1E;
            --mk-dark2: #2C2C2E;
            --mk-mid: #48484A;
            --mk-light: #F5F5F7;
            --mk-border: #E5E5EA;
            --mk-muted: #8A8A8E;
            --mk-radius: 10px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F0F0F2;
            color: var(--mk-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ══ NAV ══ */
        .lp-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(28, 28, 30, .92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, .07);
            padding: .8rem 0;
        }

        .lp-nav .inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }

        .lp-brand {
            display: flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
        }

        .lp-brand-icon {
            width: 36px;
            height: 36px;
            background: var(--mk-red);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
        }

        .lp-brand-name {
            font-size: .95rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.2px;
        }

        .lp-nav-cta {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--mk-red);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            padding: .42rem 1rem;
            font-size: .82rem;
            font-weight: 600;
            transition: background .2s, transform .15s;
        }

        .lp-nav-cta:hover {
            background: var(--mk-red-hover);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ══ HERO ══ */
        .hero {
            min-height: 100vh;
            background: var(--mk-dark);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Patrón de fondo */
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(192, 57, 43, .04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(192, 57, 43, .04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Glow rojo */
        .hero::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(192, 57, 43, .18) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 8rem 0 5rem;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(192, 57, 43, .15);
            border: 1px solid rgba(192, 57, 43, .3);
            color: var(--mk-red-hover);
            border-radius: 20px;
            padding: .3rem .9rem;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 1.5rem;
        }

        .hero-badge i {
            font-size: .6rem;
        }

        .hero-title {
            font-size: clamp(2.4rem, 6vw, 4rem);
            font-weight: 800;
            color: #fff;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 1.25rem;
        }

        .hero-title span {
            color: var(--mk-red-hover);
        }

        .hero-desc {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, .5);
            line-height: 1.7;
            max-width: 480px;
            margin-bottom: 2.5rem;
            font-weight: 300;
        }

        /* Botón principal */
        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: var(--mk-red);
            color: #fff;
            text-decoration: none;
            border-radius: var(--mk-radius);
            padding: .85rem 2rem;
            font-size: .95rem;
            font-weight: 700;
            transition: background .2s, transform .2s, box-shadow .2s;
            box-shadow: 0 8px 24px rgba(192, 57, 43, .4);
            letter-spacing: -.2px;
        }

        .btn-hero:hover {
            background: var(--mk-red-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(192, 57, 43, .5);
        }

        .btn-hero i {
            font-size: 1rem;
        }

        /* Stats hero */
        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 3.5rem;
            padding-top: 2.5rem;
            border-top: 1px solid rgba(255, 255, 255, .08);
            flex-wrap: wrap;
        }

        .hero-stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }

        .hero-stat-label {
            font-size: .75rem;
            color: rgba(255, 255, 255, .35);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: .2rem;
        }

        /* Panel derecho hero */
        .hero-panel {
            position: relative;
            z-index: 2;
        }

        .hero-card {
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 16px;
            padding: 1.75rem;
            backdrop-filter: blur(8px);
        }

        .hero-card-title {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, .3);
            font-weight: 600;
            margin-bottom: 1.25rem;
        }

        .hero-card-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: .85rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, .05);
        }

        .hero-card-row:last-child {
            border-bottom: none;
        }

        .hero-card-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .hero-card-icon.red {
            background: rgba(192, 57, 43, .2);
            color: var(--mk-red-hover);
        }

        .hero-card-icon.gray {
            background: rgba(255, 255, 255, .07);
            color: rgba(255, 255, 255, .5);
        }

        .hero-card-row-label {
            font-size: .82rem;
            color: rgba(255, 255, 255, .5);
        }

        .hero-card-row-val {
            font-size: .9rem;
            font-weight: 600;
            color: #fff;
        }

        .hero-card-badge {
            margin-left: auto;
            font-size: .68rem;
            font-weight: 600;
            border-radius: 12px;
            padding: .2rem .6rem;
        }

        .badge-green {
            background: rgba(16, 185, 129, .15);
            color: #34D399;
        }

        .badge-gray {
            background: rgba(255, 255, 255, .08);
            color: rgba(255, 255, 255, .4);
        }

        /* ══ FEATURES ══ */
        .features {
            padding: 5rem 0;
            background: #F0F0F2;
        }

        .section-label {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--mk-red);
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .section-title {
            font-size: clamp(1.6rem, 3vw, 2.2rem);
            font-weight: 800;
            color: var(--mk-dark);
            letter-spacing: -1px;
            margin-bottom: .75rem;
        }

        .section-desc {
            font-size: .92rem;
            color: var(--mk-muted);
            line-height: 1.7;
            max-width: 480px;
        }

        .feature-card {
            background: #fff;
            border: 1px solid var(--mk-border);
            border-radius: 14px;
            padding: 1.75rem;
            height: 100%;
            transition: box-shadow .2s, transform .2s;
        }

        .feature-card:hover {
            box-shadow: 0 8px 28px rgba(0, 0, 0, .08);
            transform: translateY(-3px);
        }

        .feature-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .feature-icon.red {
            background: rgba(192, 57, 43, .1);
            color: var(--mk-red);
        }

        .feature-icon.dark {
            background: rgba(28, 28, 30, .07);
            color: var(--mk-dark);
        }

        .feature-card h5 {
            font-size: .95rem;
            font-weight: 700;
            color: var(--mk-dark);
            margin-bottom: .4rem;
        }

        .feature-card p {
            font-size: .83rem;
            color: var(--mk-muted);
            line-height: 1.6;
            margin: 0;
        }

        /* ══ CTA BOTTOM ══ */
        .cta-section {
            background: var(--mk-dark);
            padding: 5rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, rgba(192, 57, 43, .15) 0%, transparent 65%);
            pointer-events: none;
        }

        .cta-section h2 {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            margin-bottom: .75rem;
        }

        .cta-section h2 span {
            color: var(--mk-red-hover);
        }

        .cta-section p {
            font-size: .92rem;
            color: rgba(255, 255, 255, .4);
            margin-bottom: 2rem;
            font-weight: 300;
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
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            color: rgba(255, 255, 255, .4);
        }

        .footer-brand i {
            color: var(--mk-red);
        }

        .footer-copy {
            font-size: .76rem;
            color: rgba(255, 255, 255, .25);
            margin: 0;
        }

        .footer-links {
            display: flex;
            gap: 1rem;
        }

        .footer-links a {
            font-size: .75rem;
            color: rgba(255, 255, 255, .3);
            text-decoration: none;
            transition: color .2s;
        }

        .footer-links a:hover {
            color: var(--mk-red);
        }

        /* Divider rojo */
        .red-line {
            width: 40px;
            height: 3px;
            background: var(--mk-red);
            border-radius: 2px;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>

    <!-- ══ NAV ══ -->
    <nav class="lp-nav">
        <div class="inner">
            <a href="/" class="lp-brand">
                <div class="lp-brand-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <span class="lp-brand-name">GestiónVeh</span>
            </a>
            <a href="/login" class="lp-nav-cta">
                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
            </a>
        </div>
    </nav>

    <!-- ══ HERO ══ -->
    <section class="hero">
        <div class="container hero-content">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="bi bi-circle-fill"></i> Plataforma activa
                    </div>
                    <h1 class="hero-title">
                        Gestiona tu<br>
                        flota de <span>vehículos</span><br>
                        sin complicaciones.
                    </h1>
                    <p class="hero-desc">
                        Administra marcas y vehículos desde un solo lugar.
                        Rápido, limpio y desarrollado con Laravel.
                    </p>
                    <a href="/login" class="btn-hero">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Acceder a la plataforma
                    </a>

                    <div class="hero-stats">
                        <div>
                            <div class="hero-stat-value">2</div>
                            <div class="hero-stat-label">Módulos CRUD</div>
                        </div>
                        <div>
                            <div class="hero-stat-value">100%</div>
                            <div class="hero-stat-label">Laravel & Blade</div>
                        </div>
                        <div>
                            <div class="hero-stat-value">∞</div>
                            <div class="hero-stat-label">Registros</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 offset-lg-1 hero-panel d-none d-lg-block">
                    <div class="hero-card">
                        <div class="hero-card-title">Vista previa del sistema</div>

                        <div class="hero-card-row">
                            <div class="hero-card-icon red">
                                <i class="bi bi-bookmark-star-fill"></i>
                            </div>
                            <div>
                                <div class="hero-card-row-label">Módulo</div>
                                <div class="hero-card-row-val">Gestión de Marcas</div>
                            </div>
                            <span class="hero-card-badge badge-green">Activo</span>
                        </div>

                        <div class="hero-card-row">
                            <div class="hero-card-icon red">
                                <i class="bi bi-car-front-fill"></i>
                            </div>
                            <div>
                                <div class="hero-card-row-label">Módulo</div>
                                <div class="hero-card-row-val">Gestión de Vehículos</div>
                            </div>
                            <span class="hero-card-badge badge-green">Activo</span>
                        </div>

                        <div class="hero-card-row">
                            <div class="hero-card-icon gray">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <div>
                                <div class="hero-card-row-label">Acceso</div>
                                <div class="hero-card-row-val">Autenticación Laravel</div>
                            </div>
                            <span class="hero-card-badge badge-gray">Login</span>
                        </div>

                        <div class="hero-card-row">
                            <div class="hero-card-icon gray">
                                <i class="bi bi-database"></i>
                            </div>
                            <div>
                                <div class="hero-card-row-label">Base de datos</div>
                                <div class="hero-card-row-val">MySQL · Eloquent ORM</div>
                            </div>
                            <span class="hero-card-badge badge-green">Online</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ══ FEATURES ══ -->
    <section class="features">
        <div class="container">
            <div class="row align-items-center g-5 mb-5">
                <div class="col-md-6">
                    <div class="red-line"></div>
                    <p class="section-label">¿Qué incluye?</p>
                    <h2 class="section-title">Todo lo que necesitas para gestionar tu inventario</h2>
                </div>
                <div class="col-md-6">
                    <p class="section-desc">
                        Una aplicación web completa con operaciones CRUD para marcas y vehículos,
                        construida sobre Laravel con Blade y Bootstrap.
                    </p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon red">
                            <i class="bi bi-bookmark-star-fill"></i>
                        </div>
                        <h5>Gestión de Marcas</h5>
                        <p>Registra, edita, visualiza y elimina fabricantes con toda su información.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon red">
                            <i class="bi bi-car-front-fill"></i>
                        </div>
                        <h5>Gestión de Vehículos</h5>
                        <p>Control completo del inventario: modelo, precio, kilometraje y estado.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon dark">
                            <i class="bi bi-link-45deg"></i>
                        </div>
                        <h5>Relaciones Eloquent</h5>
                        <p>Cada vehículo está asociado a su marca mediante relaciones de base de datos.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon dark">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h5>Acceso Seguro</h5>
                        <p>Sistema de autenticación para proteger el acceso a la plataforma.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══ CTA ══ -->
    <section class="cta-section">
        <div class="container" style="position:relative;z-index:2;">
            <h2>Listo para <span>comenzar</span>?</h2>
            <p>Accede a la plataforma e inicia la gestión de tu inventario.</p>
            <a href="/login" class="btn-hero">
                <i class="bi bi-box-arrow-in-right"></i>
                Iniciar Sesión
            </a>
        </div>
    </section>

    <!-- ══ FOOTER ══ -->
    <footer>
        <div class="container">
            <div class="footer-inner">
                <div class="footer-brand">
                    <i class="bi bi-car-front-fill"></i>
                    <span><strong style="color:rgba(255,255,255,.55)">GestiónVeh</strong> · CRUD con Laravel</span>
                </div>
                <p class="footer-copy">© 2026 Gestión De Vehículos. All rights reserved.</p>
                <div class="footer-links">
                    <a href="/marcas"><i class="bi bi-bookmark-star me-1"></i>Marcas</a>
                    <a href="/vehiculos"><i class="bi bi-car-front me-1"></i>Vehículos</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>