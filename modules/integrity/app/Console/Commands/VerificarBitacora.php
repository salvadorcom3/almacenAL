<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Support\BitacoraCadena;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Recorre la bitácora en orden y comprueba la cadena de sellos: detecta registros editados, borrados en medio o insertados a mano.
 * Desarrollado por: Mauricio Cardoza
 */
class VerificarBitacora extends Command
{
    protected $signature = 'bitacora:verificar {--silencioso : Solo deja constancia si encuentra un problema}';

    protected $description = 'Verifica la cadena de sellos de la bitácora (integridad)';

    public function handle(): int
    {
        if (!BitacoraCadena::activa()) {
            $this->warn('La bitácora aún no tiene sellos (falta la migración).');
            return self::SUCCESS;
        }

        $prev = null;
        $primero = true;
        $revisados = 0;
        $fallas = [];

        DB::table('activity_logs')->whereNotNull('hash')->orderBy('id')->chunkById(1000, function ($filas) use (&$prev, &$primero, &$revisados, &$fallas) {
            foreach ($filas as $f) {
                $revisados++;
                // El primer registro que queda (tras la depuración mensual) es el ancla: se acepta su sello anterior
                if (!$primero && $f->hash_prev !== $prev) {
                    $fallas[] = "#{$f->id}: falta o se alteró el registro anterior (la cadena no continúa)";
                }
                if (BitacoraCadena::sello((array) $f, $f->hash_prev) !== $f->hash) {
                    $fallas[] = "#{$f->id}: su contenido no coincide con el sello (fue modificado o insertado a mano)";
                }
                $prev = $f->hash;
                $primero = false;
                if (count($fallas) >= 50) {
                    return false;
                }
            }
        });

        $sinSello = DB::table('activity_logs')->whereNull('hash')->count();

        if (empty($fallas) && $sinSello === 0) {
            if (!$this->option('silencioso')) {
                $this->info("Bitácora íntegra: {$revisados} registros verificados.");
            }
            return self::SUCCESS;
        }

        if ($sinSello > 0) {
            $fallas[] = "{$sinSello} registro(s) sin sello (insertados fuera del sistema)";
        }
        foreach ($fallas as $x) {
            $this->error($x);
        }
        Log::critical('[Integridad] La bitácora no pasó la verificación', ['fallas' => array_slice($fallas, 0, 20)]);

        // Se deja constancia en la propia bitácora, como máximo una vez al día
        if (Cache::add('alerta_bitacora_' . now()->toDateString(), 1, 86400)) {
            ActivityLog::record('sistema', 'integridad_bitacora', 'ALERTA DE INTEGRIDAD: la verificación de la bitácora encontró ' . count($fallas) . ' problema(s). Primero: ' . $fallas[0], ['fallas' => array_slice($fallas, 0, 20)]);
        }

        return self::FAILURE;
    }
}
