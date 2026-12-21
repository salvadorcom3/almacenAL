<?php

namespace App\Services;

/** Correlativos anuales legibles: REQ-2026-0001, ING-2026-0001, AJU-2026-0001. */
class Correlativo
{
    public static function siguiente(string $modelo, string $prefijo): string
    {
        $base = $prefijo . '-' . now()->year . '-';
        $ultimo = $modelo::where('correlativo', 'like', $base . '%')->orderByDesc('correlativo')->value('correlativo');
        $numero = $ultimo ? ((int) substr($ultimo, strlen($base))) + 1 : 1;

        return $base . str_pad((string) $numero, 4, '0', STR_PAD_LEFT);
    }
}
