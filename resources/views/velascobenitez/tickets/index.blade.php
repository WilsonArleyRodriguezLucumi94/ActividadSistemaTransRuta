{{-- Código desarrollado por VelascoBenitez --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Tiquetes Registrados - TransRuta</title>
    <style>
        /* Código desarrollado por VelascoBenitez */
        :root {
            --primary: #1e3a8a;
            --bg: #f8fafc;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        body {
            background-color: var(--bg);
            color: var(--text);
            padding: 2rem 1rem;
        }
        .container {
            max-width: 1150px;
            margin: 0 auto;
            background: var(--card);
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border);
            padding: 1.5rem;
        }
        .header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }
        .header h1 {
            font-size: 1.4rem;
            color: var(--primary);
        }
        .header p {
            font-size: 0.9rem;
            color: var(--muted);
            margin-top: 0.25rem;
        }
        .filter-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        select, button, .btn-reset {
            padding: 0.5rem 0.85rem;
            border-radius: 6px;
            border: 1px solid var(--border);
            font-size: 0.9rem;
        }
        button {
            background-color: var(--primary);
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }
        button:hover {
            opacity: 0.92;
        }
        .btn-reset {
            text-decoration: none;
            color: var(--text);
            background: #f1f5f9;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 780px;
        }
        th, td {
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 0.92rem;
        }
        th {
            background-color: #f1f5f9;
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.04em;
        }
        tr:hover {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 0.28rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge-pendiente {
            background-color: #fef08a;
            color: #854d0e;
        }
        .badge-pagado {
            background-color: #bbf7d0;
            color: #166534;
        }
        .badge-cancelado {
            background-color: #fecaca;
            color: #991b1b;
        }
        .seat-pill {
            display: inline-block;
            background: #e0e7ff;
            color: #1e40af;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
        }
        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--muted);
        }
        .pagination-wrapper {
            margin-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .pagination-wrapper nav svg {
            width: 1.1rem;
            height: 1.1rem;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    {{-- Código desarrollado por VelascoBenitez --}}
    <div class="container">
        <div class="header">
            <div>
                <h1>Tiquetes Registrados (RF21)</h1>
                <p>Listado general de tiquetes, pasajeros, rutas asignadas y estado de reserva.</p>
            </div>

            <form method="GET" action="{{ route('velascobenitez.tickets.consultar') }}" class="filter-form">
                <select name="estado" aria-label="Filtrar por estado">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" {{ request('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="pagado" {{ request('estado') === 'pagado' ? 'selected' : '' }}>Pagado</option>
                    <option value="cancelado" {{ request('estado') === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                </select>
                <button type="submit">Filtrar</button>
                @if(request()->filled('estado'))
                    <a href="{{ route('velascobenitez.tickets.consultar') }}" class="btn-reset">Limpiar</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Ticket</th>
                        <th>Pasajero</th>
                        <th>Identificación</th>
                        <th>Origen → Destino</th>
                        <th>Fecha y Hora del Viaje</th>
                        <th>Asiento</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        @php
                            $origen = $ticket->viaje?->ruta?->origen?->ciudad ?? 'Sin origen';
                            $destino = $ticket->viaje?->ruta?->destino?->ciudad ?? 'Sin destino';
                            $estado = strtolower($ticket->estado ?? 'pendiente');

                            $badgeClass = match($estado) {
                                'pagado' => 'badge-pagado',
                                'cancelado' => 'badge-cancelado',
                                default => 'badge-pendiente',
                            };
                        @endphp
                        <tr>
                            <td><strong>#{{ $ticket->id }}</strong></td>
                            <td>{{ $ticket->pasajero->nombre ?? 'Pasajero no disponible' }}</td>
                            <td>{{ $ticket->pasajero->identificacion ?? 'N/A' }}</td>
                            <td>{{ $origen }} → {{ $destino }}</td>
                            <td>
                                @if($ticket->viaje)
                                    {{ $ticket->viaje->fecha?->format('d/m/Y') ?? 'Sin fecha' }}
                                    <br>
                                    <small style="color: #64748b;">{{ $ticket->viaje->hora }}</small>
                                @else
                                    Viaje no asignado
                                @endif
                            </td>
                            <td><span class="seat-pill">{{ $ticket->numero_asiento }}</span></td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($estado) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                No se encontraron tiquetes registrados en el sistema.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            <small style="color: #64748b;">
                Mostrando {{ $tickets->firstItem() ?? 0 }} a {{ $tickets->lastItem() ?? 0 }} de {{ $tickets->total() }} tiquetes
            </small>
            <div>
                {{ $tickets->links() }}
            </div>
        </div>
    </div>
</body>
</html>