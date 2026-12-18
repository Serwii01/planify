<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Rol: {{ $rol->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <p><strong>Nombre:</strong> {{ $rol->nombre }}</p>

                @if($rol->nombre === 'administrador')
                    <p class="mt-2 text-gray-500">
                        Este rol está protegido y no puede modificarse ni eliminarse.
                    </p>
                @endif

                <div class="mt-4">
                    <a class="text-blue-600"
                       href="{{ route('roles.index') }}">
                        Volver al listado
                    </a>

                    @can('administrar')
                        @if($rol->nombre !== 'administrador')
                            <a class="text-indigo-600 ml-4"
                               href="{{ route('roles.edit', $rol) }}">
                                Editar
                            </a>
                        @endif
                    @endcan
                </div>

                <hr class="my-6">

                <h3 class="font-bold text-lg mb-3">
                    Usuarios asociados ({{ $rol->usuarios_count }})
                </h3>

                @can('administrar')
                    <ul class="list-disc ml-5">
                        @forelse($rol->usuarios as $usuario)
                            <li>{{ $usuario->name }}</li>
                        @empty
                            <li>No hay usuarios asociados.</li>
                        @endforelse
                    </ul>
                @endcan

            </div>
        </div>
    </div>
</x-app-layout>