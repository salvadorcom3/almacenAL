<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Respaldo del despliegue: si la versión instalada cambió y las migraciones no se corrieron (actualización manual con git pull), la primera petición las ejecuta una sola vez.
 */
class AutoMigrator
{
    public static function ensure(): void
    {
        // Copia de trabajo apuntando a otra base (p. ej. la Mac del desarrollador contra producción): el archivo storage/framework/no-auto-migrate desactiva este respaldo, sin depender del .env ni de la caché.
        if (is_file(storage_path('framework/no-auto-migrate'))) {
            return;
        }

        $version = (string) config('app.version');
        // Con la configuración vieja en caché (a media actualización) la versión llega vacía: no hacer nada.
        if ($version === '') {
            return;
        }
        $marker = storage_path('framework/migrated-version');

        // Lectura rápida de una marca en disco: no consulta la BD en cada petición.
        $current = @file_get_contents($marker);
        if ($current !== false) {
            [$saved, $failedAt] = array_pad(explode('|', trim($current), 2), 2, null);
            if ($saved === $version) {
                return;
            }
            if ($saved === 'error:' . $version && $failedAt && (time() - (int) $failedAt) < 600) {
                return;
            }
        }

        // Candado de archivo: solo una petición migra a la vez; las demás siguen normal.
        $lock = @fopen(storage_path('framework/migrated-version.lock'), 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
            return;
        }

        // Si un migrate de consola está en curso (actualizar.sh / produc_winrm.py), no competir con él.
        if (self::migrandoEnOtroProceso()) {
            flock($lock, LOCK_UN);
            fclose($lock);
            return;
        }

        try {
            // Solo en un sistema ya instalado: con la BD vacía la instalación la hace el asistente /setup-database.
            if (!Schema::hasTable('migrations')) {
                return;
            }
            @set_time_limit(300);
            Artisan::call('migrate', ['--force' => true]);
            @file_put_contents($marker, $version);
            Log::info("[AutoMigrator] Migraciones verificadas para la versión {$version}.");
        } catch (\Throwable $e) {
            // Si falla se registra en el log y se reintenta en 10 minutos; nunca interrumpe al usuario.
            @file_put_contents($marker, 'error:' . $version . '|' . time());
            Log::error('[AutoMigrator] Falló la migración automática: ' . $e->getMessage());
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private static $candadoMigracion = null;

    // Candado compartido con cualquier migrate (consola o web) mientras corre.
    public static function inicioMigracion(): void
    {
        $h = @fopen(storage_path('framework/migrating.lock'), 'c');
        if ($h && flock($h, LOCK_EX | LOCK_NB)) {
            self::$candadoMigracion = $h;
        } elseif ($h) {
            fclose($h);
        }
    }

    public static function finMigracion(): void
    {
        if (self::$candadoMigracion) {
            flock(self::$candadoMigracion, LOCK_UN);
            fclose(self::$candadoMigracion);
            self::$candadoMigracion = null;
        }
    }

    private static function migrandoEnOtroProceso(): bool
    {
        $h = @fopen(storage_path('framework/migrating.lock'), 'c');
        if (!$h) {
            return false;
        }
        $libre = flock($h, LOCK_EX | LOCK_NB);
        if ($libre) {
            flock($h, LOCK_UN);
        }
        fclose($h);

        return !$libre;
    }
}
