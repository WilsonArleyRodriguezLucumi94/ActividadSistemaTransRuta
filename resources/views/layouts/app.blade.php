
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'TransRuta') | TransRuta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        :root {
            --tr-primary: #075985;
            --tr-primary-dark: #064766;
            --tr-secondary: #0D9488;
            --tr-accent: #F59E0B;
            --tr-background: #F1F5F9;
            --tr-surface: #FFFFFF;
            --tr-text: #1E293B;
            --tr-muted: #64748B;
            --tr-border: #E2E8F0;
        }

        body {
            background: var(--tr-background);
            color: var(--tr-text);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-transruta {
            background: var(--tr-primary);
            box-shadow: 0 3px 12px rgba(15, 23, 42, .12);
        }

        .navbar-brand {
            font-weight: 750;
            letter-spacing: .3px;
        }

        .navbar-transruta .nav-link {
            color: rgba(255,255,255,.88);
            font-weight: 500;
            padding: .65rem .8rem;
            border-radius: .5rem;
            transition: background .2s ease;
        }

        .navbar-transruta .nav-link:hover,
        .navbar-transruta .nav-link:focus {
            color: #FFFFFF;
            background: rgba(255,255,255,.15);
        }

        main {
            flex: 1;
            padding-top: 2rem;
            padding-bottom: 3rem;
        }

        .page-heading {
            margin-bottom: 1.5rem;
        }

        .page-heading h1 {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 750;
            color: var(--tr-primary);
        }

        .card {
            border: 1px solid var(--tr-border);
            border-radius: 1rem;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .045);
        }

        .card-header {
            background: #FFFFFF;
            border-bottom: 1px solid var(--tr-border);
            font-weight: 650;
            padding: 1rem 1.25rem;
            border-radius: 1rem 1rem 0 0 !important;
        }

        .btn {
            border-radius: .6rem;
            font-weight: 600;
            padding: .55rem 1rem;
        }

        .btn-primary {
            background: var(--tr-primary);
            border-color: var(--tr-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--tr-primary-dark);
            border-color: var(--tr-primary-dark);
        }

        .btn-success {
            background: var(--tr-secondary);
            border-color: var(--tr-secondary);
        }

        .form-control,
        .form-select {
            border-color: #CBD5E1;
            border-radius: .6rem;
            padding: .65rem .8rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--tr-secondary);
            box-shadow: 0 0 0 .2rem rgba(13, 148, 136, .15);
        }

        .form-label {
            font-weight: 600;
            color: #334155;
        }

        .table {
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            background: #EAF2F8;
            color: #164E63;
            font-size: .88rem;
            white-space: nowrap;
            padding: .9rem;
        }

        .table tbody td {
            padding: .85rem;
        }

        .table tbody tr:hover {
            background: #F8FAFC;
        }

        .table-responsive {
            border-radius: .75rem;
        }

        .badge {
            font-weight: 600;
            padding: .45rem .65rem;
        }

        .alert {
            border: 0;
            border-radius: .75rem;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--tr-accent);
            outline-offset: 3px;
        }

        .footer-transruta {
            background: #082F49;
            color: #E2E8F0;
            padding: 2.5rem 0 1rem;
            margin-top: auto;
        }

        .footer-transruta h5 {
            color: #FFFFFF;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .footer-transruta a {
            color: #BAE6FD;
            text-decoration: none;
        }

        .footer-transruta a:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.15);
            margin-top: 1.5rem;
            padding-top: 1rem;
            color: #CBD5E1;
            font-size: .9rem;
        }

        @media (max-width: 767.98px) {
            main {
                padding-top: 1.25rem;
            }

            .page-heading {
                gap: .75rem;
                align-items: stretch !important;
            }

            .page-heading .btn {
                width: 100%;
            }

            .card-body {
                padding: 1rem;
            }

            .footer-transruta {
                padding-top: 2rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>

    @stack('estilos')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-transruta">
        <div class="container">

            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-bus-front-fill me-2"></i>
                TransRuta
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuTransRuta"
                    aria-controls="menuTransRuta"
                    aria-expanded="false"
                    aria-label="Abrir menú de navegación">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuTransRuta">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pasajero.index') }}">
                            <i class="bi bi-people me-1"></i> Pasajeros
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('destino.index') }}">
                            <i class="bi bi-geo-alt me-1"></i> Destinos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('vehiculo.index') }}">
                            <i class="bi bi-truck-front me-1"></i> Vehículos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ruta.index') }}">
                            <i class="bi bi-signpost-2 me-1"></i> Rutas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('viaje.index') }}">
                            <i class="bi bi-calendar-event me-1"></i> Viajes
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('ticket.index') }}">
                            <i class="bi bi-ticket-perforated me-1"></i> Tiquetes
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @yield('contenido')
    </main>

    
        <footer class="footer-transruta">
            <div class="container">
                <div class="row g-4">

                    <!-- Información de la empresa -->
                    <div class="col-12 col-md-5">
                        <h5>
                            <i class="bi bi-bus-front-fill me-2"></i>
                            TransRuta
                        </h5>

                        <p class="mb-0">
                            Sistema de gestión de transporte intermunicipal.
                            Conectamos destinos y facilitamos la administración
                            de pasajeros, vehículos, viajes y tiquetes.
                        </p>
                    </div>

                    <!-- Datos de contacto -->
                    <div class="col-12 col-md-4">
                        <h5>Información de contacto</h5>

                        <p class="mb-2">
                            <i class="bi bi-envelope-fill me-2"></i>
                            <a href="mailto:contacto@transruta.com">
                                contacto@transruta.com
                            </a>
                        </p>

                        <p class="mb-2">
                            <i class="bi bi-telephone-fill me-2"></i>
                            <a href="tel:+573001234567">
                                +57 300 123 4567
                            </a>
                        </p>

                        <p class="mb-2">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            Cali, Valle del Cauca, Colombia
                        </p>

                        <p class="mb-0">
                            <i class="bi bi-clock-fill me-2"></i>
                            Atención: lunes a sábado
                        </p>
                    </div>

                    <!-- Enlaces -->
                    <div class="col-12 col-md-3">
                        <h5>Enlaces rápidos</h5>

                        <p class="mb-2">
                            <a href="{{ route('viaje.index') }}">
                                Consultar viajes
                            </a>
                        </p>

                        <p class="mb-2">
                            <a href="{{ route('destino.index') }}">
                                Ver destinos
                            </a>
                        </p>

                        <p class="mb-2">
                            <a href="{{ route('ticket.index') }}">
                                Gestionar tiquetes
                            </a>
                        </p>
                    </div>

                </div>

                <div class="footer-bottom text-center">
                    © {{ date('Y') }} TransRuta.
                    Todos los derechos reservados.
                </div>
            </div>
        </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
