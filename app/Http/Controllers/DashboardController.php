<?php

namespace App\Http\Controllers;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\Entrada;
use App\Models\Salida;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    return view('dashboard', [
        'productos' => Producto::count(),
        'categorias' => Categoria::count(),
        'proveedores' => Proveedor::count(),
        'entradas' => Entrada::count(),
        'salidas' => Salida::count(),
    ]);
}
}
