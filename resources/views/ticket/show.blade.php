
@extends('layouts.app')

@section('titulo', 'Detalle del tiquete')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Detalle del tiquete #{{ $ticket->id }}</h5>
            </div>

            <div class="card-body">

                <h5 class="mb-3">Información del pasajero</h5>

                <p>
                    <strong>Nombre:</strong>
                    {{ $ticket->pasajero->nombre }}
                </p>

                <p>
                    <strong>Identificación:</strong>
                    {{ $ticket->pasajero->identificacion }}
                </p>

                <p>
                    <strong>Teléfono:</strong>
                    {{ $ticket->pasajero->telefono }}
                </p>

                <hr>

                <h5 class="mb-3">Información del viaje</h5>

                <p>
                    <strong>Origen:</strong>
                    {{ $ticket->viaje->ruta->origen->ciudad }}
                </p>

                <p>
                    <strong>Destino:</strong>
                    {{ $ticket->viaje->ruta->destino->ciudad }}
                </p>

                <p>
                    <strong>Vehículo:</strong>
                    {{ $ticket->viaje->vehiculo->placa }}
                </p>

                <p>
                    <strong>Fecha:</strong>
                    {{ \Carbon\Carbon::parse($ticket->viaje->fecha)->format('d/m/Y') }}
                </p>

                <p>
                    <strong>Hora:</strong>
                    {{ substr($ticket->viaje->hora, 0, 5) }}
                </p>

                <hr>

                <h5 class="mb-3">Información del tiquete</h5>

                <p>
                    <strong>Número de asiento:</strong>
                    {{ $ticket->numero_asiento }}
                </p>

                <p>
                    <strong>Precio:</strong>
                    ${{ number_format($ticket->viaje->precio, 0, ',', '.') }}
                </p>

                <p>
                    <strong>Estado:</strong>

                    @if($ticket->estado == 'pendiente')
                        <span class="badge bg-warning text-dark">Pendiente</span>
                    @elseif($ticket->estado == 'pagado')
                        <span class="badge bg-success">Pagado</span>
                    @else
                        <span class="badge bg-danger">Cancelado</span>
                    @endif

                </p>

                <a href="{{ route('ticket.index') }}" class="btn btn-secondary">
                    Volver al listado
                </a>

                <a href="{{ route('ticket.edit', $ticket->id) }}" class="btn btn-warning">
                    Editar tiquete
                </a>

            </div>
        </div>

    </div>
</div>

@endsection
