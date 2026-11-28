<?php

namespace App\Http\Controllers;

use App\Models\CamargoLassoJuanPasajero;

class CamargoLassoJuanPasajerosController extends Controller
{
    public function CamargoLassoJuanConsultarPasajeros()
    {
        // Código desarrollado por CamargoLassoJuan
        $pasajeros = CamargoLassoJuanPasajero::orderBy('nombre')->get();

        return view('CamargoLassoPasajero.index', compact('pasajeros'));
    }
}