<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar pasajeros - Carabalí Lucumí</title>
</head>
<body>
    <main>
        <h1>Búsqueda de pasajeros</h1>

        <form method="GET" action="{{ route('carabali_lucumi.pasajeros.buscar') }}">
            <label for="buscar">Buscar por identificación o nombre</label>
            <input id="buscar" name="buscar" type="search" value="{{ $busqueda }}" maxlength="100">
            <button type="submit">Buscar</button>
        </form>

        @if ($errors->any())
            <div role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if ($pasajeros->isEmpty())
            <p>No se encontraron pasajeros.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Identificación</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pasajeros as $pasajero)
                        <tr>
                            <td>{{ $pasajero->nombre }}</td>
                            <td>{{ $pasajero->identificacion }}</td>
                            <td>{{ $pasajero->telefono ?? 'Sin teléfono' }}</td>
                            <td>{{ $pasajero->correo ?? 'Sin correo' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>