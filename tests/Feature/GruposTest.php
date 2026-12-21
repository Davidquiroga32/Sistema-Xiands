<?php

namespace Tests\Feature;

use App\Models\Consignacion;
use App\Models\Grupo;
use App\Models\Persona;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TestDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GruposTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $secretaria;

    protected function setUp(): void
    {
        parent::setUp();

        app()->setLocale('es');
        $this->seed([RoleSeeder::class, AdminSeeder::class, TestDataSeeder::class]);
        $this->admin = User::role('administradora')->first();
        $this->secretaria = User::role('secretaria')->first();
    }

    private function grupo(string $nombre = 'Villavicencio'): Grupo
    {
        return Grupo::create(['nombre' => $nombre, 'color' => 'verde', 'created_by' => $this->admin->id]);
    }

    public function test_crear_y_editar_un_grupo(): void
    {
        $this->actingAs($this->secretaria)
            ->post(route('grupos.store'), ['nombre' => 'Bogotá', 'color' => 'vino'])
            ->assertRedirect(route('grupos.show', Grupo::first()));

        $grupo = Grupo::first();
        $this->put(route('grupos.update', $grupo), ['nombre' => 'Bogotá', 'color' => 'morado'])->assertSessionHasNoErrors();
        $this->assertSame('morado', $grupo->refresh()->color);

        $this->post(route('grupos.store'), ['nombre' => 'Bogotá', 'color' => 'verde'])
            ->assertSessionHasErrors(['nombre' => 'Ya hay un grupo con ese nombre.']);
        $this->post(route('grupos.store'), ['nombre' => 'Otro', 'color' => 'inventado'])->assertSessionHasErrors('color');
    }

    public function test_agregar_personas_y_totales_del_grupo(): void
    {
        $grupo = $this->grupo();
        $personas = Persona::take(2)->get();

        $this->actingAs($this->secretaria)
            ->post(route('grupos.personas', $grupo), ['personas' => $personas->pluck('id')->all()])
            ->assertRedirect(route('grupos.show', $grupo));

        $this->assertSame(2, $grupo->personas()->count());

        // Las finalizadas no cuentan en el total de la carpeta
        Consignacion::where('persona_id', $personas[0]->id)->first()->update(['estado' => 'finalizada']);
        $esperado = Consignacion::vigente()->whereIn('persona_id', $personas->pluck('id'))->sum('valor_consignado');

        $this->get(route('grupos.show', $grupo))->assertOk()
            ->assertViewHas('totalPersonas', 2)
            ->assertViewHas('totalConsignado', $esperado);

        $carpeta = Livewire::test('buscar-persona')->viewData('carpetas')->first();
        $this->assertEquals($esperado, $carpeta->total_vigente);
        $this->assertSame(2, $carpeta->personas_count);

        $this->post(route('grupos.personas', $grupo), [])->assertSessionHasErrors(['personas' => 'Elige al menos una persona.']);
    }

    public function test_mover_personas_entre_grupos(): void
    {
        [$origen, $destino] = [$this->grupo(), $this->grupo('Ruta norte')];
        $persona = Persona::first();
        $persona->update(['grupo_id' => $origen->id]);
        $this->actingAs($this->secretaria);

        $lista = Livewire::test('buscar-persona', ['grupo' => $origen->id])->call('elegir');
        $lista->call('mover')->assertHasErrors(['elegidas', 'destino']);
        $lista->set('elegidas', [$persona->id])->set('destino', $destino->id)->call('mover')
            ->assertHasNoErrors()->assertRedirect(route('grupos.show', $origen));
        $this->assertSame($destino->id, $persona->refresh()->grupo_id);

        Livewire::test('buscar-persona', ['grupo' => $destino->id])->call('elegir')
            ->set('elegidas', [$persona->id])->set('destino', 'sin')->call('mover')->assertHasNoErrors();
        $this->assertNull($persona->refresh()->grupo_id);
    }

    public function test_eliminar_un_grupo_conserva_a_las_personas(): void
    {
        $grupo = $this->grupo();
        $persona = Persona::first();
        $persona->update(['grupo_id' => $grupo->id]);

        $this->actingAs($this->secretaria)->delete(route('grupos.destroy', $grupo))->assertForbidden();
        $this->actingAs($this->admin)->delete(route('grupos.destroy', $grupo))->assertRedirect(route('personas.index'));

        $this->assertDatabaseMissing('grupos', ['id' => $grupo->id]);
        $this->assertNull($persona->refresh()->grupo_id);
        $this->assertNull($persona->deleted_at);
        $this->get(route('reportes.index'))->assertOk();
    }

    public function test_buscar_y_abrir_carpetas(): void
    {
        $grupo = $this->grupo();
        $persona = Persona::first();
        $persona->update(['grupo_id' => $grupo->id]);
        $this->actingAs($this->secretaria);

        $this->get(route('personas.index'))->assertOk()->assertSee('Villavicencio')->assertSee('Sin grupo');
        $this->get(route('grupos.sin-grupo'))->assertOk()->assertDontSee($persona->cedula);
        $this->get(route('personas.create', ['grupo' => $grupo->id]))->assertOk()->assertSee('value="'.$grupo->id.'" selected', false);

        // En el catálogo se busca en todas las personas, sin importar su carpeta
        Livewire::test('buscar-persona')->set('search', $persona->cedula)->assertSee($persona->nombre_completo);
        Livewire::test('buscar-persona', ['grupo' => 'sin'])->set('search', $persona->cedula)->assertSee('Nadie coincide');
    }

    public function test_reportes_incluyen_el_grupo(): void
    {
        Persona::first()->update(['grupo_id' => $this->grupo()->id]);
        $this->actingAs($this->admin);

        $this->get(route('reportes.pdf', ['tipo' => 'personas']))->assertOk();
        $this->get(route('reportes.excel', ['tipo' => 'personas']))->assertOk();
    }
}
