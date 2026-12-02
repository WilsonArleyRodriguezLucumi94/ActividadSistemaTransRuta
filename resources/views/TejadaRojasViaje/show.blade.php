<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalle del viaje #{{ $viaje->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6fb; color: #222; margin: 0; padding: 30px 15px; }
        .contenedor { max-width: 720px; margin: 0 auto; }
        h1 { margin: 0 0 4px; }
        .sub { color: #666; margin: 0 0 20px; }
        .tarjeta { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.08); padding: 20px; margin-bottom: 16px; }
        .tarjeta h2 { margin: 0 0 12px; font-size: 18px; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; width: 40%; padding: 8px 0; color: #555; font-weight: 600; border-bottom: 1px solid #eee; }
        td { padding: 8px 0; border-bottom: 1px solid #eee; }
        tr:last-child th, tr:last-child td { border-bottom: none; }
        .estado { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; }
        .estado.disponible { background: #dcfce7; color: #15803d; }
        .estado.mantenimiento { background: #fef3c7; color: #92400e; }
        a { color: #4f46e5; text-decoration: none; }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Detalle del viaje #{{ $viaje->id }}</h1>
        <p class="sub">
            {{ $origen->ciudad ?? 'Origen no disponible' }} &rarr; {{ $destino->ciudad ?? 'Destino no disponible' }}
        </p>

        <div class="tarjeta">
            <h2>Información del viaje</h2>
            <table>
                <tr><th>Fecha</th><td>{{ $viaje->fecha->format('d/m/Y') }}</td></tr>
                <tr><th>Hora</th><td>{{ substr($viaje->hora, 0, 5) }}</td></tr>
                <tr><th>Precio</th><td>$ {{ number_format($viaje->precio, 0, ',', '.') }}</td></tr>
            </table>
        </div>

        <div class="tarjeta">
            <h2>Información de la ruta</h2>
            <table>
                <tr><th>Ciudad de origen</th><td>{{ $origen->ciudad ?? 'No disponible' }}</td></tr>
                <tr><th>Ciudad de destino</th><td>{{ $destino->ciudad ?? 'No disponible' }}</td></tr>
                <tr><th>Distancia</th><td>{{ number_format($viaje->ruta->distancia, 2, ',', '.') }} km</td></tr>
            </table>
        </div>

        <div class="tarjeta">
            <h2>Vehículo asignado</h2>
            <table>
                <tr><th>Placa</th><td>{{ $viaje->vehiculo->placa ?? 'No disponible' }}</td></tr>
                <tr><th>Tipo</th><td>{{ $viaje->vehiculo->tipo ?? 'No disponible' }}</td></tr>
                <tr><th>Capacidad</th><td>{{ $viaje->vehiculo->capacidad ?? 'No disponible' }} pasajeros</td></tr>
                <tr>
                    <th>Estado</th>
                    <td>
                        @if($viaje->vehiculo)
                            <span class="estado {{ $viaje->vehiculo->estado }}">{{ ucfirst($viaje->vehiculo->estado) }}</span>
                        @else
                            No disponible
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <p><a href="javascript:history.back()">&larr; Volver</a></p>
    </div>
</body>
</html>