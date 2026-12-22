<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $tipoActividad->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <p><strong>Nombre:</strong> {{ $tipoActividad->nombre }}</p>

                <div class="mt-4">
                    <a class="text-blue-600"
                       href="{{ route('tipos-actividad.index') }}">
                        Volver al listado
                    </a>

                    @can('administrar')
                        <a class="text-indigo-600 ml-4"
                           href="{{ route('tipos-actividad.edit', $tipoActividad) }}">
                            Editar
                        </a>
                    @endcan
                </div>

                <hr class="my-6">

                <h3 class="font-bold text-lg mb-3">
                    Actividades ({{ $tipoActividad->actividades->count() }})
                </h3>

                <ul class="list-disc ml-5">
                    @forelse($tipoActividad->actividades as $actividad)
                        <li>
                            <a class="text-blue-600"
                               href="{{ route('actividades.show', $actividad) }}">
                                {{ $actividad->titulo }}
                            </a>
                        </li>
                    @empty
                        <li>No hay actividades de este tipo.</li>
                    @endforelse
                </ul>

            </div>
        </div>
    </div>
</x-app-layout>
