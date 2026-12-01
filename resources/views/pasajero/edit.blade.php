
@extends('layouts.app')

@section('titulo', 'Editar pasajero')

@section('contenido')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h5 class="mb-0">Actualizar información del pasajero</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('pasajero.update', $pasajero->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>

                        <input type="text"
                               name="nombre"
                               class="form-control @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre', $pasajero->nombre) }}"
                               required>

                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Identificación</label>

                        <input type="text"
                               name="identificacion"
                               class="form-control @error('identificacion') is-invalid @enderror"
                               value="{{ old('identificacion', $pasajero->identificacion) }}"
                               required>

                        @error('identificacion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>

                        <input type="text"
                               name="telefono"
                               class="form-control @error('telefono') is-invalid @enderror"
                               value="{{ old('telefono', $pasajero->telefono) }}">

                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>

                        <input type="email"
                               name="correo"
                               class="form-control @error('correo') is-invalid @enderror"
                               value="{{ old('correo', $pasajero->correo) }}">

                        @error('correo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('pasajero.index') }}"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Actualizar pasajero
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
