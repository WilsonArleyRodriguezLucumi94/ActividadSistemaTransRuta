<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CarabaliYeriPasajerosController extends Controller
{
    public function carabaliYeriBuscarPasajeros(Request $request)
    {
        $datos = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
        ]);

        $busqueda = trim((string) ($datos['buscar'] ?? ''));
        $texto = Str::lower(Str::ascii($busqueda));

        $pasajeros = Pasajero::query()
            ->orderBy('nombre')
            ->get()
            ->filter(function ($pasajero) use ($busqueda, $texto) {
                if ($busqueda === '') {
                    return true;
                }

                $nombre = Str::lower(Str::ascii($pasajero->nombre));

                return str_contains($nombre, $texto)
                    || str_contains((string) $pasajero->identificacion, $busqueda);
            });

        return view('carabali_lucumi.pasajeros.index', [
            'pasajeros' => $pasajeros,
            'busqueda' => $busqueda,
        ]);
    }
}