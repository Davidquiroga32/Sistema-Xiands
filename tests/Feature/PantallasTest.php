<?php

namespace Tests\Feature;

use App\Models\Consignacion;
use App\Models\Persona;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TestDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class PantallasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('es');
        $this->seed([RoleSeeder::class, AdminSeeder::class, TestDataSeeder::class]);
    }

    public function test_todas_las_pantallas_cargan_para_cada_rol(): void
    {
        $persona = Persona::has('consignaciones')->first();
        $consignacion = Consignacion::first();

        $rutas = [
            route('dashboard'), route('personas.index'), route('personas.create'),
            route('personas.show', $persona), route('personas.edit', $persona),
            route('consignaciones.index'), route('consignaciones.create'),
            route('consignaciones.show', $consignacion), route('consignaciones.edit', $consignacion),
            route('reportes.index'), route('profile.edit'), route('password.confirm'),
        ];

        foreach (['administradora', 'secretaria'] as $rol) {
            foreach ($rutas as $ruta) {
                $this->actingAs(User::role($rol)->first())->get($ruta)->assertOk();
            }
        }

        $this->actingAs(User::role('administradora')->first())->get(route('users.index'))->assertOk();
    }

    public function test_pantallas_de_acceso_cargan_y_tienen_ojito(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Mostrar contraseña');
        $this->get(route('password.request'))->assertOk()->assertSee('Recuperar contraseña');
        $this->get(route('password.reset', 'token'))->assertOk()->assertSee('Mostrar contraseña');
    }

    public function test_persona_desactivada_se_puede_ver(): void
    {
        $persona = Persona::has('consignaciones')->first();
        $consignacion = $persona->consignaciones()->first();
        $persona->delete();

        $admin = User::role('administradora')->first();
        $this->actingAs($admin)->get(route('personas.show', $persona))->assertOk()->assertSee('Reactivar persona');
        $this->actingAs($admin)->get(route('consignaciones.show', $consignacion))->assertOk();
        $this->actingAs($admin)->get(route('consignaciones.index'))->assertOk();
    }

    public function test_solo_la_administradora_ve_eliminar_consignacion(): void
    {
        $url = route('consignaciones.show', Consignacion::first());

        $this->actingAs(User::role('administradora')->first())->get($url)->assertSee('Eliminar consignación');
        $this->actingAs(User::role('secretaria')->first())->get($url)->assertDontSee('Eliminar consignación');
    }

    public function test_editar_el_valor_recalcula_el_interes(): void
    {
        $consignacion = Consignacion::first();
        $consignacion->update(['tasa_aplicada' => 10, 'interes_aplicado' => 50000, 'total_con_interes' => 550000]);

        $this->actingAs(User::role('administradora')->first())->put(route('consignaciones.update', $consignacion), [
            'persona_id' => $consignacion->persona_id,
            'valor_consignado' => 200000,
            'fecha_consignacion' => '2026-06-18',
        ])->assertSessionHasNoErrors();

        $consignacion->refresh();
        $this->assertEquals(20000, $consignacion->interes_aplicado);
        $this->assertEquals(220000, $consignacion->total_con_interes);
    }

    public function test_paginas_de_error_en_espanol(): void
    {
        $this->get('/no-existe')->assertNotFound()->assertSee('No encontramos esta página');
        $this->actingAs(User::role('secretaria')->first())->get(route('users.index'))->assertForbidden()->assertSee('No tienes permiso');
    }

    public function test_no_faltan_mensajes_de_validacion_en_espanol(): void
    {
        $ingles = Arr::dot(Arr::except(require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php'), ['custom', 'attributes']));
        $espanol = Arr::dot(require lang_path('es/validation.php'));

        $this->assertSame([], array_keys(array_diff_key($ingles, $espanol)));
    }
}
