<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Editar ciudad: {{ $ciudad->nombre }}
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
                      action="{{ route('ciudades.update', $ciudad) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="nombre" value="Nombre" />
                        <x-text-input id="nombre" name="nombre"
                            class="w-full mt-1"
                            :value="old('nombre', $ciudad->nombre)" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="latitud" value="Latitud" />
                        <x-text-input id="latitud" name="latitud"
                            type="number" step="0.0000001"
                            min="-90" max="90"
                            class="w-full mt-1"
                            :value="old('latitud', $ciudad->latitud)" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="longitud" value="Longitud" />
                        <x-text-input id="longitud" name="longitud"
                            type="number" step="0.0000001"
                            min="-180" max="180"
                            class="w-full mt-1"
                            :value="old('longitud', $ciudad->longitud)" required />
                    </div>

                    <x-primary-button>
                        Actualizar
                    </x-primary-button>

                    <a href="{{ route('ciudades.index') }}"
                       class="ml-4 text-gray-600">
                        Cancelar
                    </a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>