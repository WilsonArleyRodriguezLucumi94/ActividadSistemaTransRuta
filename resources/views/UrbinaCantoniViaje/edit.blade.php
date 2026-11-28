
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Viaje - RF19</title>
    <link rel="stylesheet" href="{{ asset('css/urbina_cantoni_viajes_editar.css') }}">
    
</head>
<body>
    
    <h1>Modificar Viaje </h1>
    <H2>#{{ $viaje->id }} ({{ $viaje->origen }} - {{ $viaje->destino }})</H2>
<CENTER>
    <form action="{{ route('urbinacantoni.viajes.actualizar', $viaje->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Fecha:</label><br>
        <input type="date" name="fecha" value="{{ old('fecha', $viaje->fecha) }}" required><br><br>

        <label>Hora:</label><br>
        <input type="time" name="hora" value="{{ old('hora', $viaje->hora) }}" required><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $viaje->precio) }}" required><br><br>

        <button type="submit">Guardar cambios</button>
        <a href="{{ route('urbinacantoni.viajes.listar') }}">Cancelar</a>
    </form>
    </CENTER>
</body>
</html>