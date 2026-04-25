<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salida;
use App\Models\DetalleSalida;
use App\Models\Producto;
use App\Models\Kardex;
class SalidaController extends Controller
{
    public function index()
{
    $salidas = Salida::with('detalles.producto')->get();
    return view('salidas.index', compact('salidas'));
}
  public function create()
{
    $productos = Producto::all();
    return view('salidas.create', compact('productos'));
}
public function store(Request $request)
{
    $salida = Salida::create([
        'fecha' => now(),
        'total' => 0
    ]);

    $total = 0;

    foreach ($request->productos ?? [] as $item) {

        if (
            empty($item['producto_id']) ||
            empty($item['cantidad']) ||
            empty($item['precio'])
        ) {
            continue;
        }

        $producto = Producto::find($item['producto_id']);

        $cantidad = (int) $item['cantidad'];
        $precio = (float) $item['precio'];

        // ❌ VALIDAR STOCK
        if ($producto->stock < $cantidad) {
            return back()->with('error', 'Stock insuficiente para ' . $producto->nombre);
        }

        $stockAntes = $producto->stock;

        // 🔥 RESTAR STOCK
        $producto->stock -= $cantidad;
        $producto->save();

        $stockDespues = $producto->stock;

        // 🔥 DETALLE
        DetalleSalida::create([
            'salida_id' => $salida->id,
            'producto_id' => $producto->id,
            'cantidad' => $cantidad,
            'precio' => $precio
        ]);

        // 💀 KARDEX
        Kardex::create([
            'producto_id' => $producto->id,
            'tipo' => 'salida',
            'cantidad' => $cantidad,
            'stock_antes' => $stockAntes,
            'stock_despues' => $stockDespues,
            'referencia_id' => $salida->id
        ]);

        $total += $cantidad * $precio;
    }

    $salida->update(['total' => $total]);

    return redirect()->route('productos.index');
}
}
