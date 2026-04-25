<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Productos</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">

        <a href="{{ route('productos.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Nuevo Producto
        </a>

        <div class="mt-4">
            @foreach($productos as $producto)
                <div class="border p-3 mb-2 rounded">
                    <strong>{{ $producto->nombre }}</strong><br>
                    Categoría: {{ $producto->categoria->nombre ?? 'Sin categoría' }}<br>
                    Precio: S/ {{ $producto->precio_venta }}<br>
                    Stock: {{ $producto->stock }}
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>