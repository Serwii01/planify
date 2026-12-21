<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Ciudad;
use App\Models\TipoActividad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ActividadController extends Controller
{
    public function index()
    {
        $actividades = Actividad::with(['tipoActividad', 'ciudad'])
            ->orderBy('fecha_hora_inicio')
            ->get();

        return view('actividades.index', compact('actividades'));
    }

    public function create()
    {
        return view('actividades.create', $this->opciones());
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);
        $datos['creado_por_id'] = $request->user()->id;

        Actividad::create($datos);

        return redirect()->route('actividades.index')
            ->with('success', 'Actividad creada correctamente.');
    }

    public function show(Actividad $actividad)
    {
        $actividad->load(['tipoActividad', 'ciudad', 'creadoPor']);

        return view('actividades.show', compact('actividad'));
    }

    public function edit(Actividad $actividad)
    {
        Gate::authorize('update', $actividad);

        return view('actividades.edit', ['actividad' => $actividad] + $this->opciones());
    }

    public function update(Request $request, Actividad $actividad)
    {
        Gate::authorize('update', $actividad);

        $actividad->update($this->validar($request));

        return redirect()->route('actividades.show', $actividad)
            ->with('success', 'Actividad actualizada correctamente.');
    }

    public function destroy(Actividad $actividad)
    {
        Gate::authorize('delete', $actividad);

        $actividad->delete();

        return redirect()->route('actividades.index')
            ->with('success', 'Actividad eliminada correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'fecha_hora_inicio' => ['required', 'date', 'after:now'],
            'ubicacion' => ['required', 'string', 'max:255'],
            'latitud' => ['required', 'numeric', 'between:-90,90'],
            'longitud' => ['required', 'numeric', 'between:-180,180'],
            'aforo' => ['required', 'integer', 'min:1'],
            'tipo_actividad_id' => ['required', 'exists:tipos_actividad,id'],
            'ciudad_id' => ['nullable', 'exists:ciudades,id'],
        ]);
    }

    private function opciones(): array
    {
        return [
            'tipos' => TipoActividad::orderBy('nombre')->get(),
            'ciudades' => Ciudad::orderBy('nombre')->get(),
        ];
    }
}
