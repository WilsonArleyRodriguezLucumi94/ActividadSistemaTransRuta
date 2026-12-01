
@extends('layouts.app')

@section('titulo', 'Programar viaje')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Programar nuevo viaje</h5>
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

                @if($rutas->isEmpty())
                    <div class="alert alert-warning">
                        Primero debe registrar al menos una ruta.
                        <a href="{{ route('ruta.create') }}">Registrar ruta</a>
                    </div>
                @elseif($vehiculos->isEmpty())
                    <div class="alert alert-warning">
                        No hay vehículos disponibles para programar el viaje.
                        <a href="{{ route('vehiculo.index') }}">Consultar vehículos</a>
                    </div>
                @else

                    <form action="{{ route('viaje.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="ruta_id" class="form-label">
                                Ruta
                            </label>

                            <select name="ruta_id" id="ruta_id" class="form-select" required>
                                <option value="">Seleccione una ruta</option>

                                @foreach($rutas as $ruta)
                                    <option
                                        value="{{ $ruta->id }}"
                                        {{ old('ruta_id') == $ruta->id ? 'selected' : '' }}
                                    >
                                        {{ $ruta->origen->ciudad ?? 'Sin origen' }}
                                        →
                                        {{ $ruta->destino->ciudad ?? 'Sin destino' }}
                                        ({{ $ruta->distancia }} km)
                                    </option>
                                @endforeach
                            </select>

                            @error('ruta_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="vehiculo_id" class="form-label">
                                Vehículo
                            </label>

                            <select name="vehiculo_id" id="vehiculo_id" class="form-select" required>
                                <option value="">Seleccione un vehículo</option>

                                @foreach($vehiculos as $vehiculo)
                                    <option
                                        value="{{ $vehiculo->id }}"
                                        {{ old('vehiculo_id') == $vehiculo->id ? 'selected' : '' }}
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
                            <label for="fecha" class="form-label">
                                Fecha del viaje
                            </label>

                            <input
                                type="date"
                                name="fecha"
                                id="fecha"
                                class="form-control"
                                value="{{ old('fecha') }}"
                                required
                            >

                            @error('fecha')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="hora" class="form-label">
                                Hora de salida
                            </label>

                            <input
                                type="time"
                                name="hora"
                                id="hora"
                                class="form-control"
                                value="{{ old('hora') }}"
                                required
                            >

                            @error('hora')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="precio" class="form-label">
                                Precio del tiquete
                            </label>

                            <input
                                type="number"
                                name="precio"
                                id="precio"
                                class="form-control"
                                value="{{ old('precio') }}"
                                min="1"
                                step="0.01"
                                placeholder="Ejemplo: 35000"
                                required
                            >

                            @error('precio')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Programar viaje
                        </button>

                        <a href="{{ route('viaje.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                    </form>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection
