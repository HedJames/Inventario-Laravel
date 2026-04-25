<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrada extends Model
{
    protected $fillable = ['fecha', 'proveedor_id', 'total'];

public function detalles()
{
    return $this->hasMany(DetalleEntrada::class);
}
}
