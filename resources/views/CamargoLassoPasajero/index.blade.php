<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de pasajeros</title>
</head>
<body>
    <h1>Listado de pasajeros registrados</h1>

    @if($pasajeros->isEmpty())
        <p>No hay pasajeros registrados.</p>
    @else
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Identificación</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pasajeros as $pasajero)
                    <tr>
                        <td>{{ $pasajero->id }}</td>
                        <td>{{ $pasajero->nombre }}</td>
                        <td>{{ $pasajero->identificacion }}</td>
                        <td>{{ $pasajero->telefono }}</td>
                        <td>{{ $pasajero->correo }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>