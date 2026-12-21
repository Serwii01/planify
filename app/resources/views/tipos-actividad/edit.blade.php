<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Editar tipo de actividad: {{ $tipoActividad->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if($errors->any())
                    <ul class="mb-4 text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST"
                      action="{{ route('tipos-actividad.update', $tipoActividad) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="nombre" value="Nombre" />
                        <x-text-input id="nombre" name="nombre"
                            class="w-full mt-1"
                            :value="old('nombre', $tipoActividad->nombre)" required />
                    </div>

                    <x-primary-button>
                        Actualizar
                    </x-primary-button>

                    <a href="{{ route('tipos-actividad.index') }}"
                       class="ml-4 text-gray-600">
                        Cancelar
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
