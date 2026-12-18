<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $ciudad->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <p><strong>Nombre:</strong> {{ $ciudad->nombre }}</p>
                <p><strong>Latitud:</strong> {{ $ciudad->latitud }}</p>
                <p><strong>Longitud:</strong> {{ $ciudad->longitud }}</p>

                <div class="mt-4">
                    <a class="text-blue-600"
                       href="{{ route('ciudades.index') }}">
                        Volver al listado
                    </a>

                    @can('administrar')
                        <a class="text-indigo-600 ml-4"
                           href="{{ route('ciudades.edit', $ciudad) }}">
                            Editar
                        </a>
                    @endcan
                </div>

                <hr class="my-6">

                <h3 class="font-bold text-lg mb-3">
                    Usuarios asociados ({{ $ciudad->usuarios_count }})
                </h3>

                @can('administrar')
                    <ul class="list-disc ml-5">
                        @forelse($ciudad->usuarios as $usuario)
                            <li>{{ $usuario->name }}</li>
                        @empty
                            <li>No hay usuarios asociados.</li>
                        @endforelse
                    </ul>
                @endcan

                <hr class="my-6">

                <h3 class="font-bold text-lg mb-3">
                    Actividades ({{ $ciudad->actividades->count() }})
                </h3>

                <ul class="list-disc ml-5">
                    @forelse($ciudad->actividades as $actividad)
                        <li>{{ $actividad->titulo }}</li>
                    @empty
                        <li>No hay actividades asociadas.</li>
                    @endforelse
                </ul>

            </div>
        </div>
    </div>
</x-app-layout>