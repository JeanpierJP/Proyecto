<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Editar Producto</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-6 bg-white p-6 shadow rounded">

        @if ($errors->any())
            <div class="bg-red-200 text-red-800 px-4 py-2 rounded mb-4">
                <strong>Corrige los errores:</strong>
                <ul class="mt-2">
                    @foreach ($errors->all() as $e)
                        <li>- {{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productos.update', $producto) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-2">Nombre:</label>
            <input 
                type="text" 
                name="nombre"
                value="{{ $producto->nombre }}"
                class="w-full border p-2 rounded mb-4"
            >

            <label class="block mb-2">Descripción:</label>
            <textarea 
                name="descripcion"
                class="w-full border p-2 rounded mb-4"
            >{{ $producto->descripcion }}</textarea>

            <label class="block mb-2">Precio:</label>
            <input 
                type="number" 
                step="0.01"
                name="precio"
                value="{{ $producto->precio }}"
                class="w-full border p-2 rounded mb-4"
            >

            <label class="block mb-2">Stock:</label>
            <input 
                type="number" 
                name="stock"
                value="{{ $producto->stock }}"
                class="w-full border p-2 rounded mb-4"
            >

            <button
                class="bg-yellow-500 text-white px-4 py-2 rounded"
            >
                Actualizar
            </button>
        </form>
    </div>
</x-app-layout>
