<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class VelascoPortillaTicketController extends Controller
{
    public function VelascoPortillaDetalleTicket($id)
    {
        $ticket = Ticket::with(['pasajero', 'viaje.ruta.origen', 'viaje.ruta.destino'])->findOrFail($id);

        return view('VelascoPortillaTicket.detalle_ticket', compact('ticket'));
    }
}