<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Crear Proveedor</h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

        <form action="{{ route('proveedores.store') }}" method="POST">
            @csrf

            <input type="text" name="nombre" placeholder="Nombre"
                class="w-full border p-2 mb-3 rounded">

            <input type="text" name="telefono" placeholder="Teléfono"
                class="w-full border p-2 mb-3 rounded">

            <input type="email" name="email" placeholder="Email"
                class="w-full border p-2 mb-3 rounded">

            <input type="text" name="direccion" placeholder="Dirección"
                class="w-full border p-2 mb-3 rounded">

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Guardar
            </button>

        </form>

    </div>
</x-app-layout>