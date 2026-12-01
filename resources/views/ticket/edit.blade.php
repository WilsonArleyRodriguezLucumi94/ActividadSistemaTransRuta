
@extends('layouts.app')

@section('titulo', 'Editar tiquete')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h5 class="mb-0">Editar tiquete #{{ $ticket->id }}</h5>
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

                <form action="{{ route('ticket.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="pasajero_id" class="form-label">Pasajero</label>

                        <select name="pasajero_id" id="pasajero_id"
                            class="form-select" required>

                            @foreach($pasajeros as $pasajero)
                                <option
                                    value="{{ $pasajero->id }}"
                                    {{ old('pasajero_id', $ticket->pasajero_id) == $pasajero->id ? 'selected' : '' }}
                                >
                                    {{ $pasajero->nombre }} - {{ $pasajero->identificacion }}
                                </option>
                            @endforeach

                        </select>

                        @error('pasajero_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="viaje_id" class="form-label">Viaje</label>

                        <select name="viaje_id" id="viaje_id"
                            class="form-select" required>

                            @foreach($viajes as $viaje)
                                <option
                                    value="{{ $viaje->id }}"
                                    {{ old('viaje_id', $ticket->viaje_id) == $viaje->id ? 'selected' : '' }}
                                >
                                    {{ $viaje->ruta->origen->ciudad ?? 'Sin origen' }}
                                    →
                                    {{ $viaje->ruta->destino->ciudad ?? 'Sin destino' }}
                                    | {{ \Carbon\Carbon::parse($viaje->fecha)->format('d/m/Y') }}
                                    | {{ substr($viaje->hora, 0, 5) }}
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
                            value="{{ old('numero_asiento', $ticket->numero_asiento) }}"
                            min="1"
                            required
                        >

                        @error('numero_asiento')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado del tiquete</label>

                        <select name="estado" id="estado" class="form-select" required>
                            <option value="pendiente"
                                {{ old('estado', $ticket->estado) == 'pendiente' ? 'selected' : '' }}>
                                Pendiente
                            </option>

                            <option value="pagado"
                                {{ old('estado', $ticket->estado) == 'pagado' ? 'selected' : '' }}>
                                Pagado
                            </option>

                            <option value="cancelado"
                                {{ old('estado', $ticket->estado) == 'cancelado' ? 'selected' : '' }}>
                                Cancelado
                            </option>
                        </select>

                        @error('estado')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">
                        Actualizar tiquete
                    </button>

                    <a href="{{ route('ticket.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
