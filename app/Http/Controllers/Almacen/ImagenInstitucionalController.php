<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\ImagenInstitucional;
use Illuminate\Http\Request;

/** Carga y restauración de las imágenes institucionales desde el Panel de control (solo administración). */
class ImagenInstitucionalController extends Controller
{
    public function update(Request $request, string $slot)
    {
        $def = ImagenInstitucional::SLOTS[$slot];
        $request->validate(ImagenInstitucional::reglas($slot, $request->file('imagen')), [
            'imagen.dimensions' => "La imagen debe medir al menos {$def['minimo'][0]} × {$def['minimo'][1]} px (recomendado {$def['recomendado']}).",
            'imagen.mimes' => "Formato no admitido: usa {$def['formatos']}.",
            'imagen.max' => 'La imagen no puede pesar más de ' . round($def['max_kb'] / 1024, 1) . ' MB.',
        ], ['imagen' => 'imagen']);

        if (ImagenInstitucional::esSvg($request->file('imagen'))) {
            try {
                [, $proporcion] = ImagenInstitucional::sanitizarSvg((string) file_get_contents($request->file('imagen')->getRealPath()));
            } catch (\InvalidArgumentException $e) {
                return back()->withErrors(['imagen' => $e->getMessage()]);
            }
            [$min, $max] = $def['proporcion'];
            if ($proporcion < $min || $proporcion > $max) {
                return back()->withErrors(['imagen' => 'El SVG tiene proporción ' . round($proporcion, 2) . ":1; para esta imagen debe estar entre {$min}:1 y {$max}:1 (recomendado {$def['recomendado']})."]);
            }
        }

        ImagenInstitucional::guardar($slot, $request->file('imagen'));
        ActivityLog::record('configuracion', 'update', "Cambió la {$def['titulo']}.");

        return redirect()->route('settings.index', ['tab' => 'imagenes'])->with('success', "{$def['titulo']} actualizada.");
    }

    public function destroy(string $slot)
    {
        $def = ImagenInstitucional::SLOTS[$slot];
        ImagenInstitucional::restaurar($slot);
        ActivityLog::record('configuracion', 'update', "Restauró la {$def['titulo']} predeterminada.");

        return redirect()->route('settings.index', ['tab' => 'imagenes'])->with('success', "Se restauró la {$def['titulo']} predeterminada.");
    }
}
