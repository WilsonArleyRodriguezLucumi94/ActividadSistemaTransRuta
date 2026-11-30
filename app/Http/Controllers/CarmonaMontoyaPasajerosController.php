<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasajero;

class CarmonaMontoyaPasajerosController extends Controller
{
    // Mostrar formulario para editar un pasajero
    public function editarPasajero($id)
    {
        $pasajero = Pasajero::findOrFail($id);

        return view(
            'CarmonaMontoyaPasajeros.editar',
            compact('pasajero')
        );
    }

    // Actualizar información del pasajero
    public function actualizarPasajero(Request $request, $id)
    {
        $pasajero = Pasajero::findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'identificacion' => 'required|string|max:255|unique:pasajeros,identificacion,' . $id,
            'telefono' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255|unique:pasajeros,correo,' . $id
        ]);

        $pasajero->update($datos);

        return redirect()
            ->route('carmona_montoya.pasajeros.editar', $id)
            ->with('success', 'Pasajero actualizado correctamente.');
    }

}