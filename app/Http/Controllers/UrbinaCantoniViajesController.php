<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UrbinaCantoniViaje;

class UrbinaCantoniViajesController extends Controller
{
    public function UrbinaCantoniListarViajes()
    {
        $viajes = UrbinaCantoniViaje::all();
        return view('UrbinaCantoniViaje.index', compact('viajes'));
    }

    
    public function UrbinaCantoniEditarViaje($id)
    {
        $viaje = UrbinaCantoniViaje::findOrFail($id);
        return view('UrbinaCantoniViaje.edit', compact('viaje'));
    }

    
    public function UrbinaCantoniActualizarViaje(Request $request, $id)
    {
        $request->validate([
            'fecha'  => 'required|date',
            'hora'   => 'required',
            'precio' => 'required|numeric|min:0',
        ]);

        $viaje = UrbinaCantoniViaje::findOrFail($id);
        $viaje->update([
            'fecha'  => $request->fecha,
            'hora'   => $request->hora,
            'precio' => $request->precio,
        ]);

        return redirect()->route('urbinacantoni.viajes.listar')
                         ->with('mensaje', 'Viaje actualizado correctamente.');
    }
}