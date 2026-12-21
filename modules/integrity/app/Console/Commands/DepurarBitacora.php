<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class DepurarBitacora extends Command
{
    protected $signature = 'bitacora:depurar {--meses=12 : Meses de bitácora que se conservan en la base de datos} {--dry-run : Solo muestra cuántos registros se archivarían}';
    protected $description = 'Archiva en CSV comprimido (storage/app/bitacora-archivo) y elimina de la base de datos los registros de bitácora más antiguos que el plazo de conservación';

    public function handle(): int
    {
        $meses = max(1, (int) $this->option('meses'));
        $corte = now()->subMonths($meses);

        $dir = storage_path('app/bitacora-archivo');
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            $this->error("No se pudo crear {$dir}; no se borró nada.");
            return Command::FAILURE;
        }

        $pendientes = ActivityLog::where('created_at', '<', $corte)->count();
        $this->info("Registros anteriores a {$corte->toDateString()}: {$pendientes}");

        if ($pendientes === 0 || $this->option('dry-run')) {
            return Command::SUCCESS;
        }

        $columnas = array_values(array_diff(Schema::getColumnListing('activity_logs'), ['updated_at']));
        $archivos = [];
        $total = 0;

        // Cada bloque se escribe al archivo de su mes y solo después se elimina de la base.
        $ok = ActivityLog::where('created_at', '<', $corte)->chunkById(500, function ($bloque) use ($dir, $columnas, &$archivos, &$total) {
            $porMes = $bloque->groupBy(fn ($r) => $r->created_at->format('Y-m'));

            foreach ($porMes as $mes => $filas) {
                $ruta = "{$dir}/bitacora_{$mes}.csv.gz";
                $nuevo = !file_exists($ruta);
                $gz = gzopen($ruta, 'ab9');
                if (!$gz) {
                    $this->error("No se pudo escribir {$ruta}; se detiene sin borrar este bloque.");
                    return false;
                }

                $buffer = fopen('php://temp', 'r+');
                if ($nuevo) {
                    fputcsv($buffer, $columnas);
                }
                foreach ($filas as $fila) {
                    $linea = [];
                    foreach ($columnas as $c) {
                        $v = $fila->getRawOriginal($c);
                        $linea[] = is_scalar($v) || $v === null ? $v : json_encode($v, JSON_UNESCAPED_UNICODE);
                    }
                    fputcsv($buffer, $linea);
                }
                rewind($buffer);
                gzwrite($gz, stream_get_contents($buffer));
                fclose($buffer);
                gzclose($gz);
                $archivos[$mes] = true;
            }

            ActivityLog::whereIn('id', $bloque->pluck('id'))->delete();
            $total += $bloque->count();
            return true;
        });

        if ($ok === false) {
            return Command::FAILURE;
        }

        $this->info("Archivados y eliminados {$total} registros en " . count($archivos) . " archivo(s) de {$dir}");
        return Command::SUCCESS;
    }
}
