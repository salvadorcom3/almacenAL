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
 * Los SVG se aceptan solo después de limpiarlos (sanitizarSvg): se conservan formas, textos, degradados
 * y estilos; se eliminan scripts, eventos on*, enlaces externos, <foreignObject> y entidades XML.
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
            'mimes' => 'png,webp,svg',
            'formatos' => 'SVG, PNG o WebP con fondo transparente',
            'proporcion' => [2.0, 4.5],
            'notas' => 'Se muestra sobre fondo azul oscuro (#0F172A), a un máximo de 185 × 80 px: usa logotipo y texto en blanco o colores claros. También se usa en la cabecera del login. En SVG no aplica el mínimo en píxeles, pero la proporción debe estar entre 2:1 y 4.5:1.',
        ],
        'hero' => [
            'titulo' => 'Imagen del hero del login',
            'columna' => 'hero_path',
            'config' => ['institutional.assets.login_hero'],
            'recomendado' => '1600 × 1600 px (cuadrada 1:1)',
            'minimo' => [1000, 1000],
            'max_kb' => 3072,
            'mimes' => 'jpg,jpeg,webp,png,svg',
            'formatos' => 'JPG, WebP, PNG o SVG',
            'proporcion' => [0.5, 2.0],
            'notas' => 'Ocupa la mitad izquierda de la tarjeta de acceso (≈ 512 × 560 px en escritorio y una franja horizontal en celular) y se recorta al centro: deja el motivo principal en el centro. Se le aplica un degradado oscuro abajo para que se lea el nombre del sistema. En SVG la proporción debe estar entre 1:2 y 2:1.',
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

    public static function esSvg(?UploadedFile $archivo): bool
    {
        return $archivo && strtolower($archivo->getClientOriginalExtension()) === 'svg';
    }

    public static function reglas(string $slot, ?UploadedFile $archivo = null): array
    {
        $s = self::SLOTS[$slot];
        $reglas = ['required', 'file', 'mimes:' . $s['mimes'], 'max:' . $s['max_kb']];
        // Un SVG es vectorial: no tiene píxeles; su proporción se valida al limpiarlo
        if (!self::esSvg($archivo)) {
            $reglas[] = "dimensions:min_width={$s['minimo'][0]},min_height={$s['minimo'][1]}";
        }

        return ['imagen' => $reglas];
    }

    /**
     * Limpia un SVG con lista blanca de elementos y atributos. Devuelve [svg limpio, proporción ancho/alto]
     * o lanza \InvalidArgumentException con el motivo del rechazo.
     */
    public static function sanitizarSvg(string $contenido): array
    {
        if (preg_match('/<!DOCTYPE|<!ENTITY/i', $contenido)) {
            throw new \InvalidArgumentException('El SVG trae declaraciones DOCTYPE o ENTITY, que no se admiten.');
        }
        $dom = new \DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $ok = $dom->loadXML($contenido, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_use_internal_errors($prev);
        $svg = $dom->documentElement;
        if (!$ok || !$svg || strtolower($svg->localName) !== 'svg') {
            throw new \InvalidArgumentException('El archivo no es un SVG válido.');
        }

        $elementos = ['svg', 'g', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'text', 'tspan', 'textpath',
            'defs', 'lineargradient', 'radialgradient', 'stop', 'clippath', 'mask', 'pattern', 'title', 'desc', 'use', 'symbol', 'style', 'image', 'metadata'];
        $quitar = [];
        foreach ((new \DOMXPath($dom))->query('//*') as $nodo) {
            $nombre = strtolower($nodo->localName);
            if (!in_array($nombre, $elementos, true)) {
                $quitar[] = $nodo;
                continue;
            }
            if ($nombre === 'style' && preg_match('/@import|expression|javascript:|url\(\s*[\'"]?(?!#)/i', $nodo->textContent)) {
                $quitar[] = $nodo;
                continue;
            }
            foreach (iterator_to_array($nodo->attributes) as $attr) {
                $an = strtolower($attr->nodeName);
                $valor = trim($attr->nodeValue);
                $esEnlace = in_array($an, ['href', 'xlink:href'], true);
                if (str_starts_with($an, 'on')
                    || ($esEnlace && !str_starts_with($valor, '#') && !preg_match('#^data:image/(png|jpe?g|webp|gif);base64,#i', $valor))
                    || (!$esEnlace && preg_match('/javascript:|data:(?!image\/(png|jpe?g|webp|gif))|url\(\s*[\'"]?(?!#)/i', $valor))) {
                    $nodo->removeAttributeNode($attr);
                }
            }
        }
        foreach ($quitar as $nodo) {
            $nodo->parentNode?->removeChild($nodo);
        }

        // Proporción: viewBox o width/height
        $vb = preg_split('/[\s,]+/', trim($svg->getAttribute('viewBox')));
        [$w, $h] = count($vb) === 4 ? [(float) $vb[2], (float) $vb[3]] : [(float) $svg->getAttribute('width'), (float) $svg->getAttribute('height')];
        if ($w <= 0 || $h <= 0) {
            throw new \InvalidArgumentException('El SVG debe declarar viewBox o width y height para conocer su proporción.');
        }

        return [$dom->saveXML($svg), $w / $h];
    }

    public static function guardar(string $slot, UploadedFile $archivo): string
    {
        $carpeta = public_path(self::CARPETA);
        File::ensureDirectoryExists($carpeta);
        // En Apache, aun si alguien abre el SVG directamente, no se ejecuta nada
        if (!is_file("{$carpeta}/.htaccess")) {
            file_put_contents("{$carpeta}/.htaccess", "<IfModule mod_headers.c>\n    Header set Content-Security-Policy \"default-src 'none'; style-src 'unsafe-inline'; img-src data:\"\n    Header set X-Content-Type-Options nosniff\n</IfModule>\n");
        }

        $extension = self::esSvg($archivo) ? 'svg' : strtolower($archivo->extension());
        $nombre = $slot . '-' . now()->format('YmdHis') . '-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6)) . '.' . $extension;
        if ($extension === 'svg') {
            [$limpio] = self::sanitizarSvg((string) file_get_contents($archivo->getRealPath()));
            file_put_contents("{$carpeta}/{$nombre}", $limpio);
        } else {
            $archivo->move($carpeta, $nombre);
        }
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
        if ($anterior && $anterior !== $ruta && str_starts_with($anterior, self::CARPETA . '/') && is_file(public_path($anterior))) {
            @unlink(public_path($anterior));
        }
        Cache::forget('almacenal.imagenes');
    }
}
