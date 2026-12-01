
@extends('layouts.app')

@section('titulo', 'Registrar vehículo')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Registrar nuevo vehículo</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('vehiculo.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="placa" class="form-label">Placa</label>

                        <input
                            type="text"
                            name="placa"
                            id="placa"
                            class="form-control"
                            value="{{ old('placa') }}"
                            placeholder="Ejemplo: ABC123"
                            required
                        >

                        @error('placa')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de vehículo</label>

                        <select name="tipo" id="tipo" class="form-select" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="Bus" {{ old('tipo') == 'Bus' ? 'selected' : '' }}>Bus</option>
                            <option value="Buseta" {{ old('tipo') == 'Buseta' ? 'selected' : '' }}>Buseta</option>
                            <option value="Microbus" {{ old('tipo') == 'Microbus' ? 'selected' : '' }}>Microbús</option>
                            <option value="Camioneta" {{ old('tipo') == 'Camioneta' ? 'selected' : '' }}>Camioneta</option>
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
                            value="{{ old('capacidad') }}"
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
                            <option value="disponible">Disponible</option>
                            <option value="mantenimiento">Mantenimiento</option>
                        </select>

                        @error('estado')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar vehículo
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
