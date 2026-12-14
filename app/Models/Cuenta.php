<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    protected $fillable = ['user_id', 'saldo_debito', 'limite_credito', 'deuda_credito'];
}
