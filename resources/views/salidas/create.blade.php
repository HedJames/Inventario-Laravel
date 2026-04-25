<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Registrar Venta</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

        <form action="{{ route('salidas.store') }}" method="POST">
            @csrf

            <h3 class="mb-2 font-bold">Productos</h3>

            @foreach($productos as $producto)
                <div class="flex gap-2 mb-2 items-center">

                    <input type="checkbox"
                        name="productos[{{ $producto->id }}][producto_id]"
                        value="{{ $producto->id }}">

                    <span class="w-40">
                        {{ $producto->nombre }} (Stock: {{ $producto->stock }})
                    </span>

                    <input type="number"
                        name="productos[{{ $producto->id }}][cantidad]"
                        placeholder="Cantidad"
                        class="border p-1 w-24">

                    <input type="number" step="0.01"
                        name="productos[{{ $producto->id }}][precio]"
                        placeholder="Precio"
                        class="border p-1 w-24">
                </div>
            @endforeach

            <button class="bg-red-500 text-white px-4 py-2 mt-4 rounded">
                Guardar Venta
            </button>

        </form>

    </div>
</x-app-layout>