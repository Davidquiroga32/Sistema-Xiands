<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class RespaldarBaseDatos extends Command
{
    private const CARPETA = 'respaldos';

    private const DIAS = 30;

    protected $signature = 'respaldo:base-datos {--forzar : Hace la copia aunque ya exista la de hoy}';

    protected $description = 'Guarda en Backblaze la copia diaria de la base de datos y conserva los últimos 30 días';

    public function handle(): int
    {
        $sql = tempnam(sys_get_temp_dir(), 'respaldo');
        $gz = $sql.'.gz';

        try {
            $destino = self::CARPETA.'/xiands-'.now()->format('Y-m-d').'.sql.gz';
            // Sin "throw" un fallo de Backblaze pasaría inadvertido.
            $disco = Storage::build([...config('filesystems.disks.b2'), 'throw' => true]);

            if (! $this->option('forzar') && $disco->exists($destino)) {
                $this->info('La copia de hoy ya existe.');

                return self::SUCCESS;
            }

            $this->exportar($sql);
            $this->comprimir($sql, $gz);

            $archivo = fopen($gz, 'rb');
            $disco->writeStream($destino, $archivo);
            is_resource($archivo) && fclose($archivo);

            if ($disco->size($destino) !== filesize($gz)) {
                throw new RuntimeException('La copia subida no tiene el tamaño esperado.');
            }

            // Solo se borra lo viejo cuando la copia nueva ya está a salvo.
            $borradas = $this->borrarAntiguas($disco);

            $this->info("Copia guardada: {$destino} (".filesize($gz)." bytes). Antiguas borradas: {$borradas}.");

            return self::SUCCESS;
        } catch (Throwable $e) {
            Log::error('Falló la copia de la base de datos: '.$e->getMessage());
            $this->error('Falló la copia: '.$e->getMessage());

            return self::FAILURE;
        } finally {
            @unlink($sql);
            @unlink($gz);
        }
    }

    private function exportar(string $sql): void
    {
        $db = config('database.connections.mysql');

        $resultado = Process::timeout(600)
            ->env(['MYSQL_PWD' => $db['password']])
            ->run([
                'mysqldump',
                '--host='.$db['host'],
                '--port='.$db['port'],
                '--user='.$db['username'],
                '--single-transaction',
                '--no-tablespaces',
                '--set-gtid-purged=OFF',
                '--result-file='.$sql,
                $db['database'],
            ]);

        if ($resultado->failed()) {
            throw new RuntimeException('mysqldump: '.trim($resultado->errorOutput()));
        }

        // mysqldump escribe esta línea solo si terminó completo.
        $final = file_get_contents($sql, offset: max(0, filesize($sql) - 200));
        if (! str_contains($final, '-- Dump completed')) {
            throw new RuntimeException('La copia quedó incompleta.');
        }
    }

    private function comprimir(string $sql, string $gz): void
    {
        $entrada = fopen($sql, 'rb');
        $salida = gzopen($gz, 'wb9');
        while (! feof($entrada)) {
            gzwrite($salida, fread($entrada, 1024 * 1024));
        }
        fclose($entrada);
        gzclose($salida);
    }

    private function borrarAntiguas($disco): int
    {
        $limite = now()->startOfDay()->subDays(self::DIAS);
        $borradas = 0;

        foreach ($disco->files(self::CARPETA) as $ruta) {
            if (preg_match('/xiands-(\d{4}-\d{2}-\d{2})\.sql\.gz$/', $ruta, $m)
                && Carbon::parse($m[1])->lt($limite)) {
                $disco->delete($ruta);
                $borradas++;
            }
        }

        return $borradas;
    }
}
