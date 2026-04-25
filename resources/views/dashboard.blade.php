<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Dashboard</h2>
    </x-slot>

    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- PRODUCTOS -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-bold">📦 Productos</h3>
            <p class="text-2xl">{{ $productos }}</p>
            <a href="{{ route('productos.index') }}" class="text-blue-500">Ver</a>
        </div>

        <!-- CATEGORIAS -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-bold">🗂️ Categorías</h3>
            <p class="text-2xl">{{ $categorias }}</p>
            <a href="{{ route('categorias.index') }}" class="text-blue-500">Ver</a>
        </div>

        <!-- PROVEEDORES -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-bold">🚚 Proveedores</h3>
            <p class="text-2xl">{{ $proveedores }}</p>
            <a href="{{ route('proveedores.index') }}" class="text-blue-500">Ver</a>
        </div>

        <!-- ENTRADAS -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-bold">📥 Entradas</h3>
            <p class="text-2xl">{{ $entradas }}</p>
            <a href="{{ route('entradas.index') }}" class="text-blue-500">Ver</a>
        </div>

        <!-- SALIDAS -->
        <div class="bg-white p-6 rounded shadow">
            <h3 class="text-lg font-bold">📤 Salidas</h3>
            <p class="text-2xl">{{ $salidas }}</p>
            <a href="{{ route('salidas.index') }}" class="text-blue-500">Ver</a>
        </div>

    </div>
</x-app-layout>