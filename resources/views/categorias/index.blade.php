<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Categorías
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
        
        <a href="{{ route('categorias.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Nueva categoría
        </a>

        <div class="mt-4">
            @foreach($categorias as $categoria)
                <div class="border p-2 mb-2 rounded">
                    {{ $categoria->nombre }}
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>