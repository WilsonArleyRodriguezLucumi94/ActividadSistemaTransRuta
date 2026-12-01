<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use App\Models\Ruta;
use Illuminate\Http\Request;

class HewittLeivaViajesController extends Controller
{
    public function HewittLeivaConsultarViajes(Request $request)
    {
        $ruta_id = $request->input('ruta_id');

        $rutas = Ruta::with(['origen', 'destino'])->get();

        if ($ruta_id) {
            $viajes = Viaje::with(['ruta.origen', 'ruta.destino', 'vehiculo'])
                           ->where('ruta_id', $ruta_id)->get();
        } else {
            $viajes = Viaje::with(['ruta.origen', 'ruta.destino', 'vehiculo'])->get();
        }

        return view('hewitt_leiva.viajes.index', compact('viajes', 'rutas', 'ruta_id'));
    }
}