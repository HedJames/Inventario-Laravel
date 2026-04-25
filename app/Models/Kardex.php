<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    protected $fillable = [
    'producto_id',
    'tipo',
    'cantidad',
    'stock_antes',
    'stock_despues',
    'referencia_id'
];
}
