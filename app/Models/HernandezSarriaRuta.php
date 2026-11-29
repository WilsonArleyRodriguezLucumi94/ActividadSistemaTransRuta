<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HernandezSarriaRuta extends Model
{
    use HasFactory;

    // Código desarrollado por HernandezSarria
    protected $table = 'hernandez_sarria_rutas';

    protected $fillable = [
        'ciudad_origen',
        'ciudad_destino',
        'distancia_km',
        'disponible',
    ];
}