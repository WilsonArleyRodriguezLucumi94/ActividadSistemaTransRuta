
@extends('layouts.app')

@section('titulo', 'Tiquetes')

@section('contenido')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de tiquetes</h3>

        <a href="{{ route('ticket.create') }}" class="btn btn-primary">
            Reservar tiquete
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Pasajero</th>
                            <th>Recorrido</th>
                            <th>Fecha</th>
                            <th>Asiento</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tickets as $ticket)

                            <tr>
                                <td>{{ $ticket->id }}</td>

                                <td>
                                    {{ $ticket->pasajero->nombre ?? 'Sin pasajero' }}
                                </td>

                                <td>
                                    {{ $ticket->viaje->ruta->origen->ciudad ?? 'Sin origen' }}
                                    →
                                    {{ $ticket->viaje->ruta->destino->ciudad ?? 'Sin destino' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($ticket->viaje->fecha)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $ticket->numero_asiento }}
                                </td>

                                <td>
                                    ${{ number_format($ticket->viaje->precio, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($ticket->estado == 'pendiente')
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @elseif($ticket->estado == 'pagado')
                                        <span class="badge bg-success">Pagado</span>
                                    @else
                                        <span class="badge bg-danger">Cancelado</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('ticket.show', $ticket->id) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        Ver
                                    </a>

                                    <a
                                        href="{{ route('ticket.edit', $ticket->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Editar
                                    </a>

                                    @if($ticket->estado != 'cancelado')
                                        <form
                                            action="{{ route('ticket.destroy', $ticket->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('¿Desea cancelar esta reserva?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Cancelar
                                            </button>
                                        </form>
                                    @endif

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No hay tiquetes registrados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <p class="text-muted mb-0">
                Total de tiquetes registrados: {{ $tickets->count() }}
            </p>

        </div>
    </div>

</div>

@endsection
