<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TipoActividadVistasTest extends TestCase
{
    use RefreshDatabase;

    private function usuarioConRol(string $nombre): Usuario
    {
        $rol = Rol::firstOrCreate(['nombre' => $nombre]);

        return Usuario::factory()->create(['rol_id' => $rol->id]);
    }

    public function test_usuario_ve_listado_y_detalle_sin_botones_de_administrar(): void
    {
        $usuario = $this->usuarioConRol('usuario');
        $tipo = TipoActividad::create(['nombre' => 'Senderismo']);

        $this->actingAs($usuario)
            ->get('/tipos-actividad')
            ->assertOk()
            ->assertSee('Senderismo')
            ->assertDontSee(route('tipos-actividad.create'));

        $this->actingAs($usuario)
            ->get("/tipos-actividad/{$tipo->id}")
            ->assertOk()
            ->assertSee('Senderismo');
    }

    public function test_administrador_ve_los_formularios(): void
    {
        $admin = $this->usuarioConRol('administrador');
        $tipo = TipoActividad::create(['nombre' => 'Senderismo']);

        $this->actingAs($admin)
            ->get('/tipos-actividad')
            ->assertSee(route('tipos-actividad.create'));

        $this->actingAs($admin)->get('/tipos-actividad/create')->assertOk();

        $this->actingAs($admin)
            ->get("/tipos-actividad/{$tipo->id}/edit")
            ->assertOk()
            ->assertSee('Senderismo');
    }

    public function test_usuario_normal_no_ve_los_formularios(): void
    {
        $usuario = $this->usuarioConRol('usuario');

        $this->actingAs($usuario)->get('/tipos-actividad/create')->assertForbidden();
    }
}
