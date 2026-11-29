<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HernandezSarriaRuta;

class HernandezSarriaRutasController extends Controller
{
    // Código desarrollado por HernandezSarria - RF09
    public function HernandezSarriaConsultarRutas()
    {
        $rutas = HernandezSarriaRuta::where('disponible', true)->get();

        return view('HernandezRuta.index', compact('rutas'));
    }
}