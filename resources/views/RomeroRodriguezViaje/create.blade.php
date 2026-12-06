<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programar Viaje - TransRuta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 700px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Programar Nuevo Viaje</h2>
        <a href="{{ route('romerorodriguez.viajes.consultar') }}" class="btn btn-outline-secondary">
            Volver al listado
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes campos:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('romerorodriguez.viajes.guardar') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="ruta_id" class="form-label">Ruta</label>
                    <select name="ruta_id" id="ruta_id" class="form-select" required>
                        <option value="">-- Selecciona una ruta --</option>
                        @foreach($rutas as $ruta)
                            <option value="{{ $ruta->id }}" {{ old('ruta_id') == $ruta->id ? 'selected' : '' }}>
                                {{ $ruta->origen->ciudad ?? 'Origen' }} - {{ $ruta->destino->ciudad ?? 'Destino' }}
                                ({{ $ruta->distancia }} km)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="vehiculo_id" class="form-label">Vehículo</label>
                    <select name="vehiculo_id" id="vehiculo_id" class="form-select" required>
                        <option value="">-- Selecciona un vehículo --</option>
                        @foreach($vehiculos as $vehiculo)
                            <option value="{{ $vehiculo->id }}" {{ old('vehiculo_id') == $vehiculo->id ? 'selected' : '' }}>
                                {{ $vehiculo->placa }} - {{ $vehiculo->tipo }} (Capacidad: {{ $vehiculo->capacidad }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fecha" class="form-label">Fecha del viaje</label>
                        <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="hora" class="form-label">Hora de salida</label>
                        <input type="time" name="hora" id="hora" class="form-control" value="{{ old('hora') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="precio" class="form-label">Precio del tiquete (COP)</label>
                    <input type="number" name="precio" id="precio" class="form-control" min="0" step="100" placeholder="Ej: 45000" value="{{ old('precio') }}" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('romerorodriguez.viajes.consultar') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Guardar viaje
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>