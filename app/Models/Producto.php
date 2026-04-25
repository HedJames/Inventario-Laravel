<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    public function categoria(){
        return $this->belongsTo(Categoria::Class);
    }
    protected $fillable=[
        'nombre',
        'descripcion',
        'precio_compra',
        'precio_venta',
        'stock',
        'categoria_id'
    ];
}
