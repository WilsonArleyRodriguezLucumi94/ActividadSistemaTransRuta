<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta nme="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="{{ asset('css/hewitt_leiva.css') }}">
</head>
<body>

    <div class="contenedor">
        <h2>Consultar Viajes</h2>

        <form action="{{ route('hewittleiva.viajes.consultar') }}" method="GET" class="formulario">
            <label><strong>Seleccione una Ruta:</strong></label>
            
            <select name="ruta_id" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
                <option value="">Todas las rutas</option>
                
                @foreach ($rutas as $ruta)
                    <option value="{{ $ruta->id }}" {{ $ruta_id == $ruta->id ? 'selected' : '' }}>
                        {{ $ruta->origen->ciudad ?? '' }} - {{ $ruta->destino->ciudad ?? '' }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Buscar</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Ruta</th>
                    <th>Vehículo</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($viajes as $viaje)
                    <tr>
                        <td>
                            {{ $viaje->ruta->origen->ciudad ?? '' }} - 
                            {{ $viaje->ruta->destino->ciudad ?? '' }}
                        </td>
                        
                        <td>
                            {{ $viaje->vehiculo->placa ?? '' }} 
                            ({{ $viaje->vehiculo->tipo ?? '' }})
                        </td>
                        
                        <td>{{ \Carbon\Carbon::parse($viaje->fecha)->format('d/m/Y') }}</td>
                    
                        <td>{{ $viaje->hora }}</td>
            
                        <td>${{ number_format($viaje->precio, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: gray; padding: 20px;">
                            No se encontraron viajes.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>