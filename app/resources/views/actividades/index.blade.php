<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Actividades
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if(session('success'))
                    <p class="mb-4 text-green-600">{{ session('success') }}</p>
                @endif

                <a href="{{ route('actividades.create') }}"
                   class="inline-block bg-gray-800 text-white px-4 py-2 rounded mb-4">
                    Nueva actividad
                </a>

                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Título</th>
                            <th class="p-3">Tipo</th>
                            <th class="p-3">Ciudad</th>
                            <th class="p-3">Fecha</th>
                            <th class="p-3">Aforo</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($actividades as $actividad)
                            <tr class="border-b">
                                <td class="p-3">{{ $actividad->titulo }}</td>
                                <td class="p-3">{{ $actividad->tipoActividad->nombre }}</td>
                                <td class="p-3">{{ $actividad->ciudad?->nombre ?? 'Sin ciudad' }}</td>
                                <td class="p-3">{{ $actividad->fecha_hora_inicio->format('d/m/Y H:i') }}</td>
                                <td class="p-3">{{ $actividad->aforo }}</td>
                                <td class="p-3">
                                    <a class="text-blue-600"
                                       href="{{ route('actividades.show', $actividad) }}">
                                        Ver
                                    </a>

                                    @can('update', $actividad)
                                        <a class="text-indigo-600 ml-3"
                                           href="{{ route('actividades.edit', $actividad) }}">
                                            Editar
                                        </a>
                                    @endcan

                                    @can('delete', $actividad)
                                        <form class="inline ml-3"
                                              method="POST"
                                              action="{{ route('actividades.destroy', $actividad) }}"
                                              onsubmit="return confirm('¿Eliminar esta actividad?')">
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
                                <td colspan="6" class="p-3">
                                    No hay actividades registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
