<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salida extends Model
{
    protected $fillable = ['fecha', 'total'];

public function detalles()
{
    return $this->hasMany(DetalleSalida::class);
}
}
