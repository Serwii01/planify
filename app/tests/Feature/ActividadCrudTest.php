<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Ciudad;
use App\Models\Rol;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActividadCrudTest extends TestCase
{
    use RefreshDatabase;

    private function usuarioConRol(string $nombre): Usuario
    {
        $rol = Rol::firstOrCreate(['nombre' => $nombre]);

        return Usuario::factory()->create(['rol_id' => $rol->id]);
    }

    private function datos(array $cambios = []): array
    {
        $tipo = TipoActividad::firstOrCreate(['nombre' => 'Senderismo']);

        return array_merge([
            'titulo' => 'Ruta por la sierra',
            'descripcion' => 'Actividad de prueba',
            'fecha_hora_inicio' => now()->addWeek()->format('Y-m-d H:i'),
            'ubicacion' => 'Sevilla',
            'latitud' => 37.3891,
            'longitud' => -5.9845,
            'aforo' => 10,
            'tipo_actividad_id' => $tipo->id,
        ], $cambios);
    }

    private function actividadDe(Usuario $creador): Actividad
    {
        return Actividad::create($this->datos(['creado_por_id' => $creador->id]));
    }

    public function test_usuario_crea_actividad_y_queda_como_creador(): void
    {
        $usuario = $this->usuarioConRol('usuario');

        $this->actingAs($usuario)
            ->post('/actividades', $this->datos())
            ->assertRedirect('/actividades');

        $this->assertDatabaseHas('actividades', [
            'titulo' => 'Ruta por la sierra',
            'creado_por_id' => $usuario->id,
        ]);
    }

    public function test_datos_no_validos_no_se_guardan(): void
    {
        $usuario = $this->usuarioConRol('usuario');

        $this->actingAs($usuario)
            ->post('/actividades', $this->datos(['aforo' => 0, 'tipo_actividad_id' => 999]))
            ->assertSessionHasErrors(['aforo', 'tipo_actividad_id']);

        $this->assertDatabaseCount('actividades', 0);
    }

    public function test_el_creador_puede_editar_su_actividad(): void
    {
        $creador = $this->usuarioConRol('usuario');
        $actividad = $this->actividadDe($creador);

        $this->actingAs($creador)
            ->put("/actividades/{$actividad->id}", $this->datos(['titulo' => 'Ruta corta']))
            ->assertRedirect("/actividades/{$actividad->id}");

        $this->assertSame('Ruta corta', $actividad->fresh()->titulo);
    }

    public function test_otro_usuario_no_puede_editar_la_actividad(): void
    {
        $actividad = $this->actividadDe($this->usuarioConRol('usuario'));
        $otro = $this->usuarioConRol('usuario');

        $this->actingAs($otro)
            ->put("/actividades/{$actividad->id}", $this->datos(['titulo' => 'Ruta corta']))
            ->assertForbidden();

        $this->assertSame('Ruta por la sierra', $actividad->fresh()->titulo);
    }

    public function test_otro_usuario_no_puede_borrar_la_actividad(): void
    {
        $actividad = $this->actividadDe($this->usuarioConRol('usuario'));
        $otro = $this->usuarioConRol('usuario');

        $this->actingAs($otro)
            ->delete("/actividades/{$actividad->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('actividades', ['id' => $actividad->id]);
    }

    public function test_administrador_puede_borrar_cualquier_actividad(): void
    {
        $actividad = $this->actividadDe($this->usuarioConRol('usuario'));
        $admin = $this->usuarioConRol('administrador');

        $this->actingAs($admin)
            ->delete("/actividades/{$actividad->id}")
            ->assertRedirect('/actividades');

        $this->assertDatabaseMissing('actividades', ['id' => $actividad->id]);
    }

    public function test_no_se_elimina_ciudad_con_actividades(): void
    {
        $admin = $this->usuarioConRol('administrador');
        $ciudad = Ciudad::create([
            'nombre' => 'Sevilla',
            'latitud' => 37.38,
            'longitud' => -5.98,
        ]);
        Actividad::create($this->datos(['ciudad_id' => $ciudad->id]));

        $this->actingAs($admin)
            ->delete("/ciudades/{$ciudad->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('ciudades', ['id' => $ciudad->id]);
    }
}
