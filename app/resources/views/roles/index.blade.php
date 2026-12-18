<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Roles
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
                    <a href="{{ route('roles.create') }}"
                       class="inline-block bg-gray-800 text-white px-4 py-2 rounded mb-4">
                        Nuevo rol
                    </a>
                @endcan

                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">Nombre</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $rol)
                            <tr class="border-b">
                                <td class="p-3">{{ $rol->nombre }}</td>
                                <td class="p-3">
                                    <a class="text-blue-600"
                                       href="{{ route('roles.show', $rol) }}">
                                        Ver
                                    </a>

                                    @can('administrar')
                                        @if($rol->nombre !== 'administrador')
                                            <a class="text-indigo-600 ml-3"
                                               href="{{ route('roles.edit', $rol) }}">
                                                Editar
                                            </a>

                                            <form class="inline ml-3"
                                                  method="POST"
                                                  action="{{ route('roles.destroy', $rol) }}"
                                                  onsubmit="return confirm('¿Eliminar este rol?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="text-red-600" type="submit">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @else
                                            <span class="ml-3 text-gray-500">
                                                Rol protegido
                                            </span>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="p-3">
                                    No hay roles registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>