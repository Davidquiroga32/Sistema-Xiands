<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RespaldoTest extends TestCase
{
    private $disco;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-29 02:00:00');
        $raiz = Storage::fake('b2')->path('');
        config(['filesystems.disks.b2' => ['driver' => 'local', 'root' => $raiz]]);
        $this->disco = Storage::disk('b2');
    }

    private function simularMysqldump(string $contenido, int $salida = 0): void
    {
        Process::fake(function ($proceso) use ($contenido, $salida) {
            foreach ($proceso->command as $arg) {
                if (str_starts_with($arg, '--result-file=')) {
                    file_put_contents(substr($arg, 14), $contenido);
                }
            }

            return Process::result(exitCode: $salida);
        });
    }

    public function test_guarda_la_copia_y_borra_solo_las_de_mas_de_30_dias(): void
    {
        $sql = "CREATE TABLE personas;\n-- Dump completed on 2026-12-29\n";
        $this->simularMysqldump($sql);
        $this->disco->put('respaldos/xiands-2026-11-28.sql.gz', 'vieja');
        $this->disco->put('respaldos/xiands-2026-11-29.sql.gz', 'en el límite');
        $this->disco->put('comprobantes/2020-01-01.jpg', 'foto');

        $this->artisan('respaldo:base-datos')->assertSuccessful();

        $this->assertSame($sql, gzdecode($this->disco->get('respaldos/xiands-2026-12-29.sql.gz')));
        $this->disco->assertMissing('respaldos/xiands-2026-11-28.sql.gz');
        $this->disco->assertExists(['respaldos/xiands-2026-11-29.sql.gz', 'comprobantes/2020-01-01.jpg']);
    }

    public function test_no_repite_la_copia_del_dia(): void
    {
        $this->simularMysqldump('-- Dump completed');
        $this->disco->put('respaldos/xiands-2026-12-29.sql.gz', 'ya hecha');

        $this->artisan('respaldo:base-datos')->assertSuccessful();

        Process::assertNothingRan();
    }

    public function test_si_falla_o_queda_incompleta_no_sube_ni_borra_nada(): void
    {
        $this->disco->put('respaldos/xiands-2026-11-01.sql.gz', 'vieja');

        foreach ([['a medias', 0], ['-- Dump completed', 2]] as [$contenido, $salida]) {
            $this->simularMysqldump($contenido, $salida);
            $this->artisan('respaldo:base-datos')->assertFailed();
        }

        $this->assertSame(['respaldos/xiands-2026-11-01.sql.gz'], $this->disco->allFiles());
    }
}
