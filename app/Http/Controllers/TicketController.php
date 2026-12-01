<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Pasajero;
use App\Models\Viaje;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    // Mostrar todos los tiquetes
    public function index()
    {
        $tickets = Ticket::with([
            'pasajero',
            'viaje.ruta.origen',
            'viaje.ruta.destino',
            'viaje.vehiculo'
        ])
        ->orderBy('id', 'desc')
        ->get();

        return view('ticket.index', compact('tickets'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $pasajeros = Pasajero::orderBy('nombre')->get();

        $viajes = Viaje::with([
            'ruta.origen',
            'ruta.destino',
            'vehiculo'
        ])
        ->whereDate('fecha', '>=', now()->toDateString())
        ->orderBy('fecha')
        ->orderBy('hora')
        ->get();

        return view('ticket.create', compact('pasajeros', 'viajes'));
    }

    // Registrar un nuevo tiquete
    public function store(Request $request)
    {
        $datos = $request->validate([
            'pasajero_id' => ['required', 'exists:pasajeros,id'],
            'viaje_id' => ['required', 'exists:viajes,id'],
            'numero_asiento' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($datos) {

            $viaje = Viaje::with('vehiculo')
                ->findOrFail($datos['viaje_id']);

            if ($viaje->fecha < now()->toDateString()) {
                throw ValidationException::withMessages([
                    'viaje_id' => 'No se pueden reservar viajes que ya pasaron.',
                ]);
            }

            if ($datos['numero_asiento'] > $viaje->vehiculo->capacidad) {
                throw ValidationException::withMessages([
                    'numero_asiento' => 'El número de asiento supera la capacidad del vehículo.',
                ]);
            }

            $ocupado = Ticket::where('viaje_id', $datos['viaje_id'])
                ->where('numero_asiento', $datos['numero_asiento'])
                ->whereIn('estado', ['pendiente', 'pagado'])
                ->exists();

            if ($ocupado) {
                throw ValidationException::withMessages([
                    'numero_asiento' => 'Este asiento ya está reservado para el viaje seleccionado.',
                ]);
            }

            Ticket::create([
                'pasajero_id' => $datos['pasajero_id'],
                'viaje_id' => $datos['viaje_id'],
                'numero_asiento' => $datos['numero_asiento'],
                'estado' => 'pendiente',
            ]);
        });

        return redirect()
            ->route('ticket.index')
            ->with('success', 'Tiquete reservado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Ticket $ticket)
    {
        $pasajeros = Pasajero::orderBy('nombre')->get();

        $viajes = Viaje::with([
            'ruta.origen',
            'ruta.destino',
            'vehiculo'
        ])
        ->whereDate('fecha', '>=', now()->toDateString())
        ->orWhere('id', $ticket->viaje_id)
        ->orderBy('fecha')
        ->orderBy('hora')
        ->get();

        return view('ticket.edit', compact(
            'ticket',
            'pasajeros',
            'viajes'
        ));
    }

    // Actualizar un tiquete
    public function update(Request $request, Ticket $ticket)
    {
        $datos = $request->validate([
            'pasajero_id' => ['required', 'exists:pasajeros,id'],
            'viaje_id' => ['required', 'exists:viajes,id'],
            'numero_asiento' => ['required', 'integer', 'min:1'],
            'estado' => [
                'required',
                Rule::in(['pendiente', 'pagado', 'cancelado']),
            ],
        ]);

        DB::transaction(function () use ($datos, $ticket) {

            $viaje = Viaje::with('vehiculo')
                ->findOrFail($datos['viaje_id']);

            if (
                $datos['estado'] !== 'cancelado' &&
                $viaje->fecha < now()->toDateString()
            ) {
                throw ValidationException::withMessages([
                    'viaje_id' => 'No se puede asignar una reserva activa a un viaje pasado.',
                ]);
            }

            if ($datos['numero_asiento'] > $viaje->vehiculo->capacidad) {
                throw ValidationException::withMessages([
                    'numero_asiento' => 'El número de asiento supera la capacidad del vehículo.',
                ]);
            }

            if ($datos['estado'] !== 'cancelado') {

                $ocupado = Ticket::where('viaje_id', $datos['viaje_id'])
                    ->where('numero_asiento', $datos['numero_asiento'])
                    ->whereIn('estado', ['pendiente', 'pagado'])
                    ->where('id', '!=', $ticket->id)
                    ->exists();

                if ($ocupado) {
                    throw ValidationException::withMessages([
                        'numero_asiento' => 'Este asiento ya está reservado para el viaje seleccionado.',
                    ]);
                }
            }

            $ticket->update($datos);
        });

        return redirect()
            ->route('ticket.index')
            ->with('success', 'Tiquete actualizado correctamente.');
    }

    // Consultar detalle de un tiquete
    public function show(Ticket $ticket)
    {
        $ticket->load([
            'pasajero',
            'viaje.ruta.origen',
            'viaje.ruta.destino',
            'viaje.vehiculo'
        ]);

        return view('ticket.show', compact('ticket'));
    }

    // Cancelar un tiquete
    public function destroy(Ticket $ticket)
    {
        if ($ticket->estado === 'cancelado') {
            return redirect()
                ->route('ticket.index')
                ->with('error', 'Este tiquete ya se encuentra cancelado.');
        }

        $ticket->update([
            'estado' => 'cancelado'
        ]);

        return redirect()
            ->route('ticket.index')
            ->with('success', 'Reserva cancelada. El asiento está disponible nuevamente.');
    }
}
