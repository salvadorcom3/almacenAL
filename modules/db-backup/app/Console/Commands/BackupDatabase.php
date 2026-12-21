<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Respaldo de la BD a storage/app/backups (.sql.gz con INSERT). Conserva los últimos N.
 * Desarrollado por: Mauricio Cardoza
 */
class BackupDatabase extends Command
{
    protected $signature = 'bd:respaldar {--conservar=14 : Cuántos respaldos se mantienen}';

    protected $description = 'Genera un respaldo comprimido de los datos';

    public function handle(): int
    {
        if (!is_dir($dir = storage_path('app/backups'))) {
            mkdir($dir, 0700, true);
        }
        $file = $dir . '/respaldo_' . now()->format('Y-m-d_His') . '.sql.gz';
        $gz = gzopen($file, 'wb9');
        $pdo = DB::getPdo();
        $mysql = in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
        $id = fn (string $n) => $mysql ? "`{$n}`" : "\"{$n}\"";
        gzwrite($gz, $mysql ? "SET FOREIGN_KEY_CHECKS=0;\n" : "PRAGMA foreign_keys=OFF;\n");

        foreach (Schema::getTables() as $t) {
            $table = $t['name'];
            if (str_starts_with($table, 'sqlite_') || ($mysql && ($t['schema'] ?? null) !== DB::getDatabaseName()) || in_array($table, ['sessions', 'cache', 'cache_locks'])) {
                continue;
            }
            foreach (DB::table($table)->cursor() as $row) {
                $row = (array) $row;
                $values = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $row);
                gzwrite($gz, "INSERT INTO {$id($table)} (" . implode(',', array_map($id, array_keys($row))) . ') VALUES (' . implode(',', $values) . ");\n");
            }
        }
        gzwrite($gz, $mysql ? "SET FOREIGN_KEY_CHECKS=1;\n" : "PRAGMA foreign_keys=ON;\n");
        gzclose($gz);
        chmod($file, 0600);

        $old = glob($dir . '/respaldo_*.sql.gz');
        rsort($old);
        array_map('unlink', array_slice($old, max(1, (int) $this->option('conservar'))));
        $this->info("Respaldo creado: {$file}");

        return self::SUCCESS;
    }
}
