
@extends('layouts.app')

@section('titulo', 'Editar viaje')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h5 class="mb-0">Editar viaje</h5>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Se encontraron errores:</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('viaje.update', $viaje->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="ruta_id" class="form-label">Ruta</label>

                        <select name="ruta_id" id="ruta_id" class="form-select" required>
                            @foreach($rutas as $ruta)
                                <option
                                    value="{{ $ruta->id }}"
                                    {{ old('ruta_id', $viaje->ruta_id) == $ruta->id ? 'selected' : '' }}
                                >
                                    {{ $ruta->origen->ciudad ?? 'Sin origen' }}
                                    →
                                    {{ $ruta->destino->ciudad ?? 'Sin destino' }}
                                </option>
                            @endforeach
                        </select>

                        @error('ruta_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="vehiculo_id" class="form-label">Vehículo</label>

                        <select name="vehiculo_id" id="vehiculo_id" class="form-select" required>
                            @foreach($vehiculos as $vehiculo)
                                <option
                                    value="{{ $vehiculo->id }}"
                                    {{ old('vehiculo_id', $viaje->vehiculo_id) == $vehiculo->id ? 'selected' : '' }}
                                >
                                    {{ $vehiculo->placa }}
                                    - {{ $vehiculo->tipo }}
                                    - {{ $vehiculo->capacidad }} pasajeros
                                </option>
                            @endforeach
                        </select>

                        @error('vehiculo_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha del viaje</label>

                        <input
                            type="date"
                            name="fecha"
                            id="fecha"
                            class="form-control"
                            value="{{ old('fecha', $viaje->fecha) }}"
                            required
                        >

                        @error('fecha')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="hora" class="form-label">Hora de salida</label>

                        <input
                            type="time"
                            name="hora"
                            id="hora"
                            class="form-control"
                            value="{{ old('hora', substr($viaje->hora, 0, 5)) }}"
                            required
                        >

                        @error('hora')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio del tiquete</label>

                        <input
                            type="number"
                            name="precio"
                            id="precio"
                            class="form-control"
                            value="{{ old('precio', $viaje->precio) }}"
                            min="1"
                            step="0.01"
                            required
                        >

                        @error('precio')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Actualizar viaje
                    </button>

                    <a href="{{ route('viaje.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
