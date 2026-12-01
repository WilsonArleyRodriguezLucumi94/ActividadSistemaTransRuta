
@extends('layouts.app')

@section('titulo', 'Viajes')

@section('contenido')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de viajes</h3>

        <a href="{{ route('viaje.create') }}" class="btn btn-primary">
            Programar viaje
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
                            <th>Origen</th>
                            <th>Destino</th>
                            <th>Vehículo</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($viajes as $viaje)

                            <tr>
                                <td>{{ $viaje->id }}</td>

                                <td>
                                    {{ $viaje->ruta->origen->ciudad ?? 'Sin origen' }}
                                </td>

                                <td>
                                    {{ $viaje->ruta->destino->ciudad ?? 'Sin destino' }}
                                </td>

                                <td>
                                    {{ $viaje->vehiculo->placa ?? 'Sin vehículo' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($viaje->fecha)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ substr($viaje->hora, 0, 5) }}
                                </td>

                                <td>
                                    ${{ number_format($viaje->precio, 0, ',', '.') }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('viaje.edit', $viaje->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('viaje.destroy', $viaje->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Está seguro de eliminar este viaje?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No hay viajes programados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <p class="text-muted mb-0">
                Total de viajes programados: {{ $viajes->count() }}
            </p>

        </div>
    </div>

</div>

@endsection
