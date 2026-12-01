
@extends('layouts.app')

@section('titulo', 'Registrar destino')

@section('contenido')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Registrar nuevo destino</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('destino.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="ciudad" class="form-label">Ciudad</label>

                        <input
                            type="text"
                            name="ciudad"
                            id="ciudad"
                            class="form-control"
                            value="{{ old('ciudad') }}"
                            required
                        >

                        @error('ciudad')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>

                        <textarea
                            name="descripcion"
                            id="descripcion"
                            class="form-control"
                        >{{ old('descripcion') }}</textarea>

                        @error('descripcion')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Guardar destino
                    </button>

                    <a href="{{ route('destino.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </form>

            </div>

        </div>

    </div>

</div>

@endsection
