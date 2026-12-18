<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CiudadController extends Controller
{
    public function index()
    {
        $ciudades = Ciudad::orderBy('nombre')->get();

        return view('ciudades.index', compact('ciudades'));
    }

    public function create()
    {
        return view('ciudades.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:ciudades,nombre',
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);

        Ciudad::create($validated);

        return redirect()->route('ciudades.index')
            ->with('success', 'Ciudad creada correctamente.');
    }

    public function show(Ciudad $ciudad)
    {
        $ciudad->load('actividades');
        $ciudad->loadCount('usuarios');

        if (Gate::allows('administrar')) {
            $ciudad->load('usuarios');
        }

        return view('ciudades.show', compact('ciudad'));
    }

    public function edit(Ciudad $ciudad)
    {
        return view('ciudades.edit', compact('ciudad'));
    }

    public function update(Request $request, Ciudad $ciudad)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ciudades', 'nombre')->ignore($ciudad->id),
            ],
            'latitud' => 'required|numeric|between:-90,90',
            'longitud' => 'required|numeric|between:-180,180',
        ]);

        $ciudad->update($validated);

        return redirect()->route('ciudades.index')
            ->with('success', 'Ciudad actualizada correctamente.');
    }

    public function destroy(Ciudad $ciudad)
    {
        return DB::transaction(function () use ($ciudad) {
            $ciudad = Ciudad::lockForUpdate()->findOrFail($ciudad->id);

            if ($ciudad->usuarios()->exists() ||
                $ciudad->actividades()->exists()) {

                return redirect()->route('ciudades.index')
                    ->with('error', 'No se puede eliminar una ciudad con usuarios o actividades asociados.');
            }

            $ciudad->delete();

            return redirect()->route('ciudades.index')
                ->with('success', 'Ciudad eliminada correctamente.');
        });
    }
}