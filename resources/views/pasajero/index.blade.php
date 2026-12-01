
@extends('layouts.app')

@section('titulo', 'Gestión de pasajeros')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Gestión de pasajeros</h2>
        <p class="text-muted">Administración de pasajeros registrados en TransRuta.</p>
    </div>

    <a href="{{ route('pasajero.create') }}" class="btn btn-primary">
        + Registrar pasajero
    </a>
</div>

{{-- Mensajes de respuesta --}}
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

                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Identificación</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pasajeros as $pasajero)
                        <tr>
                            <td>{{ $pasajero->id }}</td>
                            <td>{{ $pasajero->nombre }}</td>
                            <td>{{ $pasajero->identificacion }}</td>
                            <td>{{ $pasajero->telefono }}</td>
                            <td>{{ $pasajero->correo }}</td>

                            <td>
                                <a href="{{ route('pasajero.edit', $pasajero->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <form action="{{ route('pasajero.destroy', $pasajero->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Está seguro de eliminar este pasajero?')">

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
                                No hay pasajeros registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <p class="text-muted mb-0">
            Total de pasajeros: {{ $pasajeros->count() }}
        </p>

    </div>
</div>

@endsection
