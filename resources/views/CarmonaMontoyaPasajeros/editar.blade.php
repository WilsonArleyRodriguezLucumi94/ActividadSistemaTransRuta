<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar pasajero</title>
</head>
<body>

    <h1>Actualizar información del pasajero</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('carmona_montoya.pasajeros.actualizar', $pasajero->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre"
               value="{{ old('nombre', $pasajero->nombre) }}" required>

        <br><br>

        <label>Identificación:</label>
        <input type="text" name="identificacion"
               value="{{ old('identificacion', $pasajero->identificacion) }}" required>

        <br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono"
               value="{{ old('telefono', $pasajero->telefono) }}">

        <br><br>

        <label>Correo electrónico:</label>
        <input type="email" name="correo"
               value="{{ old('correo', $pasajero->correo) }}">

        <br><br>

        <button type="submit">Actualizar pasajero</button>

    </form>

</body>
</html>
