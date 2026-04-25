<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Ventas (Salidas)</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">

        <!-- 🔥 BOTÓN -->
        <a href="{{ route('salidas.create') }}" 
           class="bg-red-500 text-white px-4 py-2 rounded">
            + Nueva Venta
        </a>

        <div class="mt-4">
            @foreach($salidas as $salida)
                <div class="border p-4 mb-3 rounded">
                    <strong>Fecha:</strong> {{ $salida->fecha }} <br>
                    <strong>Total:</strong> S/ {{ $salida->total }}
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>