<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UrbinaCantoniViaje extends Model
{
    use HasFactory;

    protected $table = 'urbina_cantoni_viajes';

    protected $fillable = [
        'origen',
        'destino',
        'vehiculo',
        'fecha',
        'hora',
        'precio',
    ];
}