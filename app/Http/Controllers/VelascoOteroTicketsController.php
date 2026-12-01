<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VelascoOteroTicketsController extends Controller
{
    // RF23: Consultar los tiquetes y sus estados.
    public function VelascoOteroConsultarTickets()
    {
       $tickets = Ticket::with([
    'pasajero',
    'viaje.ruta.origen',
    'viaje.ruta.destino'
])
            ->orderBy('id', 'desc')
            ->get();

       return view('VelascoOteroTicket.index', compact('tickets'));
    }

    // RF23: Actualizar el estado de un tiquete.
    public function VelascoOteroActualizarEstado(Request $request, $id)
    {
        $datos = $request->validate([
            'estado' => [
                'required',
                'string',
                Rule::in(['pendiente', 'pagado', 'cancelado']),
            ],
        ]);

        $ticket = Ticket::findOrFail($id);

        $ticket->update([
            'estado' => $datos['estado'],
        ]);

        return redirect()
            ->route('velascootero.tickets.consultar')
            ->with('success', 'Estado del tiquete actualizado correctamente.');
    }
}
