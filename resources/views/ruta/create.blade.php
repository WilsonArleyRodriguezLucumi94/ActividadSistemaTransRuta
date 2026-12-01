
@extends('layouts.app')

@section('titulo', 'Registrar ruta')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Registrar nueva ruta</h5>
            </div>

            <div class="card-body">

                @if($destinos->count() < 2)
                    <div class="alert alert-warning">
                        Debe registrar al menos dos destinos antes de crear una ruta.
                        <a href="{{ route('destino.create') }}">Registrar destino</a>
                    </div>
                @else

                    <form action="{{ route('ruta.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="origen_id" class="form-label">
                                Ciudad de origen
                            </label>

                            <select
                                name="origen_id"
                                id="origen_id"
                                class="form-select"
                                required
                            >
                                <option value="">Seleccione el origen</option>

                                @foreach($destinos as $destino)
                                    <option
                                        value="{{ $destino->id }}"
                                        {{ old('origen_id') == $destino->id ? 'selected' : '' }}
                                    >
                                        {{ $destino->ciudad }}
                                    </option>
                                @endforeach
                            </select>

                            @error('origen_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="destino_id" class="form-label">
                                Ciudad de destino
                            </label>

                            <select
                                name="destino_id"
                                id="destino_id"
                                class="form-select"
                                required
                            >
                                <option value="">Seleccione el destino</option>

                                @foreach($destinos as $destino)
                                    <option
                                        value="{{ $destino->id }}"
                                        {{ old('destino_id') == $destino->id ? 'selected' : '' }}
                                    >
                                        {{ $destino->ciudad }}
                                    </option>
                                @endforeach
                            </select>

                            @error('destino_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="distancia" class="form-label">
                                Distancia (kilómetros)
                            </label>

                            <input
                                type="number"
                                name="distancia"
                                id="distancia"
                                class="form-control"
                                value="{{ old('distancia') }}"
                                min="0.1"
                                step="0.1"
                                placeholder="Ejemplo: 140"
                                required
                            >

                            @error('distancia')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Guardar ruta
                        </button>

                        <a href="{{ route('ruta.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                    </form>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection
