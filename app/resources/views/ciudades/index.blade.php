<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Ciudades
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if(session('success'))
                    <p class="mb-4 text-green-600">{{ session('success') }}</p>
                @endif

                @if(session('error'))
                    <p class="mb-4 text-red-600">{{ session('error') }}</p>
                @endif

                @can('administrar')
                    <a href="{{ route('ciudades.create') }}"
                       class="inline-block bg-gray-800 text-white px-4 py-2 rounded mb-4">
                        Nueva ciudad
                    </a>
                @endcan

                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Nombre</th>
                            <th class="p-3">Latitud</th>
                            <th class="p-3">Longitud</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ciudades as $ciudad)
                            <tr class="border-b">
                                <td class="p-3">{{ $ciudad->nombre }}</td>
                                <td class="p-3">{{ $ciudad->latitud }}</td>
                                <td class="p-3">{{ $ciudad->longitud }}</td>
                                <td class="p-3">
                                    <a class="text-blue-600"
                                       href="{{ route('ciudades.show', $ciudad) }}">
                                        Ver
                                    </a>

                                    @can('administrar')
                                        <a class="text-indigo-600 ml-3"
                                           href="{{ route('ciudades.edit', $ciudad) }}">
                                            Editar
                                        </a>

                                        <form class="inline ml-3"
                                              method="POST"
                                              action="{{ route('ciudades.destroy', $ciudad) }}"
                                              onsubmit="return confirm('¿Eliminar esta ciudad?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="text-red-600" type="submit">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-3">
                                    No hay ciudades registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>