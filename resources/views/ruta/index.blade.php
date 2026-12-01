
@extends('layouts.app')

@section('titulo', 'Rutas')

@section('contenido')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de rutas</h3>

        <a href="{{ route('ruta.create') }}" class="btn btn-primary">
            Registrar ruta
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
                            <th>Distancia</th>
                            <th width="200">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($rutas as $ruta)

                            <tr>
                                <td>{{ $ruta->id }}</td>

                                <td>
                                    {{ $ruta->origen->ciudad ?? 'Sin origen' }}
                                </td>

                                <td>
                                    {{ $ruta->destino->ciudad ?? 'Sin destino' }}
                                </td>

                                <td>
                                    {{ $ruta->distancia }} km
                                </td>

                                <td>
                                    <a
                                        href="{{ route('ruta.edit', $ruta->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('ruta.destroy', $ruta->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('¿Está seguro de eliminar esta ruta?')"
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
                                <td colspan="5" class="text-center">
                                    No hay rutas registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <p class="text-muted mb-0">
                Total de rutas registradas: {{ $rutas->count() }}
            </p>

        </div>
    </div>

</div>

@endsection
