<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Rol;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TipoActividadCrudTest extends TestCase
{
    use RefreshDatabase;

    private function usuarioConRol(string $nombre): Usuario
    {
        $rol = Rol::create(['nombre' => $nombre]);

        return Usuario::factory()->create(['rol_id' => $rol->id]);
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/tipos-actividad')->assertRedirect(route('login'));
    }

    public function test_usuario_normal_no_puede_crear_tipos(): void
    {
        $usuario = $this->usuarioConRol('usuario');

        $this->actingAs($usuario)
            ->post('/tipos-actividad', ['nombre' => 'Senderismo'])
            ->assertForbidden();

        $this->assertDatabaseCount('tipos_actividad', 0);
    }

    public function test_administrador_puede_crear_tipos(): void
    {
        $admin = $this->usuarioConRol('administrador');

        $this->actingAs($admin)
            ->post('/tipos-actividad', ['nombre' => 'Senderismo'])
            ->assertRedirect('/tipos-actividad');

        $this->assertDatabaseHas('tipos_actividad', ['nombre' => 'Senderismo']);
    }

    public function test_no_se_puede_repetir_el_nombre(): void
    {
        $admin = $this->usuarioConRol('administrador');
        TipoActividad::create(['nombre' => 'Senderismo']);

        $this->actingAs($admin)
            ->post('/tipos-actividad', ['nombre' => 'Senderismo'])
            ->assertSessionHasErrors('nombre');
    }

    public function test_administrador_puede_editar_tipos(): void
    {
        $admin = $this->usuarioConRol('administrador');
        $tipo = TipoActividad::create(['nombre' => 'Senderismo']);

        $this->actingAs($admin)
            ->put("/tipos-actividad/{$tipo->id}", ['nombre' => 'Rutas a pie'])
            ->assertRedirect('/tipos-actividad');

        $this->assertSame('Rutas a pie', $tipo->fresh()->nombre);
    }

    public function test_administrador_puede_borrar_un_tipo_sin_actividades(): void
    {
        $admin = $this->usuarioConRol('administrador');
        $tipo = TipoActividad::create(['nombre' => 'Senderismo']);

        $this->actingAs($admin)->delete("/tipos-actividad/{$tipo->id}");

        $this->assertDatabaseMissing('tipos_actividad', ['id' => $tipo->id]);
    }

    public function test_no_se_puede_borrar_un_tipo_con_actividades(): void
    {
        $admin = $this->usuarioConRol('administrador');
        $tipo = TipoActividad::create(['nombre' => 'Senderismo']);
        Actividad::create([
            'titulo' => 'Ruta por la sierra',
            'descripcion' => 'Actividad de prueba',
            'fecha_hora_inicio' => now()->addWeek(),
            'ubicacion' => 'Sevilla',
            'latitud' => 37.3891,
            'longitud' => -5.9845,
            'aforo' => 10,
            'tipo_actividad_id' => $tipo->id,
        ]);

        $this->actingAs($admin)
            ->delete("/tipos-actividad/{$tipo->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tipos_actividad', ['id' => $tipo->id]);
    }
}
