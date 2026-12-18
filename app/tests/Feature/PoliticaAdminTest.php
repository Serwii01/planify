<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PoliticaAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrador_puede_administrar(): void
    {
        $rol = Rol::create(['nombre' => 'administrador']);
        $usuario = Usuario::factory()->create(['rol_id' => $rol->id]);

        $this->assertTrue(Gate::forUser($usuario)->allows('administrar'));
    }

    public function test_usuario_normal_no_puede_administrar(): void
    {
        $rol = Rol::create(['nombre' => 'usuario']);
        $usuario = Usuario::factory()->create(['rol_id' => $rol->id]);

        $this->assertFalse(Gate::forUser($usuario)->allows('administrar'));
    }

    public function test_usuario_sin_rol_no_puede_administrar(): void
    {
        $usuario = Usuario::factory()->create();

        $this->assertFalse(Gate::forUser($usuario)->allows('administrar'));
    }

    public function test_el_registro_no_permite_asignarse_un_rol(): void
    {
        $rol = Rol::create(['nombre' => 'administrador']);

        $this->post('/unirse', [
            'name' => 'Prueba',
            'email' => 'prueba@planify.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'rol_id' => $rol->id,
        ]);

        $this->assertNull(Usuario::where('email', 'prueba@planify.test')->first()->rol_id);
    }

    public function test_el_perfil_no_permite_asignarse_un_rol(): void
    {
        $rol = Rol::create(['nombre' => 'administrador']);
        $usuario = Usuario::factory()->create();

        $this->actingAs($usuario)->patch('/profile', [
            'name' => 'Nuevo nombre',
            'email' => $usuario->email,
            'rol_id' => $rol->id,
        ]);

        $this->assertNull($usuario->fresh()->rol_id);
    }
}
