
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar tiquetes | TransRuta</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #263445;
            padding: 35px 20px;
        }

        .contenedor {
            max-width: 1200px;
            margin: auto;
        }

        .encabezado {
            background: #12345a;
            color: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .encabezado h1 {
            margin-bottom: 8px;
            font-size: 27px;
        }

        .encabezado p {
            color: #d7e5f5;
        }

        .mensaje {
            background: #d9f4e3;
            color: #176b38;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .tabla-contenedor {
            background: white;
            border-radius: 12px;
            padding: 22px;
            overflow-x: auto;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .tabla-contenedor h2 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e5eaf0;
            text-align: left;
        }

        th {
            background: #edf2f8;
            color: #34465c;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        .estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pendiente {
            background: #fff0c2;
            color: #856404;
        }

        .pagado {
            background: #d9f4e3;
            color: #176b38;
        }

        .cancelado {
            background: #fbdcdd;
            color: #a1262d;
        }

        select {
            padding: 8px;
            border: 1px solid #ccd5df;
            border-radius: 6px;
            background: white;
        }

        button {
            padding: 9px 13px;
            background: #1765a5;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #104b7d;
        }

        .sin-registros {
            text-align: center;
            padding: 30px;
            color: #687789;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .encabezado h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="contenedor">

        <header class="encabezado">
            <h1>TransRuta | Gestión de tiquetes</h1>
            <p>Consulta y actualización del estado de los tiquetes registrados.</p>
        </header>

        @if (session('success'))
            <div class="mensaje">
                {{ session('success') }}
            </div>
        @endif

        <section class="tabla-contenedor">
            <h2>Listado de tiquetes</h2>

            @if ($tickets->isEmpty())
                <div class="sin-registros">
                    No hay tiquetes registrados en el sistema.
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pasajero</th>
                            <th>Identificación</th>
                            <th>Ruta</th>
                            <th>Fecha</th>
                            <th>Asiento</th>
                            <th>Estado</th>
                            <th>Actualizar estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->id }}</td>

                                <td>
                                    {{ $ticket->pasajero->nombre ?? 'No disponible' }}
                                </td>

                                <td>
                                    {{ $ticket->pasajero->identificacion ?? 'No disponible' }}
                                </td>

                               <td>
    {{-- Obtiene el nombre de la ciudad de origen --}}
    {{ $ticket->viaje?->ruta?->origen?->ciudad ?? 'No disponible' }}

    &rarr;

    {{-- Obtiene el nombre de la ciudad de destino --}}
    {{ $ticket->viaje?->ruta?->destino?->ciudad ?? 'No disponible' }}
</td>

                                <td>
                                    {{ $ticket->viaje->fecha?->format('d/m/Y') ?? 'No disponible' }}
                                </td>

                                <td>{{ $ticket->numero_asiento }}</td>

                                <td>
                                    <span class="estado {{ $ticket->estado }}">
                                        {{ $ticket->estado }}
                                    </span>
                                </td>

                                <td>
                                    <form
                                        action="{{ route('velascootero.tickets.actualizar', $ticket->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="estado" required>
                                            <option value="pendiente"
                                                {{ $ticket->estado === 'pendiente' ? 'selected' : '' }}>
                                                Pendiente
                                            </option>

                                            <option value="pagado"
                                                {{ $ticket->estado === 'pagado' ? 'selected' : '' }}>
                                                Pagado
                                            </option>

                                            <option value="cancelado"
                                                {{ $ticket->estado === 'cancelado' ? 'selected' : '' }}>
                                                Cancelado
                                            </option>
                                        </select>

                                        <button type="submit">Guardar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

    </div>
</body>
</html>
