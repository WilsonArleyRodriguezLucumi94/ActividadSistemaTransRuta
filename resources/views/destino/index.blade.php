
@extends('layouts.app')

@section('titulo', 'Gestión de destinos')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Gestión de destinos</h2>
        <p class="text-muted">
            Administración de ciudades y destinos de TransRuta.
        </p>
    </div>

    <a href="{{ route('destino.create') }}" class="btn btn-primary">
        + Registrar destino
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
                        <th>Ciudad</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($destinos as $destino)

                        <tr>
                            <td>{{ $destino->id }}</td>

                            <td>{{ $destino->ciudad }}</td>

                            <td>
                                {{ $destino->descripcion ?? 'Sin descripción' }}
                            </td>

                            <td>
                                <a href="{{ route('destino.edit', $destino->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <form action="{{ route('destino.destroy', $destino->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Está seguro de eliminar este destino?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Eliminar
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                No hay destinos registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted mb-0">
            Total de destinos: {{ $destinos->count() }}
        </p>

    </div>
</div>

@endsection
