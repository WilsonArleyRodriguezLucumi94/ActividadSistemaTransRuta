<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use App\Models\Ticket;
use App\Models\Viaje;
use Illuminate\Http\Request;

class TicketVargasCuellarController extends Controller
{
   
    public function index()
    {
        $tickets = Ticket::with([
            'pasajero',
            'viaje.ruta.origen',
            'viaje.ruta.destino',
            'viaje.vehiculo',
        ])
            ->orderByDesc('created_at')
            ->get();

        return view('vargas_cuellar.tickets.index', compact('tickets'));
    }

    
    public function create()
    {
        $pasajeros = Pasajero::orderBy('nombre')->get();

        
        $viajes = Viaje::with([
            'ruta.origen',
            'ruta.destino',
            'vehiculo',
            'tickets' => function ($query) {
                $query->where('estado', '!=', 'cancelado');
            },
        ])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        
        $asientosPorViaje = [];

        foreach ($viajes as $viaje) {
            $capacidad = $viaje->vehiculo->capacidad ?? 0;
            $todosLosAsientos = $capacidad > 0 ? range(1, $capacidad) : [];
            $asientosOcupados = $viaje->tickets->pluck('numero_asiento')->toArray();

            
            $asientosPorViaje[$viaje->id] = array_values(
                array_diff($todosLosAsientos, $asientosOcupados)
            );
        }

        return view(
            'vargas_cuellar.tickets.create',
            compact('pasajeros', 'viajes', 'asientosPorViaje')
        );
    }

    
    public function store(Request $request)
    {
        
        $datos = $request->validate([
            'pasajero_id'    => ['required', 'exists:pasajeros,id'],
            'viaje_id'       => ['required', 'exists:viajes,id'],
            'numero_asiento' => ['required', 'integer', 'min:1'],
        ], [
            'pasajero_id.required'    => 'Debes seleccionar un pasajero.',
            'pasajero_id.exists'      => 'El pasajero seleccionado no es válido.',
            'viaje_id.required'       => 'Debes seleccionar un viaje.',
            'viaje_id.exists'         => 'El viaje seleccionado no es válido.',
            'numero_asiento.required' => 'Debes elegir un número de asiento.',
            'numero_asiento.integer'  => 'El número de asiento debe ser un número entero.',
            'numero_asiento.min'      => 'El número de asiento mínimo es 1.',
        ]);

        
        $viaje = Viaje::with('vehiculo')->findOrFail($datos['viaje_id']);
        $capacidadMaxima = $viaje->vehiculo->capacidad;

        if ($datos['numero_asiento'] > $capacidadMaxima) {
            return back()
                ->withInput()
                ->withErrors([
                    'numero_asiento' => "El asiento {$datos['numero_asiento']} supera la capacidad del vehículo ({$capacidadMaxima} asientos).",
                ]);
        }

        
        $ticketExistente = Ticket::where('viaje_id', $viaje->id)
            ->where('numero_asiento', $datos['numero_asiento'])
            ->first();

        if ($ticketExistente && $ticketExistente->estado !== 'cancelado') {
            return back()
                ->withInput()
                ->withErrors([
                    'numero_asiento' => "El asiento #{$datos['numero_asiento']} ya está ocupado en este viaje.",
                ]);
        }

        
        if ($ticketExistente && $ticketExistente->estado === 'cancelado') {
            $ticketExistente->update([
                'pasajero_id' => $datos['pasajero_id'],
                'estado'      => 'pendiente',
            ]);
        } else {
            Ticket::create([
                'pasajero_id'    => $datos['pasajero_id'],
                'viaje_id'       => $viaje->id,
                'numero_asiento' => $datos['numero_asiento'],
                'estado'         => 'pendiente',
            ]);
        }

        return redirect()
            ->route('vargas_cuellar.tickets.index')
            ->with('success', "¡Reserva registrada con éxito! Asiento #{$datos['numero_asiento']} asignado en estado pendiente.");
    }
}