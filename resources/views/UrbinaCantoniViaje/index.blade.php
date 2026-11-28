<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Viajes Programados - RF19</title>
    <link rel="stylesheet" href="{{ asset('css/urbina_cantoni_viajes.css') }}">
</head>
<body>
    <h1>Viajes Programados </h1>
    <H2>( Modificar Fecha, Hora y Precio )</H2>
<center>
    @if(session('mensaje'))
        <p style="color: green;"><strong>{{ session('mensaje') }}</strong></p>
    @endif
    </center>

    <center>
    <table class="table" border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Origen</th>
                <th>Destino</th>
                <th>Vehículo</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Precio</th>
                <th>Acción</th>
            </tr>
        </thead>
        </center>
        <tbody>
            @forelse($viajes as $viaje)
                <tr>
                    <td>{{ $viaje->id }}</td>
                    <td>{{ $viaje->origen }}</td>
                    <td>{{ $viaje->destino }}</td>
                    <td>{{ $viaje->vehiculo }}</td>
                    <td>{{ $viaje->fecha }}</td>
                    <td>{{ $viaje->hora }}</td>
                    <td>${{ number_format($viaje->precio, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('urbinacantoni.viajes.editar', $viaje->id) }}">Modificar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No hay viajes registrados todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>