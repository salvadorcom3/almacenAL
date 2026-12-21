<?php

namespace App\Support;

/**
 * Manifiesto de integridad del código: huella SHA-256 de cada archivo del sistema (sin depender de Laravel, para poder generarlo sin arrancar la aplicación).
 * Desarrollado por: Mauricio Cardoza
 */
class IntegridadCodigo
{
    public const ARCHIVO = 'bootstrap/integridad.json';

    // Carpetas y archivos vigilados
    public const CARPETAS = ['app', 'routes', 'config', 'resources/views', 'database/migrations', 'modules'];
    public const SUELTOS = ['bootstrap/app.php', 'bootstrap/providers.php', 'public/index.php', 'public/.htaccess', 'index.php', '.htaccess', 'artisan', 'composer.lock'];

    // En Windows (producción) las rutas vienen con barra invertida; el manifiesto siempre usa '/'
    protected static function rel(string $abs, string $base): string
    {
        return str_replace('\\', '/', substr($abs, strlen($base) + 1));
    }

    public static function huellas(string $base): array
    {
        $base = rtrim(str_replace('\\', '/', $base), '/');
        $out = [];
        foreach (self::CARPETAS as $dir) {
            $abs = "{$base}/{$dir}";
            if (!is_dir($abs)) {
                continue;
            }
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($abs, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if ($f->isFile() && preg_match('/\.(php|json|htaccess|pem)$/', $f->getFilename())) {
                    $out[self::rel($f->getPathname(), $base)] = hash_file('sha256', $f->getPathname());
                }
            }
        }
        foreach (self::SUELTOS as $rel) {
            if (is_file("{$base}/{$rel}")) {
                $out[$rel] = hash_file('sha256', "{$base}/{$rel}");
            }
        }
        // Cualquier PHP dentro de public/ (fuera de build y vendor) se registra: uno nuevo sería sospechoso
        if (is_dir("{$base}/public")) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("{$base}/public", \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                $rel = self::rel($f->getPathname(), $base);
                if ($f->isFile() && preg_match('/\.(php|phtml|phar)$/i', $f->getFilename()) && !preg_match('#^public/(build|vendor)/#', $rel)) {
                    $out[$rel] = hash_file('sha256', $f->getPathname());
                }
            }
        }
        ksort($out);
        return $out;
    }

    public static function generar(string $base): array
    {
        $h = self::huellas($base);
        unset($h[self::ARCHIVO]);
        $data = ['generado' => gmdate('c'), 'archivos' => $h];
        file_put_contents(rtrim($base, '/') . '/' . self::ARCHIVO, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
        return $h;
    }

    // Devuelve [modificados, faltantes, nuevos] respecto al manifiesto; null si no hay manifiesto
    public static function comparar(string $base): ?array
    {
        $ruta = rtrim($base, '/') . '/' . self::ARCHIVO;
        if (!is_file($ruta)) {
            return null;
        }
        $esperado = json_decode((string) file_get_contents($ruta), true)['archivos'] ?? [];
        $actual = self::huellas($base);
        unset($actual[self::ARCHIVO]);
        $mod = [];
        foreach ($esperado as $f => $h) {
            if (isset($actual[$f]) && $actual[$f] !== $h) {
                $mod[] = $f;
            }
        }
        return [$mod, array_values(array_diff(array_keys($esperado), array_keys($actual))), array_values(array_diff(array_keys($actual), array_keys($esperado)))];
    }
}
