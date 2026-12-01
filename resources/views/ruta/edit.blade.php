
@extends('layouts.app')

@section('titulo', 'Editar ruta')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h5 class="mb-0">Editar ruta</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('ruta.update', $ruta->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="origen_id" class="form-label">
                            Ciudad de origen
                        </label>

                        <select name="origen_id" id="origen_id" class="form-select" required>
                            <option value="">Seleccione el origen</option>

                            @foreach($destinos as $destino)
                                <option
                                    value="{{ $destino->id }}"
                                    {{ old('origen_id', $ruta->origen_id) == $destino->id ? 'selected' : '' }}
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

                        <select name="destino_id" id="destino_id" class="form-select" required>
                            <option value="">Seleccione el destino</option>

                            @foreach($destinos as $destino)
                                <option
                                    value="{{ $destino->id }}"
                                    {{ old('destino_id', $ruta->destino_id) == $destino->id ? 'selected' : '' }}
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
                            value="{{ old('distancia', $ruta->distancia) }}"
                            min="0.1"
                            step="0.1"
                            required
                        >

                        @error('distancia')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Actualizar ruta
                    </button>

                    <a href="{{ route('ruta.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
