<?php

namespace App\Http\Controllers;

use App\Models\TipoActividad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoActividadController extends Controller
{
    public function index()
    {
        $tipos = TipoActividad::withCount('actividades')->orderBy('nombre')->get();

        return view('tipos-actividad.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos-actividad.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:tipos_actividad,nombre'],
        ]);

        TipoActividad::create($datos);

        return redirect()->route('tipos-actividad.index')
            ->with('success', 'Tipo de actividad creado correctamente.');
    }

    public function show(TipoActividad $tipoActividad)
    {
        $tipoActividad->load('actividades');

        return view('tipos-actividad.show', compact('tipoActividad'));
    }

    public function edit(TipoActividad $tipoActividad)
    {
        return view('tipos-actividad.edit', compact('tipoActividad'));
    }

    public function update(Request $request, TipoActividad $tipoActividad)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255',
                Rule::unique('tipos_actividad', 'nombre')->ignore($tipoActividad)],
        ]);

        $tipoActividad->update($datos);

        return redirect()->route('tipos-actividad.index')
            ->with('success', 'Tipo de actividad actualizado correctamente.');
    }

    public function destroy(TipoActividad $tipoActividad)
    {
        if ($tipoActividad->actividades()->exists()) {
            return redirect()->route('tipos-actividad.index')
                ->with('error', 'No se puede eliminar un tipo con actividades asociadas.');
        }

        $tipoActividad->delete();

        return redirect()->route('tipos-actividad.index')
            ->with('success', 'Tipo de actividad eliminado correctamente.');
    }
}
