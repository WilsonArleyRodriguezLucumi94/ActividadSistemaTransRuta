<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistorialTiquetesController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'identificacion' => ['nullable', 'string', 'max:50'],
        ]);

        $identificacion = trim(
            (string) $request->query('identificacion', '')
        );

        $pasajero = null;
        $busquedaRealizada = $identificacion !== '';

        if ($busquedaRealizada) {
            $pasajero = Pasajero::with([
                'tickets.viaje.ruta.destino',
            ])
                ->where('identificacion', $identificacion)
                ->first();
        }

        return view('historial-tiquetes.index', [
            'pasajero' => $pasajero,
            'identificacion' => $identificacion,
            'busquedaRealizada' => $busquedaRealizada,
        ]);
    }
}
