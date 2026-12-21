<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $actividad->titulo }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if(session('success'))
                    <p class="mb-4 text-green-600">{{ session('success') }}</p>
                @endif

                <p><strong>Tipo:</strong> {{ $actividad->tipoActividad->nombre }}</p>
                <p><strong>Descripción:</strong> {{ $actividad->descripcion }}</p>
                <p><strong>Fecha y hora:</strong> {{ $actividad->fecha_hora_inicio->format('d/m/Y H:i') }}</p>
                <p><strong>Ubicación:</strong> {{ $actividad->ubicacion }}</p>
                <p><strong>Ciudad:</strong> {{ $actividad->ciudad?->nombre ?? 'Sin ciudad' }}</p>
                <p><strong>Coordenadas:</strong> {{ $actividad->latitud }}, {{ $actividad->longitud }}</p>
                <p><strong>Aforo:</strong> {{ $actividad->aforo }}</p>
                <p><strong>Creada por:</strong> {{ $actividad->creadoPor?->name ?? 'Desconocido' }}</p>

                <div class="mt-4">
                    <a class="text-blue-600"
                       href="{{ route('actividades.index') }}">
                        Volver al listado
                    </a>

                    @can('update', $actividad)
                        <a class="text-indigo-600 ml-4"
                           href="{{ route('actividades.edit', $actividad) }}">
                            Editar
                        </a>
                    @endcan
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
