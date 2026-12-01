<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZapataBaicueJhobanTicket extends Model
{
    protected $table = 'tickets';

    protected $fillable = ['pasajero_id', 'viaje_id', 'numero_asiento', 'estado'];
}
