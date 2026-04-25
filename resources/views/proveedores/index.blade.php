<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Proveedores</h2>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">

        <a href="{{ route('proveedores.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Nuevo Proveedor
        </a>

        <div class="mt-4">
            @foreach($proveedores as $proveedor)
                <div class="border p-3 mb-2 rounded">
                    <strong>{{ $proveedor->nombre }}</strong><br>
                    Tel: {{ $proveedor->telefono }}<br>
                    Email: {{ $proveedor->email }}
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>