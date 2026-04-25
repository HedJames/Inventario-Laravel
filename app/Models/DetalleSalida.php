<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleSalida extends Model
{
    public function producto()
{
    return $this->belongsTo(\App\Models\Producto::class);
}

    protected $fillable = [
    'salida_id',
    'producto_id',
    'cantidad',
    'precio'
];
}
