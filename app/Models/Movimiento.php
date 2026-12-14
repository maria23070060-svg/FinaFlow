<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $fillable = ['user_id', 'tipo_tarjeta', 'titulo', 'detalle', 'monto', 'es_abono'];
}
