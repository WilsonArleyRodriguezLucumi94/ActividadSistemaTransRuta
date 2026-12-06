<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiquetes Reservados - TransRuta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Encabezado -->
        <div class="bg-slate-900 text-white px-6 py-5 rounded-t-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider text-sky-400 font-semibold">Sistema TransRuta · Vargas Cuéllar</p>
                <h1 class="text-xl font-bold mt-1">Tiquetes y Reservas Registradas</h1>
            </div>
            <a href="{{ route('vargas_cuellar.tickets.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-sm font-semibold transition">
                + Reservar Nuevo Tiquete
            </a>
        </div>

        <div class="bg-white rounded-b-xl shadow-md border border-t-0 border-slate-200 p-6">
            <!-- Mensaje de confirmación al guardar -->
            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-r-lg text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($tickets->isEmpty())
                <div class="text-center py-12 text-slate-500">
                    <p class="text-base font-medium text-slate-700">Aún no hay tiquetes reservados.</p>
                    <p class="text-sm mt-1">Haz clic en <strong>+ Reservar Nuevo Tiquete</strong> para registrar la primera reserva.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase text-slate-500 bg-slate-50">
                                <th class="py-3 px-4">ID</th>
                                <th class="py-3 px-4">Pasajero</th>
                                <th class="py-3 px-4">Ruta</th>
                                <th class="py-3 px-4">Fecha y Hora</th>
                                <th class="py-3 px-4">Vehículo</th>
                                <th class="py-3 px-4 text-center">Asiento</th>
                                <th class="py-3 px-4">Valor</th>
                                <th class="py-3 px-4">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                            @foreach ($tickets as $ticket)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-4 font-semibold text-slate-900">#{{ $ticket->id }}</td>
                                    <td class="py-3 px-4">
                                        <p class="font-medium text-slate-900">{{ $ticket->pasajero->nombre ?? 'N/A' }}</p>
                                        <p class="text-xs text-slate-500">ID: {{ $ticket->pasajero->identificacion ?? '' }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        {{ $ticket->viaje->ruta->origen->ciudad ?? 'Origen' }}
                                        →
                                        {{ $ticket->viaje->ruta->destino->ciudad ?? 'Destino' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        {{ $ticket->viaje->fecha ? $ticket->viaje->fecha->format('d/m/Y') : '' }}
                                        <span class="text-xs text-slate-500 block">
                                            {{ \Carbon\Carbon::parse($ticket->viaje->hora)->format('H:i') }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs">{{ $ticket->viaje->vehiculo->placa ?? 'N/A' }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-block bg-slate-100 border border-slate-300 text-slate-800 font-bold px-2.5 py-0.5 rounded">
                                            #{{ $ticket->numero_asiento }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-medium">
                                        ${{ number_format($ticket->viaje->precio ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4">
                                        @if ($ticket->estado === 'pagado')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Pagado</span>
                                        @elseif ($ticket->estado === 'cancelado')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Cancelado</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pendiente</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</body>
</html>