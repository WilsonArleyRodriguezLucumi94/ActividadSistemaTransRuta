<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Rutas Disponibles - TransRuta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Rutas Disponibles (RF09 - HernandezSarria)</h4>
            </div>
            <div class="card-body">
                @if($rutas->isEmpty())
                    <div class="alert alert-info">
                        No hay rutas disponibles registradas en este momento.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Ciudad de Origen</th>
                                    <th>Ciudad de Destino</th>
                                    <th>Distancia (km)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rutas as $ruta)
                                    <tr>
                                        <td>{{ $ruta->id }}</td>
                                        <td>{{ $ruta->ciudad_origen }}</td>
                                        <td>{{ $ruta->ciudad_destino }}</td>
                                        <td>{{ number_format($ruta->distancia_km, 2) }} km</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>