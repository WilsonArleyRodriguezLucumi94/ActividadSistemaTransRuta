<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Tiquete #{{ $ticket->id }}</title>
    <link rel="stylesheet" href="{{ asset('css/velasco_portilla/ticket.css') }}">
</head>
<body>
    <div class="contenedor">
        <h2>Detalle del Tiquete #{{ $ticket->id }}</h2>
        <p><strong>Asiento:</strong> {{ $ticket->numero_asiento }}</p>
        <p><strong>Estado:</strong> <span class="estado">{{ $ticket->estado }}</span></p>

        <h3>Pasajero</h3>
        <p><strong>Nombre:</strong> {{ $ticket->pasajero->nombre }}</p>
        <p><strong>Identificación:</strong> {{ $ticket->pasajero->identificacion }}</p>
        <p><strong>Teléfono:</strong> {{ $ticket->pasajero->telefono }}</p>
        <p><strong>Correo:</strong> {{ $ticket->pasajero->correo }}</p>

        <h3>Viaje y Ruta</h3>
        <p><strong>Origen:</strong> {{ $ticket->viaje->ruta->origen->ciudad }}</p>
        <p><strong>Destino:</strong> {{ $ticket->viaje->ruta->destino->ciudad }}</p>
        <p><strong>Distancia:</strong> {{ $ticket->viaje->ruta->distancia_km ?? $ticket->viaje->ruta->distancia ?? 'N/A' }} km</p>
        <p><strong>Fecha:</strong> {{ $ticket->viaje->fecha->format('d/m/Y') }}</p>
        <p><strong>Hora:</strong> {{ $ticket->viaje->hora }}</p>
        <p><strong>Precio:</strong> ${{ number_format($ticket->viaje->precio, 0, ',', '.') }}</p>
    </div>
</body>
</html>