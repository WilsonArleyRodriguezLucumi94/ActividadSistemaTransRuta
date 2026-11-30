<!DOCTYPE html>
<html lang="es-CO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viajes programados | TransRuta</title>
    <link rel="stylesheet" href="{{ asset('css/saavedra_sarria_viajes.css') }}">
</head>
<body>
    <header class="barra">
        <div class="contenedor marca">
            <span class="simbolo" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M7 23V11a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v12a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2Z"/>
                    <path d="M7 17h18M11 25v3m10-3v3M10 21h3m6 0h3"/>
                </svg>
            </span>
            <span>TransRuta</span>
            <span class="descriptor">Transporte intermunicipal</span>
        </div>
    </header>

    <main class="contenedor">
        <p class="etiqueta">Consulta de horarios</p>
        <h1>Viajes programados</h1>
        <p class="entrada">Consulta el recorrido, la salida y el precio de cada viaje.</p>

        <section class="panel" aria-labelledby="titulo-salidas">
            <div class="encabezado">
                <h2 id="titulo-salidas">Listado de salidas</h2>
                <span class="cantidad">{{ $viajes->total() }} {{ $viajes->total() === 1 ? 'viaje' : 'viajes' }}</span>
            </div>

            @if ($viajes->total() === 0)
                <p class="vacio">Todavía no hay viajes programados.</p>
            @elseif ($viajes->isEmpty())
                <p class="vacio">Esta página no tiene salidas. <a href="{{ $viajes->url(1) }}">Ir a la primera página</a></p>
            @else
                <div class="tabla-scroll" role="region" aria-label="Tabla de viajes programados" tabindex="0">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Origen</th>
                                <th scope="col">Destino</th>
                                <th scope="col">Fecha</th>
                                <th scope="col">Hora</th>
                                <th scope="col" class="precio">Precio (COP)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($viajes as $viaje)
                                <tr>
                                    <td class="ciudad">{{ $viaje->ruta->origen->ciudad }}</td>
                                    <td class="ciudad">{{ $viaje->ruta->destino->ciudad }}</td>
                                    <td>{{ $viaje->fecha->format('d/m/Y') }}</td>
                                    <td>{{ substr($viaje->hora, 0, 5) }}</td>
                                    <td class="precio">$ {{ number_format((float) $viaje->precio, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            @if ($viajes->hasPages() && $viajes->isNotEmpty())
                <nav class="paginacion" aria-label="Páginas del listado">
                    <span>Página {{ $viajes->currentPage() }} de {{ $viajes->lastPage() }}</span>
                    <div>
                        @if ($viajes->previousPageUrl())
                            <a href="{{ $viajes->previousPageUrl() }}" rel="prev">Anterior</a>
                        @endif
                        @if ($viajes->nextPageUrl())
                            <a href="{{ $viajes->nextPageUrl() }}" rel="next">Siguiente</a>
                        @endif
                    </div>
                </nav>
            @endif
        </section>
    </main>
</body>
</html>
