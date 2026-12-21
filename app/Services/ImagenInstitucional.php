<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

/**
 * Ícono de la sidebar e imagen del hero del login, cargados desde el Panel de control.
 * Se guardan en public/images/personalizadas/ y su ruta en system_settings; al arrancar,
 * AppServiceProvider los aplica sobre config('institutional.assets').
 * No se aceptan SVG: un SVG subido por usuario puede llevar scripts.
 */
class ImagenInstitucional
{
    public const CARPETA = 'images/personalizadas';

    public const SLOTS = [
        'logo' => [
            'titulo' => 'Ícono de la barra lateral',
            'columna' => 'logo_path',
            'config' => ['institutional.assets.logo', 'institutional.assets.logo_login'],
            'recomendado' => '600 × 200 px (proporción 3:1)',
            'minimo' => [300, 100],
            'max_kb' => 1024,
            'mimes' => 'png,webp',
            'formatos' => 'PNG o WebP con fondo transparente',
            'notas' => 'Se muestra sobre fondo azul oscuro (#0F172A), a un máximo de 185 × 80 px: usa logotipo y texto en blanco o colores claros. También se usa en la cabecera del login.',
        ],
        'hero' => [
            'titulo' => 'Imagen del hero del login',
            'columna' => 'hero_path',
            'config' => ['institutional.assets.login_hero'],
            'recomendado' => '1600 × 1600 px (cuadrada 1:1)',
            'minimo' => [1000, 1000],
            'max_kb' => 3072,
            'mimes' => 'jpg,jpeg,webp,png',
            'formatos' => 'JPG, WebP o PNG (fotografía)',
            'notas' => 'Ocupa la mitad izquierda de la tarjeta de acceso (≈ 512 × 560 px en escritorio y una franja horizontal en celular) y se recorta al centro: deja el motivo principal en el centro. Se le aplica un degradado oscuro abajo para que se lea el nombre del sistema.',
        ],
    ];

    /** Rutas personalizadas vigentes: ['logo' => 'images/personalizadas/...', 'hero' => null]. */
    public static function actuales(): array
    {
        return Cache::rememberForever('almacenal.imagenes', function () {
            if (!Schema::hasTable('system_settings') || !Schema::hasColumn('system_settings', 'logo_path')) {
                return [];
            }
            $fila = DB::table('system_settings')->first();

            return collect(self::SLOTS)->mapWithKeys(fn ($s, $k) => [$k => $fila?->{$s['columna']}])->all();
        });
    }

    public static function aplicarConfig(): void
    {
        foreach (self::actuales() as $slot => $ruta) {
            if ($ruta && is_file(public_path($ruta))) {
                foreach (self::SLOTS[$slot]['config'] as $clave) {
                    config([$clave => $ruta]);
                }
            }
        }
    }

    public static function reglas(string $slot): array
    {
        $s = self::SLOTS[$slot];

        return ['imagen' => ['required', 'file', 'mimes:' . $s['mimes'], 'max:' . $s['max_kb'], "dimensions:min_width={$s['minimo'][0]},min_height={$s['minimo'][1]}"]];
    }

    public static function guardar(string $slot, UploadedFile $archivo): string
    {
        File::ensureDirectoryExists(public_path(self::CARPETA));
        $nombre = $slot . '-' . now()->format('YmdHis') . '.' . strtolower($archivo->extension());
        $archivo->move(public_path(self::CARPETA), $nombre);
        $ruta = self::CARPETA . '/' . $nombre;

        self::reemplazar($slot, $ruta);

        return $ruta;
    }

    public static function restaurar(string $slot): void
    {
        self::reemplazar($slot, null);
    }

    private static function reemplazar(string $slot, ?string $ruta): void
    {
        $columna = self::SLOTS[$slot]['columna'];
        \App\Models\SystemSetting::current(); // asegura que exista la fila
        $anterior = DB::table('system_settings')->value($columna);
        DB::table('system_settings')->update([$columna => $ruta, 'updated_at' => now()]);

        // Solo se borran archivos de la carpeta de personalizadas, nunca los del kit
        if ($anterior && str_starts_with($anterior, self::CARPETA . '/') && is_file(public_path($anterior))) {
            @unlink(public_path($anterior));
        }
        Cache::forget('almacenal.imagenes');
    }
}
