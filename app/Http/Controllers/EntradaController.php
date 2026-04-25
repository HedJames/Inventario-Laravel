<?php

namespace App\Http\Controllers;
use App\Models\Entrada;
use App\Models\DetalleEntrada;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use App\Models\Kardex;

class EntradaController extends Controller
{
    public function index()
{
    $entradas = Entrada::with('detalles')->get();
    return view('entradas.index', compact('entradas'));
}
public function create()
{
    $proveedores = Proveedor::all();
    $productos = Producto::all();

    return view('entradas.create', compact('proveedores', 'productos'));
}
public function store(Request $request)
{
    $entrada = Entrada::create([
        'fecha' => now(),
        'proveedor_id' => $request->proveedor_id,
        'total' => 0
    ]);

    $total = 0;

foreach ($request->productos ?? [] as $item) {

    $producto = Producto::find($item['producto_id']);

    // ✅ GUARDAR STOCK ANTES
    $stockAntes = $producto->stock;

    // 🔥 AUMENTAR STOCK
    $producto->stock += $item['cantidad'];
    $producto->save();

    // ✅ STOCK DESPUÉS
    $stockDespues = $producto->stock;

    // 🔥 GUARDAR DETALLE
    DetalleEntrada::create([
        'entrada_id' => $entrada->id,
        'producto_id' => $producto->id,
        'cantidad' => $item['cantidad'],
        'precio' => $item['precio']
    ]);

    // 💀 KARDEX
    Kardex::create([
        'producto_id' => $producto->id,
        'tipo' => 'entrada',
        'cantidad' => $item['cantidad'],
        'stock_antes' => $stockAntes,
        'stock_despues' => $stockDespues,
        'referencia_id' => $entrada->id
    ]);

    $total += $item['cantidad'] * $item['precio'];
}

    $entrada->update(['total' => $total]);

    return redirect()->route('productos.index');
}
}
