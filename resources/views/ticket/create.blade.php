
@extends('layouts.app')

@section('titulo', 'Reservar tiquete')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Registrar nueva reserva</h5>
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

                @if($pasajeros->isEmpty())
                    <div class="alert alert-warning">
                        No hay pasajeros registrados.
                        <a href="{{ route('pasajero.create') }}">Registrar pasajero</a>
                    </div>

                @elseif($viajes->isEmpty())
                    <div class="alert alert-warning">
                        No hay viajes futuros disponibles para reservar.
                        <a href="{{ route('viaje.create') }}">Programar viaje</a>
                    </div>

                @else

                    <form action="{{ route('ticket.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="pasajero_id" class="form-label">
                                Pasajero
                            </label>

                            <select name="pasajero_id" id="pasajero_id"
                                class="form-select" required>

                                <option value="">Seleccione un pasajero</option>

                                @foreach($pasajeros as $pasajero)
                                    <option
                                        value="{{ $pasajero->id }}"
                                        {{ old('pasajero_id') == $pasajero->id ? 'selected' : '' }}
                                    >
                                        {{ $pasajero->nombre }}
                                        - {{ $pasajero->identificacion }}
                                    </option>
                                @endforeach

                            </select>

                            @error('pasajero_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="viaje_id" class="form-label">
                                Viaje
                            </label>

                            <select name="viaje_id" id="viaje_id"
                                class="form-select" required>

                                <option value="">Seleccione un viaje</option>

                                @foreach($viajes as $viaje)
                                    <option
                                        value="{{ $viaje->id }}"
                                        {{ old('viaje_id') == $viaje->id ? 'selected' : '' }}
                                    >
                                        {{ $viaje->ruta->origen->ciudad ?? 'Sin origen' }}
                                        →
                                        {{ $viaje->ruta->destino->ciudad ?? 'Sin destino' }}
                                        | {{ \Carbon\Carbon::parse($viaje->fecha)->format('d/m/Y') }}
                                        | {{ substr($viaje->hora, 0, 5) }}
                                        | {{ $viaje->vehiculo->placa ?? 'Sin vehículo' }}
                                    </option>
                                @endforeach

                            </select>

                            @error('viaje_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="numero_asiento" class="form-label">
                                Número de asiento
                            </label>

                            <input
                                type="number"
                                name="numero_asiento"
                                id="numero_asiento"
                                class="form-control"
                                value="{{ old('numero_asiento') }}"
                                min="1"
                                placeholder="Ejemplo: 15"
                                required
                            >

                            <small class="text-muted">
                                El asiento debe estar dentro de la capacidad del vehículo.
                            </small>

                            @error('numero_asiento')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            El tiquete se registrará inicialmente con estado
                            <strong>Pendiente</strong>.
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Reservar tiquete
                        </button>

                        <a href="{{ route('ticket.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>

                    </form>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection
