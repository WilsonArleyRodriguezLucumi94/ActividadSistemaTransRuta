<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de tiquetes | TransRuta</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #26364a;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            background: #102b49;
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 35px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2389b8;
            border-radius: 12px;
            font-size: 21px;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
        }

        .brand-subtitle {
            color: #9fb6ce;
            font-size: 9px;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .menu-label {
            padding: 10px 13px;
            color: #829bb5;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 13px;
            margin-bottom: 6px;
            color: #c0d0e0;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .menu-item i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .menu-item.active {
            background: #1c527f;
            color: white;
            box-shadow: inset 3px 0 #39b5e7;
        }

        .menu-item:hover {
            background: #193d60;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 12px 0;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-bottom p {
            color: #91a9c1;
            font-size: 11px;
            line-height: 1.7;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e8edf3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #91a0b1;
        }

        .breadcrumb strong {
            color: #294d70;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #55708c;
            font-size: 12px;
            font-weight: 600;
        }

        .user-avatar {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e4f2fa;
            color: #17618f;
            font-weight: 800;
        }

        .content {
            padding: 34px;
            max-width: 1500px;
            margin: auto;
        }

        .welcome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 29px 32px;
            border-radius: 15px;
            color: white;
            background: linear-gradient(115deg, #174a78, #2389b8);
            box-shadow: 0 7px 20px rgba(23,74,120,.15);
            margin-bottom: 27px;
        }

        .welcome h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #d6e9f7;
            font-size: 13px;
            line-height: 1.6;
        }

        .welcome-icon {
            font-size: 49px;
            opacity: .85;
            padding-right: 15px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 27px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid #e9eef4;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 12px rgba(25,55,90,.035);
        }

        .stat-label {
            color: #8999ab;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 11px;
        }

        .stat-value {
            font-size: 27px;
            color: #23476d;
            font-weight: 800;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .blue {
            background: #e7f2fb;
            color: #2476ad;
        }

        .green {
            background: #e5f7f1;
            color: #087b57;
        }

        .orange {
            background: #fff3e2;
            color: #d18a27;
        }

        /* PANELS */
        .panel {
            background: white;
            border: 1px solid #e8edf3;
            border-radius: 14px;
            box-shadow: 0 3px 14px rgba(25,55,90,.035);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .panel-header {
            padding: 21px 25px;
            border-bottom: 1px solid #edf1f6;
        }

        .panel-header h2 {
            font-size: 15px;
            font-weight: 800;
            color: #23476d;
        }

        .panel-header p {
            color: #97a4b3;
            font-size: 11px;
            margin-top: 6px;
        }

        /* SEARCH */
        .search-content {
            padding: 23px 25px;
        }

        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-input {
            flex: 1;
            height: 47px;
            border: 1px solid #dce5ef;
            background: #f9fbfd;
            border-radius: 8px;
            padding: 0 15px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            transition: .2s;
        }

        .search-input:focus {
            border-color: #2389b8;
            background: white;
            box-shadow: 0 0 0 3px rgba(35,137,184,.09);
        }

        .search-button {
            height: 47px;
            padding: 0 22px;
            border: none;
            border-radius: 8px;
            background: #174a78;
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .search-button:hover {
            background: #2389b8;
        }

        /* PASSENGER */
        .passenger-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 23px 25px;
        }

        .info-label {
            color: #96a3b2;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 13px;
            color: #294d70;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* TABLE */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: #f6f8fb;
        }

        th {
            text-align: left;
            padding: 16px 24px;
            font-size: 10px;
            color: #71869d;
            text-transform: uppercase;
            letter-spacing: .7px;
            font-weight: 800;
        }

        td {
            padding: 18px 24px;
            font-size: 12px;
            color: #53677e;
            border-top: 1px solid #edf1f5;
        }

        tbody tr:hover {
            background: #f8fbfe;
        }

        .destination {
            color: #23476d;
            font-weight: 700;
        }

        .price {
            color: #087b57;
            font-weight: 800;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .status-pagado {
            background: #e5f7f1;
            color: #087b57;
        }

        .status-pendiente {
            background: #fff4df;
            color: #a66a08;
        }

        .status-cancelado {
            background: #feecec;
            color: #bd3c3c;
        }

        .status-default {
            background: #e9f1fa;
            color: #315b82;
        }

        .count-label {
            background: #e8f3fa;
            color: #17618f;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
        }

        .empty {
            text-align: center;
            padding: 42px 20px;
            color: #8798aa;
            font-size: 12px;
            line-height: 1.8;
        }

        .empty i {
            display: block;
            font-size: 30px;
            color: #a9c4d8;
            margin-bottom: 12px;
        }

        .empty strong {
            display: block;
            color: #315b82;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #a0acb9;
            font-size: 10px;
        }

        @media(max-width: 950px) {
            .sidebar {
                width: 215px;
            }

            .content {
                padding: 22px;
            }

            .stats {
                gap: 10px;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                display: none;
            }

            .topbar {
                padding: 0 17px;
            }

            .content {
                padding: 17px;
            }

            .welcome {
                padding: 23px;
            }

            .welcome h1 {
                font-size: 20px;
            }

            .welcome-icon {
                font-size: 32px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .search-form {
                flex-direction: column;
            }

            .search-button {
                width: 100%;
            }

            .passenger-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-bus"></i>
            </div>

            <div>
                <div class="brand-name">TransRuta</div>
                <div class="brand-subtitle">SISTEMA DE TRANSPORTE</div>
            </div>
        </div>

        <div class="menu-label">MENÚ PRINCIPAL</div>

        <a href="{{ url('/') }}" class="menu-item">
            <i class="fas fa-house"></i>
            Panel principal
        </a>

        <a href="#" class="menu-item">
            <i class="fas fa-users"></i>
            Pasajeros
        </a>

        <a href="#" class="menu-item">
            <i class="fas fa-route"></i>
            Rutas
        </a>

        <a href="#" class="menu-item">
            <i class="fas fa-bus-simple"></i>
            Vehículos
        </a>

        <a href="#" class="menu-item">
            <i class="fas fa-calendar-days"></i>
            Viajes
        </a>

        <a href="#" class="menu-item">
            <i class="fas fa-ticket"></i>
            Tiquetes
        </a>

        <div class="menu-label" style="margin-top: 25px;">
            CONSULTAS
        </div>

        <a href="{{ route('historial-tiquetes.index') }}" class="menu-item active">
            <i class="fas fa-clock-rotate-left"></i>
            Historial de tiquetes
        </a>

        <div class="sidebar-bottom">
            <p>
                <i class="fas fa-shield-halved"></i>
                TransRuta<br>
                Sistema de gestión de transporte.
            </p>
        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <div class="breadcrumb">
                Consultas / <strong>Historial de tiquetes</strong>
            </div>

            <div class="topbar-right">
                <i class="far fa-user-circle"></i>
                Administración
                <div class="user-avatar">TR</div>
            </div>
        </header>

        <div class="content">

            <section class="welcome">
                <div>
                    <h1>Historial de tiquetes</h1>
                    <p>
                        Consulta y revisa los viajes asociados a cada pasajero.
                        <br>
                        Información de fechas, destinos, valores y estados.
                    </p>
                </div>

                <div class="welcome-icon">
                    <i class="fas fa-ticket"></i>
                </div>
            </section>

            @php
                $totalTiquetes = $pasajero ? $pasajero->tickets->count() : 0;
                $pagados = $pasajero ? $pasajero->tickets->where('estado', 'pagado')->count() : 0;
                $pendientes = $pasajero ? $pasajero->tickets->where('estado', 'pendiente')->count() : 0;
            @endphp

            <section class="stats">

                <div class="stat-card">
                    <div>
                        <div class="stat-label">TIQUETES REGISTRADOS</div>
                        <div class="stat-value">{{ $totalTiquetes }}</div>
                    </div>

                    <div class="stat-icon blue">
                        <i class="fas fa-ticket"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-label">TIQUETES PAGADOS</div>
                        <div class="stat-value">{{ $pagados }}</div>
                    </div>

                    <div class="stat-icon green">
                        <i class="fas fa-circle-check"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-label">TIQUETES PENDIENTES</div>
                        <div class="stat-value">{{ $pendientes }}</div>
                    </div>

                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>

            </section>

            <section class="panel">

                <div class="panel-header">
                    <h2><i class="fas fa-magnifying-glass"></i> Buscar pasajero</h2>
                    <p>Ingresa el número de identificación para consultar sus tiquetes.</p>
                </div>

                <div class="search-content">
                    <form class="search-form"
                          action="{{ route('historial-tiquetes.index') }}"
                          method="GET">

                        <input
                            class="search-input"
                            type="text"
                            name="identificacion"
                            placeholder="Escribe el número de identificación..."
                            value="{{ $identificacion }}"
                            required
                        >

                        <button class="search-button" type="submit">
                            <i class="fas fa-search"></i>
                            Consultar
                        </button>

                    </form>
                </div>

            </section>

            @if($busquedaRealizada)

                @if($pasajero)

                    <section class="panel">

                        <div class="panel-header">
                            <h2><i class="fas fa-user"></i> Información del pasajero</h2>
                            <p>Datos del pasajero encontrado en el sistema.</p>
                        </div>

                        <div class="passenger-grid">

                            <div>
                                <div class="info-label">Nombre completo</div>
                                <div class="info-value">{{ $pasajero->nombre }}</div>
                            </div>

                            <div>
                                <div class="info-label">Identificación</div>
                                <div class="info-value">{{ $pasajero->identificacion }}</div>
                            </div>

                            <div>
                                <div class="info-label">Correo electrónico</div>
                                <div class="info-value">
                                    {{ $pasajero->correo ?: 'No registrado' }}
                                </div>
                            </div>

                        </div>

                    </section>

                    <section class="panel">

                        <div class="panel-header" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
                            <div>
                                <h2><i class="fas fa-list"></i> Detalle del historial</h2>
                                <p>Listado de tiquetes asociados al pasajero.</p>
                            </div>

                            <span class="count-label">
                                {{ $totalTiquetes }} TIQUETES
                            </span>
                        </div>

                        @if($pasajero->tickets->isNotEmpty())

                            <div class="table-wrapper">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Destino</th>
                                            <th>Valor</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($pasajero->tickets as $ticket)

                                            @php
                                                $estado = strtolower($ticket->estado ?? '');
                                                $claseEstado = in_array($estado, ['pagado', 'pendiente', 'cancelado'])
                                                    ? 'status-' . $estado
                                                    : 'status-default';
                                            @endphp

                                            <tr>
                                                <td>
                                                    <i class="far fa-calendar" style="color:#8da5ba;margin-right:7px;"></i>
                                                    {{ $ticket->viaje?->fecha?->format('d/m/Y') ?? 'No disponible' }}
                                                </td>

                                                <td class="destination">
                                                    {{ $ticket->viaje?->ruta?->destino?->ciudad ?? 'No disponible' }}
                                                </td>

                                                <td class="price">
                                                    ${{ number_format((float) ($ticket->viaje?->precio ?? 0), 0, ',', '.') }}
                                                </td>

                                                <td>
                                                    <span class="status {{ $claseEstado }}">
                                                        {{ ucfirst($estado ?: 'Sin estado') }}
                                                    </span>
                                                </td>
                                            </tr>

                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        @else

                            <div class="empty">
                                <i class="fas fa-ticket"></i>
                                <strong>No hay tiquetes registrados</strong>
                                Este pasajero todavía no tiene viajes asociados.
                            </div>

                        @endif

                    </section>

                @else

                    <section class="panel">
                        <div class="empty">
                            <i class="fas fa-user-slash"></i>
                            <strong>Pasajero no encontrado</strong>
                            Verifica el número de identificación e intenta nuevamente.
                        </div>
                    </section>

                @endif

            @else

                <section class="panel">
                    <div class="empty">
                        <i class="fas fa-magnifying-glass"></i>
                        <strong>Consulta el historial de un pasajero</strong>
                        Ingresa su identificación en el buscador para visualizar sus tiquetes.
                    </div>
                </section>

            @endif

            <footer class="footer">
                © {{ date('Y') }} TransRuta — Sistema de gestión de transporte
            </footer>

        </div>

    </main>

</div>

</body>
</html>
