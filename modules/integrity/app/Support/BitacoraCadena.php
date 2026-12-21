<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Cadena de sellos de la bitácora: cada registro guarda el sello del anterior (hash_prev) y su propio sello (hash),
 * calculado con HMAC-SHA256 y la APP_KEY. Si alguien edita, borra o inserta un registro directamente en la base, la cadena se rompe y bitacora:verificar lo detecta.
 */
class BitacoraCadena
{
    // Campos que se sellan (en este orden).
    public const CAMPOS = ['user_name', 'user_email', 'user_role', 'module', 'action', 'description', 'ip_address', 'user_agent', 'properties', 'created_at'];

    protected static ?bool $activa = null;

    public static function activa(): bool
    {
        if (static::$activa === null) {
            try {
                static::$activa = Schema::hasColumn('activity_logs', 'hash');
            } catch (\Throwable $e) {
                static::$activa = false;
            }
        }
        return static::$activa;
    }

    public static function clave(): string
    {
        $k = (string) config('app.key');
        return str_starts_with($k, 'base64:') ? base64_decode(substr($k, 7)) : $k;
    }

    public static function sello(array $attrs, ?string $prev): string
    {
        $partes = [$prev ?? ''];
        foreach (self::CAMPOS as $c) {
            $v = $attrs[$c] ?? null;
            if ($c === 'properties') {
                $v = self::propiedades($v);
            } elseif ($c === 'created_at' && $v instanceof \DateTimeInterface) {
                $v = $v->format('Y-m-d H:i:s');
            }
            $partes[] = $c . '=' . (is_null($v) ? '' : (string) $v);
        }
        return hash_hmac('sha256', implode("\x1f", $partes), self::clave());
    }

    protected static function propiedades($raw): string
    {
        if ($raw === null || $raw === '') {
            return '';
        }
        $d = is_array($raw) ? $raw : json_decode((string) $raw, true);
        if (!is_array($d)) {
            return (string) $raw;
        }
        $ordenar = function (&$a) use (&$ordenar) {
            if (is_array($a)) {
                ksort($a);
                foreach ($a as &$x) {
                    $ordenar($x);
                }
            }
        };
        $ordenar($d);
        return json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Bloqueo con nombre en MySQL para que dos registros simultáneos no tomen el mismo sello anterior
    public static function bloquear(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::selectOne("SELECT GET_LOCK('kit_bitacora', 10) AS l");
        }
    }

    public static function liberar(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::selectOne("SELECT RELEASE_LOCK('kit_bitacora') AS l");
        }
    }

    public static function ultimoSello(): ?string
    {
        return DB::table('activity_logs')->whereNotNull('hash')->orderByDesc('id')->value('hash');
    }
}
