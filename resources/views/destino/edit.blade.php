
@extends('layouts.app')

@section('titulo', 'Editar destino')

@section('contenido')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-warning">
                <h5 class="mb-0">Actualizar información del destino</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('destino.update', $destino->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label">
                            Nombre de la ciudad
                        </label>

                        <input type="text"
                               name="ciudad"
                               class="form-control @error('ciudad') is-invalid @enderror"
                               value="{{ old('ciudad', $destino->ciudad) }}"
                               required>

                        @error('ciudad')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Descripción
                        </label>

                        <textarea name="descripcion"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  rows="4">{{ old('descripcion', $destino->descripcion) }}</textarea>

                        @error('descripcion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="{{ route('destino.index') }}"
                           class="btn btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="btn btn-primary">
                            Actualizar destino
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
