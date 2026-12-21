<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Ciudad;
use App\Models\Rol;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActividadVistasTest extends TestCase
{
    use RefreshDatabase;

    private function usuarioConRol(string $nombre): Usuario
    {
        $rol = Rol::firstOrCreate(['nombre' => $nombre]);

        return Usuario::factory()->create(['rol_id' => $rol->id]);
    }

    private function actividadDe(Usuario $creador): Actividad
    {
        $tipo = TipoActividad::firstOrCreate(['nombre' => 'Senderismo']);

        return Actividad::create([
            'titulo' => 'Ruta por la sierra',
            'descripcion' => 'Actividad de prueba',
            'fecha_hora_inicio' => now()->addWeek(),
            'ubicacion' => 'Sevilla',
            'latitud' => 37.3891,
            'longitud' => -5.9845,
            'aforo' => 10,
            'tipo_actividad_id' => $tipo->id,
            'creado_por_id' => $creador->id,
        ]);
    }

    public function test_listado_y_detalle_sin_editar_para_otro_usuario(): void
    {
        $actividad = $this->actividadDe($this->usuarioConRol('usuario'));
        $otro = $this->usuarioConRol('usuario');

        $this->actingAs($otro)
            ->get('/actividades')
            ->assertOk()
            ->assertSee('Ruta por la sierra')
            ->assertDontSee(route('actividades.edit', $actividad));

        $this->actingAs($otro)
            ->get("/actividades/{$actividad->id}")
            ->assertOk()
            ->assertSee('Actividad de prueba');
    }

    public function test_formulario_de_creacion_muestra_tipos_y_ciudades(): void
    {
        $usuario = $this->usuarioConRol('usuario');
        TipoActividad::create(['nombre' => 'Senderismo']);
        Ciudad::create(['nombre' => 'Sevilla', 'latitud' => 37.38, 'longitud' => -5.98]);

        $this->actingAs($usuario)
            ->get('/actividades/create')
            ->assertOk()
            ->assertSee('Senderismo')
            ->assertSee('Sevilla');
    }

    public function test_solo_el_creador_ve_el_formulario_de_edicion(): void
    {
        $creador = $this->usuarioConRol('usuario');
        $actividad = $this->actividadDe($creador);
        $otro = $this->usuarioConRol('usuario');

        $this->actingAs($creador)
            ->get("/actividades/{$actividad->id}/edit")
            ->assertOk()
            ->assertSee('Ruta por la sierra');

        $this->actingAs($otro)
            ->get("/actividades/{$actividad->id}/edit")
            ->assertForbidden();
    }
}
