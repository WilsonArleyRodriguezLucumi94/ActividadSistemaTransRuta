
@extends('layouts.app')

@section('titulo', 'Editar vehículo')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h5 class="mb-0">Editar vehículo</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('vehiculo.update', $vehiculo->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="placa" class="form-label">Placa</label>

                        <input
                            type="text"
                            name="placa"
                            id="placa"
                            class="form-control"
                            value="{{ old('placa', $vehiculo->placa) }}"
                            required
                        >

                        @error('placa')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de vehículo</label>

                        <select name="tipo" id="tipo" class="form-select" required>
                            <option value="Bus" {{ old('tipo', $vehiculo->tipo) == 'Bus' ? 'selected' : '' }}>Bus</option>
                            <option value="Buseta" {{ old('tipo', $vehiculo->tipo) == 'Buseta' ? 'selected' : '' }}>Buseta</option>
                            <option value="Microbus" {{ old('tipo', $vehiculo->tipo) == 'Microbus' ? 'selected' : '' }}>Microbús</option>
                            <option value="Camioneta" {{ old('tipo', $vehiculo->tipo) == 'Camioneta' ? 'selected' : '' }}>Camioneta</option>
                        </select>

                        @error('tipo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="capacidad" class="form-label">Capacidad de pasajeros</label>

                        <input
                            type="number"
                            name="capacidad"
                            id="capacidad"
                            class="form-control"
                            value="{{ old('capacidad', $vehiculo->capacidad) }}"
                            min="1"
                            required
                        >

                        @error('capacidad')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>

                        <select name="estado" id="estado" class="form-select" required>
                            <option value="disponible" {{ old('estado', $vehiculo->estado) == 'disponible' ? 'selected' : '' }}>
                                Disponible
                            </option>

                            <option value="mantenimiento" {{ old('estado', $vehiculo->estado) == 'mantenimiento' ? 'selected' : '' }}>
                                Mantenimiento
                            </option>
                        </select>

                        @error('estado')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Actualizar vehículo
                    </button>

                    <a href="{{ route('vehiculo.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
