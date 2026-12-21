<div class="mb-4">
    <x-input-label for="titulo" value="Título" />
    <x-text-input id="titulo" name="titulo"
        class="w-full mt-1"
        :value="old('titulo', $actividad?->titulo)" required />
</div>

<div class="mb-4">
    <x-input-label for="descripcion" value="Descripción" />
    <textarea id="descripcion" name="descripcion" rows="4" required
        class="w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ old('descripcion', $actividad?->descripcion) }}</textarea>
</div>

<div class="mb-4">
    <x-input-label for="fecha_hora_inicio" value="Fecha y hora de inicio" />
    <x-text-input id="fecha_hora_inicio" name="fecha_hora_inicio"
        type="datetime-local"
        class="w-full mt-1"
        :value="old('fecha_hora_inicio', $actividad?->fecha_hora_inicio?->format('Y-m-d\TH:i'))" required />
</div>

<div class="mb-4">
    <x-input-label for="ubicacion" value="Ubicación" />
    <x-text-input id="ubicacion" name="ubicacion"
        class="w-full mt-1"
        :value="old('ubicacion', $actividad?->ubicacion)" required />
</div>

<div class="mb-4">
    <x-input-label for="latitud" value="Latitud" />
    <x-text-input id="latitud" name="latitud"
        type="number" step="0.0000001" min="-90" max="90"
        class="w-full mt-1"
        :value="old('latitud', $actividad?->latitud)" required />
</div>

<div class="mb-4">
    <x-input-label for="longitud" value="Longitud" />
    <x-text-input id="longitud" name="longitud"
        type="number" step="0.0000001" min="-180" max="180"
        class="w-full mt-1"
        :value="old('longitud', $actividad?->longitud)" required />
</div>

<div class="mb-4">
    <x-input-label for="aforo" value="Aforo" />
    <x-text-input id="aforo" name="aforo"
        type="number" min="1"
        class="w-full mt-1"
        :value="old('aforo', $actividad?->aforo)" required />
</div>

<div class="mb-4">
    <x-input-label for="tipo_actividad_id" value="Tipo de actividad" />
    <select id="tipo_actividad_id" name="tipo_actividad_id" required
        class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
        <option value="">Elige un tipo</option>
        @foreach($tipos as $tipo)
            <option value="{{ $tipo->id }}"
                @selected(old('tipo_actividad_id', $actividad?->tipo_actividad_id) == $tipo->id)>
                {{ $tipo->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <x-input-label for="ciudad_id" value="Ciudad" />
    <select id="ciudad_id" name="ciudad_id"
        class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
        <option value="">Sin ciudad</option>
        @foreach($ciudades as $ciudad)
            <option value="{{ $ciudad->id }}"
                @selected(old('ciudad_id', $actividad?->ciudad_id) == $ciudad->id)>
                {{ $ciudad->nombre }}
            </option>
        @endforeach
    </select>
</div>
