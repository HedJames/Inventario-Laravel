<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Entradas</h2>
    </x-slot>

    <div class="p-6">

        <a href="{{ route('entradas.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Nueva Compra
        </a>

        <div class="mt-4">
            @foreach($entradas as $entrada)
                <div class="border p-3 mb-2 rounded">
                    Fecha: {{ $entrada->fecha }} <br>
                    Total: S/ {{ $entrada->total }}
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>