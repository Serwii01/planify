<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\CiudadController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\TipoActividadController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/principal', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('principal');

Route::middleware('auth')->group(function () {

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Operaciones exclusivas de administradores
    Route::middleware('can:administrar')->group(function () {
        Route::resource('ciudades', CiudadController::class)
            ->parameters(['ciudades' => 'ciudad'])
            ->except(['index', 'show']);

        Route::resource('roles', RolController::class)
            ->parameters(['roles' => 'rol'])
            ->except(['index', 'show']);

        Route::resource('tipos-actividad', TipoActividadController::class)
            ->parameters(['tipos-actividad' => 'tipoActividad'])
            ->except(['index', 'show']);
    });

    // Consultas disponibles para usuarios autenticados
    Route::resource('ciudades', CiudadController::class)
        ->parameters(['ciudades' => 'ciudad'])
        ->only(['index', 'show']);

    Route::resource('roles', RolController::class)
        ->parameters(['roles' => 'rol'])
        ->only(['index', 'show']);

    Route::resource('tipos-actividad', TipoActividadController::class)
        ->parameters(['tipos-actividad' => 'tipoActividad'])
        ->only(['index', 'show']);

    // Actividades: cualquier usuario identificado puede crearlas;
    // editar y borrar lo controla ActividadPolicy (creador o administrador)
    Route::resource('actividades', ActividadController::class)
        ->parameters(['actividades' => 'actividad']);
});

require __DIR__.'/auth.php';
