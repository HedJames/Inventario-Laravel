<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleEntrada extends Model
{
   protected $fillable = [
    'entrada_id',
    'producto_id',
    'cantidad',
    'precio'
];
}
