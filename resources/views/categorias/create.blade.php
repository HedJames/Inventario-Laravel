<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Categoría
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

        <form action="{{ route('categorias.store') }}" method="POST">
            @csrf

            <input type="text" name="nombre" placeholder="Nombre"
                class="w-full border rounded px-3 py-2 mb-4">

            <textarea name="descripcion" placeholder="Descripción"
                class="w-full border rounded px-3 py-2 mb-4"></textarea>

            <button class="bg-green-500 text-white px-4 py-2 rounded">
                Guardar
            </button>

        </form>
    </div>
</x-app-layout>