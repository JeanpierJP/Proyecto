<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lista de productos
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="bg-green-200 text-green-800 px-4 py-2 rounded mb-4 max-w-4xl mx-auto mt-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-4xl mx-auto py-6">
        <a 
            href="{{ route('productos.create') }}" 
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-800"
        >
            + Agregar Producto
        </a>

        <div class="mt-6 bg-white shadow rounded p-4">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="border p-2">ID</th>
                        <th class="border p-2">Nombre</th>
                        <th class="border p-2">Precio</th>
                        <th class="border p-2">Stock</th>
                        <th class="border p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productos as $p)
                        <tr>
                            <td class="border p-2">{{ $p->id }}</td>
                            <td class="border p-2">{{ $p->nombre }}</td>
                            <td class="border p-2">S/ {{ $p->precio }}</td>
                            <td class="border p-2">{{ $p->stock }}</td>

                            {{-- ESTA ES LA PARTE IMPORTANTE --}}
                            <td class="border p-2">
                                <div class="flex gap-2">

                                    {{-- BOTÓN EDITAR --}}
                                    <a 
                                        href="{{ route('productos.edit', $p->id) }}" 
                                        class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600"
                                    >
                                        Editar
                                    </a>




                                    {{-- BOTÓN ELIMINAR --}}
                                    <form action="{{ route('productos.destroy', $p) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            class="bg-red-600 text-white px-3 py-1 rounded"
                                            onclick="return confirm('¿Eliminar este producto?')"
                                        >
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                            {{--  FIN --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
