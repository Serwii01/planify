<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class RolController extends Controller
{
    public function index()
    {
        $roles = Rol::orderBy('nombre')->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:roles,nombre',
        ]);

        Rol::create($validated);

        return redirect()->route('roles.index')
            ->with('success', 'Rol creado correctamente.');
    }

    public function show(Rol $rol)
    {
        $rol->loadCount('usuarios');

        if (Gate::allows('administrar')) {
            $rol->load('usuarios');
        }

        return view('roles.show', compact('rol'));
    }

    public function edit(Rol $rol)
    {
        if ($rol->nombre === 'administrador') {
            return redirect()->route('roles.index')
                ->with('error', 'El rol administrador está protegido.');
        }

        return view('roles.edit', compact('rol'));
    }

    public function update(Request $request, Rol $rol)
    {
        if ($rol->nombre === 'administrador') {
            return redirect()->route('roles.index')
                ->with('error', 'No se puede modificar el rol administrador.');
        }

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'nombre')->ignore($rol->id),
            ],
        ]);

        $rol->update($validated);

        return redirect()->route('roles.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    public function destroy(Rol $rol)
    {
        return DB::transaction(function () use ($rol) {
            $rol = Rol::lockForUpdate()->findOrFail($rol->id);

            if ($rol->nombre === 'administrador') {
                return redirect()->route('roles.index')
                    ->with('error', 'No se puede eliminar el rol administrador.');
            }

            if ($rol->usuarios()->exists()) {
                return redirect()->route('roles.index')
                    ->with('error', 'No se puede eliminar un rol con usuarios asociados.');
            }

            $rol->delete();

            return redirect()->route('roles.index')
                ->with('success', 'Rol eliminado correctamente.');
        });
    }
}