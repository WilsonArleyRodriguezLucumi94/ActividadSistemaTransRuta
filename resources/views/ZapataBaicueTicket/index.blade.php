<h1>Cancelar reservas</h1>

@if(session('exito'))
    <p style="color:green">{{ session('exito') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Pasajero</th>
        <th>Viaje</th>
        <th>Asiento</th>
        <th>Estado</th>
        <th>Acción</th>
    </tr>

    @forelse($tickets as $t)
        <tr>
            <td>{{ $t->id }}</td>
            <td>{{ $t->pasajero_id }}</td>
            <td>{{ $t->viaje_id }}</td>
            <td>{{ $t->numero_asiento }}</td>
            <td>{{ $t->estado }}</td>
            <td>
                <form method="POST" action="{{ route('zapata.tickets.cancelar', $t->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" onclick="return confirm('¿Cancelar esta reserva?')">
                        Cancelar
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">No hay tiquetes para cancelar.</td>
        </tr>
    @endforelse
</table>