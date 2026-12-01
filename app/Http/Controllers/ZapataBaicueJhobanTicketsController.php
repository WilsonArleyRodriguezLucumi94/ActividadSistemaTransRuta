<?php

namespace App\Http\Controllers;

use App\Models\ZapataBaicueJhobanTicket;

class ZapataBaicueJhobanTicketsController extends Controller
{
    
    public function index()
    {
        $tickets = ZapataBaicueJhobanTicket::where('estado', '!=', 'cancelado')->get();

        return view('ZapataBaicueTicket.index', compact('tickets'));
    }

    
    public function cancelar($id)
    {
        $ticket = ZapataBaicueJhobanTicket::findOrFail($id);

        if ($ticket->estado === 'cancelado') {
            return back()->with('error', 'El tiquete ya está cancelado.');
        }

        $ticket->estado = 'cancelado';
        $ticket->save();

        return redirect()->route('zapata.tickets.index')
            ->with('exito', 'Reserva cancelada correctamente.');
    }
}