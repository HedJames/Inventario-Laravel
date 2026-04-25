<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Registrar Compra</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

        <form action="{{ route('entradas.store') }}" method="POST">
            @csrf

            <!-- PROVEEDOR -->
            <label class="block mb-2 font-semibold">Proveedor</label>
            <select name="proveedor_id" class="w-full border p-2 mb-4 rounded">
                <option value="">Seleccione proveedor</option>
                @foreach($proveedores as $proveedor)
                    <option value="{{ $proveedor->id }}">
                        {{ $proveedor->nombre }}
                    </option>
                @endforeach
            </select>

            <!-- PRODUCTOS -->
            <h3 class="mt-4 mb-2 font-bold text-lg">Productos</h3>

            <div class="border p-3 rounded">

                @foreach($productos as $producto)
                    <div class="flex items-center gap-3 mb-2">

                        <!-- CHECK -->
                        <input type="checkbox"
                            name="productos[{{ $producto->id }}][producto_id]"
                            value="{{ $producto->id }}">

                        <!-- NOMBRE -->
                        <span class="w-40">
                            {{ $producto->nombre }}
                        </span>

                        <!-- CANTIDAD -->
                        <input type="number"
                            name="productos[{{ $producto->id }}][cantidad]"
                            placeholder="Cantidad"
                            class="border p-1 w-24 rounded">

                        <!-- PRECIO -->
                        <input type="number" step="0.01"
                            name="productos[{{ $producto->id }}][precio]"
                            placeholder="Precio"
                            class="border p-1 w-24 rounded">

                    </div>
                @endforeach

            </div>

            <!-- BOTÓN -->
            <button class="bg-green-500 text-white px-4 py-2 mt-4 rounded">
                Guardar Compra
            </button>

        </form>

    </div>
</x-app-layout>