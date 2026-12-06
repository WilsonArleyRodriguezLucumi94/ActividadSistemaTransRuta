<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar Tiquete - TransRuta</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden border border-slate-200">
        <!-- Encabezado -->
        <div class="bg-slate-900 text-white px-6 py-5 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wider text-sky-400 font-semibold">Módulo de Tiquetes · RF20</p>
                <h1 class="text-xl font-bold mt-1">Reservar Tiquete de Viaje</h1>
            </div>
            <a href="{{ route('vargas_cuellar.tickets.index') }}"
               class="text-sm bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-2 rounded-lg border border-slate-700 transition">
                Ver Reservas
            </a>
        </div>

        <div class="p-6">
            <!-- Errores de validación -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-r-lg">
                    <p class="font-semibold text-sm mb-1">No se pudo completar la reserva:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Aviso si aún no hay pasajeros o viajes en la base de datos -->
            @if ($pasajeros->isEmpty() || $viajes->isEmpty())
                <div class="mb-6 bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 rounded-r-lg text-sm">
                    <p class="font-semibold">Faltan datos base en la base de datos</p>
                    <p class="mt-1">
                        Para reservar un tiquete debe existir al menos un <strong>pasajero</strong> y un <strong>viaje</strong> registrado.
                    </p>
                </div>
            @endif

            <form action="{{ route('vargas_cuellar.tickets.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Selección de Pasajero -->
                <div>
                    <label for="pasajero_id" class="block text-sm font-semibold text-slate-700 mb-1">
                        Pasajero <span class="text-red-500">*</span>
                    </label>
                    <select name="pasajero_id" id="pasajero_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Seleccione un pasajero --</option>
                        @foreach ($pasajeros as $pasajero)
                            <option value="{{ $pasajero->id }}" {{ old('pasajero_id') == $pasajero->id ? 'selected' : '' }}>
                                {{ $pasajero->nombre }} (ID: {{ $pasajero->identificacion }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Selección de Viaje -->
                <div>
                    <label for="viaje_id" class="block text-sm font-semibold text-slate-700 mb-1">
                        Viaje programado <span class="text-red-500">*</span>
                    </label>
                    <select name="viaje_id" id="viaje_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Seleccione un viaje --</option>
                        @foreach ($viajes as $viaje)
                            @php
                                $libres = count($asientosPorViaje[$viaje->id] ?? []);
                            @endphp
                            <option value="{{ $viaje->id }}"
                                    data-precio="{{ number_format($viaje->precio, 0, ',', '.') }}"
                                    data-capacidad="{{ $viaje->vehiculo->capacidad ?? 0 }}"
                                    {{ old('viaje_id') == $viaje->id ? 'selected' : '' }}>
                                {{ $viaje->ruta->origen->ciudad ?? 'Origen' }} → {{ $viaje->ruta->destino->ciudad ?? 'Destino' }}
                                | {{ $viaje->fecha->format('d/m/Y') }} {{ \Carbon\Carbon::parse($viaje->hora)->format('H:i') }}
                                | Bus: {{ $viaje->vehiculo->placa ?? 'N/A' }}
                                ({{ $libres }} asientos libres)
                            </option>
                        @endforeach
                    </select>
                    <p id="info-viaje" class="text-xs text-slate-500 mt-1.5 hidden"></p>
                </div>

                <!-- Selección de Asiento Disponible -->
                <div>
                    <label for="numero_asiento" class="block text-sm font-semibold text-slate-700 mb-1">
                        Número de asiento disponible <span class="text-red-500">*</span>
                    </label>
                    <select name="numero_asiento" id="numero_asiento" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Primero seleccione un viaje --</option>
                    </select>
                </div>

                <!-- Estado inicial informativo -->
                <div class="bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 flex items-center justify-between text-sm">
                    <span class="text-slate-600">Estado inicial de la reserva:</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        Pendiente de pago
                    </span>
                </div>

                <!-- Botones -->
                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('vargas_cuellar.tickets.index') }}"
                       class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Confirmar Reserva
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const asientosPorViaje = @json($asientosPorViaje);
        const asientoAnterior = @json(old('numero_asiento'));
        const selectViaje = document.getElementById('viaje_id');
        const selectAsiento = document.getElementById('numero_asiento');
        const infoViaje = document.getElementById('info-viaje');

        function actualizarAsientos() {
            const viajeId = selectViaje.value;
            selectAsiento.innerHTML = '';

            if (!viajeId) {
                selectAsiento.innerHTML = '<option value="">-- Primero seleccione un viaje --</option>';
                infoViaje.classList.add('hidden');
                return;
            }

            const opcionSeleccionada = selectViaje.options[selectViaje.selectedIndex];
            const precio = opcionSeleccionada.dataset.precio;
            const capacidad = opcionSeleccionada.dataset.capacidad;
            const disponibles = asientosPorViaje[viajeId] || [];

            infoViaje.textContent = `Tarifa del tiquete: $${precio} · Capacidad total del vehículo: ${capacidad} asientos · Disponibles: ${disponibles.length}`;
            infoViaje.classList.remove('hidden');

            if (disponibles.length === 0) {
                selectAsiento.innerHTML = '<option value="">No hay asientos disponibles en este viaje</option>';
                return;
            }

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = '-- Seleccione un asiento libre --';
            selectAsiento.appendChild(placeholder);

            disponibles.forEach(num => {
                const option = document.createElement('option');
                option.value = num;
                option.textContent = `Asiento #${num}`;
                if (String(asientoAnterior) === String(num)) {
                    option.selected = true;
                }
                selectAsiento.appendChild(option);
            });
        }

        selectViaje.addEventListener('change', actualizarAsientos);
        // Ejecutar al cargar por si hay un valor previo tras validación
        actualizarAsientos();
    </script>
</body>
</html>