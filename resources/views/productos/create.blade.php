<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Crear Producto</h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf

            <input type="text" name="nombre" placeholder="Nombre"
                class="w-full border p-2 mb-3 rounded">

            <textarea name="descripcion" placeholder="Descripción"
                class="w-full border p-2 mb-3 rounded"></textarea>

            <input type="number" step="0.01" name="precio_compra" placeholder="Precio Compra"
                class="w-full border p-2 mb-3 rounded">

            <input type="number" step="0.01" name="precio_venta" placeholder="Precio Venta"
                class="w-full border p-2 mb-3 rounded">

            <input type="number" name="stock" placeholder="Stock"
                class="w-full border p-2 mb-3 rounded">

            <!-- SELECT 🔥 -->
            <select name="categoria_id" class="w-full border p-2 mb-3 rounded">
                <option value="">Seleccione categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}">
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Guardar
            </button>

        </form>

    </div>
</x-app-layout>