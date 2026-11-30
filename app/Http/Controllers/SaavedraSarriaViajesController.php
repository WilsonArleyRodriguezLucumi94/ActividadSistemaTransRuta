<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use Illuminate\View\View;

class SaavedraSarriaViajesController extends Controller
{
    public function SaavedraSarriaConsultarViajes(): View
    {
        $viajes = Viaje::with(['ruta.origen', 'ruta.destino'])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->orderBy('id')
            ->paginate(15);

        return view('viajes.saavedra_sarria_listado', ['viajes' => $viajes]);
    }
}
