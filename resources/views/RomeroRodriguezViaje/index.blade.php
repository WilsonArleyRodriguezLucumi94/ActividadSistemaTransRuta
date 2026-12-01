<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viajes Programados - TransRuta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Gestión de Viajes</h2>
            <small class="text-muted">Sistema TransRuta - Programación de viajes (RF15)</small>
        </div>
        <a href="{{ route('romerorodriguez.viajes.crear') }}" class="btn btn-primary">
            + Programar nuevo viaje
        </a>
    </div>

    @if(session('mensaje'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('mensaje') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Ruta</th>
                            <th>Vehículo</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($viajes as $viaje)
                            <tr>
                                <td>{{ $viaje->id }}</td>
                                <td>
                                    {{ $viaje->ruta->origen->ciudad ?? 'Sin origen' }}
                                    &rarr;
                                    {{ $viaje->ruta->destino->ciudad ?? 'Sin destino' }}
                                </td>
                                <td>
                                    {{ $viaje->vehiculo->placa ?? 'Sin placa' }}
                                    <span class="text-muted">({{ $viaje->vehiculo->tipo ?? 'N/A' }})</span>
                                </td>
                                <td>{{ $viaje->fecha ? $viaje->fecha->format('d/m/Y') : '' }}</td>
                                <td>{{ $viaje->hora }}</td>
                                <td>$ {{ number_format($viaje->precio, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No hay viajes programados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>