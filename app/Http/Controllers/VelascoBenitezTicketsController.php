<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

// Código desarrollado por VelascoBenitez
class VelascoBenitezTicketsController extends Controller
{
    /**
     * RF21: Consultar los tiquetes registrados mostrando pasajero, viaje, asiento y estado.
     * Código desarrollado por VelascoBenitez
     */
    public function VelascoBenitezConsultarTickets(Request $request)
    {
        // Validación mínima para el filtro opcional por estado
        $validated = $request->validate([
            'estado' => 'nullable|in:pendiente,pagado,cancelado',
        ]);

        // Eager Loading completo para evitar consultas N+1
        $query = Ticket::with([
            'pasajero',
            'viaje.ruta.origen',
            'viaje.ruta.destino',
        ])->orderBy('id', 'desc');

        if (!empty($validated['estado'])) {
            $query->where('estado', $validated['estado']);
        }

        $tickets = $query->paginate(10)->withQueryString();

        return view('velascobenitez.tickets.index', compact('tickets'));
    }
}