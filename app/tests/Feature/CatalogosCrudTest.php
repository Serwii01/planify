<?php

namespace Tests\Feature;

use App\Models\Ciudad;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogosCrudTest extends TestCase
{
    use RefreshDatabase;

    private function administrador(): Usuario
    {
        $rol = Rol::create(['nombre' => 'administrador']);

        return Usuario::factory()->create([
            'rol_id' => $rol->id,
        ]);
    }

    public function test_invitado_no_puede_acceder_a_catalogos(): void
    {
        $this->get('/ciudades')
            ->assertRedirect(route('login'));

        $this->get('/roles')
            ->assertRedirect(route('login'));
    }

    public function test_usuario_normal_puede_consultar_catalogos(): void
    {
        $rol = Rol::create(['nombre' => 'usuario']);

        $usuario = Usuario::factory()->create([
            'rol_id' => $rol->id,
        ]);

        $ciudad = Ciudad::create([
            'nombre' => 'Sevilla',
            'latitud' => 37.38,
            'longitud' => -5.98,
        ]);

        $this->actingAs($usuario);

        $this->get('/ciudades')->assertOk();
        $this->get('/ciudades/'.$ciudad->id)->assertOk();

        $this->get('/roles')->assertOk();
        $this->get('/roles/'.$rol->id)->assertOk();
    }

    public function test_usuario_normal_no_puede_administrar(): void
    {
        $rol = Rol::create(['nombre' => 'usuario']);

        $usuario = Usuario::factory()->create([
            'rol_id' => $rol->id,
        ]);

        $ciudad = Ciudad::create([
            'nombre' => 'Sevilla',
            'latitud' => 37.38,
            'longitud' => -5.98,
        ]);

        $this->actingAs($usuario);

        $this->get('/ciudades/create')->assertForbidden();
        $this->post('/ciudades')->assertForbidden();
        $this->get('/ciudades/'.$ciudad->id.'/edit')->assertForbidden();
        $this->put('/ciudades/'.$ciudad->id)->assertForbidden();
        $this->delete('/ciudades/'.$ciudad->id)->assertForbidden();

        $this->get('/roles/create')->assertForbidden();
        $this->post('/roles')->assertForbidden();
        $this->get('/roles/'.$rol->id.'/edit')->assertForbidden();
        $this->put('/roles/'.$rol->id)->assertForbidden();
        $this->delete('/roles/'.$rol->id)->assertForbidden();
    }

    public function test_administrador_puede_gestionar_ciudades(): void
    {
        $this->actingAs($this->administrador());

        $this->get('/ciudades/create')->assertOk();

        $this->post('/ciudades', [
            'nombre' => 'Cádiz',
            'latitud' => 36.52,
            'longitud' => -6.28,
        ])->assertRedirect(route('ciudades.index'));

        $ciudad = Ciudad::where('nombre', 'Cádiz')->firstOrFail();

        $this->get('/ciudades/'.$ciudad->id.'/edit')
            ->assertOk();

        $this->put('/ciudades/'.$ciudad->id, [
            'nombre' => 'Granada',
            'latitud' => 37.17,
            'longitud' => -3.60,
        ])->assertRedirect(route('ciudades.index'));

        $this->assertDatabaseHas('ciudades', [
            'id' => $ciudad->id,
            'nombre' => 'Granada',
        ]);

        $this->delete('/ciudades/'.$ciudad->id)
            ->assertRedirect(route('ciudades.index'));

        $this->assertDatabaseMissing('ciudades', [
            'id' => $ciudad->id,
        ]);
    }

    public function test_ciudad_valida_coordenadas(): void
    {
        $this->actingAs($this->administrador());

        $this->post('/ciudades', [
            'nombre' => 'Ciudad incorrecta',
            'latitud' => 100,
            'longitud' => 200,
        ])->assertSessionHasErrors([
            'latitud',
            'longitud',
        ]);

        $this->assertDatabaseMissing('ciudades', [
            'nombre' => 'Ciudad incorrecta',
        ]);
    }

    public function test_no_se_elimina_ciudad_con_usuarios(): void
    {
        $this->actingAs($this->administrador());

        $ciudad = Ciudad::create([
            'nombre' => 'Sevilla',
            'latitud' => 37.38,
            'longitud' => -5.98,
        ]);

        Usuario::factory()->create([
            'ciudad_id' => $ciudad->id,
        ]);

        $this->delete('/ciudades/'.$ciudad->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('ciudades', [
            'id' => $ciudad->id,
        ]);
    }

    public function test_administrador_puede_gestionar_roles(): void
    {
        $this->actingAs($this->administrador());

        $this->get('/roles/create')->assertOk();

        $this->post('/roles', [
            'nombre' => 'moderador',
        ])->assertRedirect(route('roles.index'));

        $rol = Rol::where('nombre', 'moderador')->firstOrFail();

        $this->get('/roles/'.$rol->id.'/edit')
            ->assertOk();

        $this->put('/roles/'.$rol->id, [
            'nombre' => 'colaborador',
        ])->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', [
            'id' => $rol->id,
            'nombre' => 'colaborador',
        ]);

        $this->delete('/roles/'.$rol->id)
            ->assertRedirect(route('roles.index'));

        $this->assertDatabaseMissing('roles', [
            'id' => $rol->id,
        ]);
    }

    public function test_rol_administrador_esta_protegido(): void
    {
        $administrador = $this->administrador();

        $this->actingAs($administrador);

        $rol = $administrador->rol;

        $this->put('/roles/'.$rol->id, [
            'nombre' => 'otro',
        ])->assertSessionHas('error');

        $this->delete('/roles/'.$rol->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', [
            'id' => $rol->id,
            'nombre' => 'administrador',
        ]);
    }

    public function test_no_se_elimina_rol_con_usuarios(): void
    {
        $this->actingAs($this->administrador());

        $rol = Rol::create(['nombre' => 'usuario']);

        Usuario::factory()->create([
            'rol_id' => $rol->id,
        ]);

        $this->delete('/roles/'.$rol->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', [
            'id' => $rol->id,
        ]);
    }
}