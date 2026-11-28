<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CamargoLassoJuanPasajero extends Model
{
    protected $table = 'pasajeros';
    protected $fillable = ['nombre', 'identificacion', 'telefono', 'correo'];
}
