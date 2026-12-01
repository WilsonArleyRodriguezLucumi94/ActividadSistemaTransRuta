
@extends('layouts.app')

@section('titulo', 'Vehículos')

@section('contenido')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de vehículos</h3>

        <a href="{{ route('vehiculo.create') }}" class="btn btn-primary">
            Registrar vehículo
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
                            <th>Placa</th>
                            <th>Tipo</th>
                            <th>Capacidad</th>
                            <th>Estado</th>
                            <th width="200">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($vehiculos as $vehiculo)

                            <tr>
                                <td>{{ $vehiculo->id }}</td>
                                <td>{{ $vehiculo->placa }}</td>
                                <td>{{ $vehiculo->tipo }}</td>
                                <td>{{ $vehiculo->capacidad }} pasajeros</td>

                                <td>
                                    @if($vehiculo->estado == 'disponible')
                                        <span class="badge bg-success">Disponible</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Mantenimiento</span>
                                    @endif
                                </td>

                                <td>
                                    <a
                                        href="{{ route('vehiculo.edit', $vehiculo->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('vehiculo.destroy', $vehiculo->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Está seguro de eliminar este vehículo?')"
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
                                <td colspan="6" class="text-center">
                                    No se encontraron vehículos registrados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <p class="text-muted mb-0">
                Total de vehículos encontrados: {{ $vehiculos->count() }}
            </p>

        </div>
    </div>

</div>

@endsection
