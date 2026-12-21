<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, AdminSeeder::class]);
    }

    public function test_correo_con_mayusculas_se_guarda_en_minusculas_y_permite_ingresar(): void
    {
        $admin = User::first();

        $this->actingAs($admin)->patch(route('profile.update'), [
            'name' => 'Nombre Nuevo',
            'email' => 'NuevoAdmin@Example.com',
        ])->assertSessionHasNoErrors();

        $this->assertSame('nuevoadmin@example.com', $admin->fresh()->email);

        $admin->fresh()->forceFill(['password' => 'clave-de-prueba'])->save();
        auth()->logout();

        $this->post(route('login'), [
            'email' => 'NuevoAdmin@Example.com',
            'password' => 'clave-de-prueba',
        ]);
        $this->assertAuthenticated();
    }

    public function test_seeder_no_recrea_la_administradora_si_cambio_su_correo(): void
    {
        User::first()->update(['email' => 'otro@example.com']);

        $this->seed([RoleSeeder::class, AdminSeeder::class]);

        $this->assertSame(['otro@example.com'], User::pluck('email')->all());
    }

    public function test_errores_de_validacion_en_espanol(): void
    {
        app()->setLocale('es');

        $this->actingAs(User::first())->patch(route('profile.update'), [
            'name' => '',
            'email' => 'no-es-correo',
        ])->assertSessionHasErrors([
            'name' => 'El campo nombre es obligatorio.',
            'email' => 'El campo correo electrónico debe ser un correo válido.',
        ]);
    }
}
