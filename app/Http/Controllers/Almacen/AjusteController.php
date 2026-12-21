<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Ajuste;
use App\Models\Articulo;
use App\Services\Correlativo;
use App\Services\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Ajustes por toma física, merma, vencimiento o daño. La diferencia entra o sale del kardex a costo promedio. */
class AjusteController extends Controller
{
    public function index()
    {
        return view('almacen.ajustes.index', [
            'ajustes' => Ajuste::with('usuario')->withCount('detalles')->latest('id')->paginate(20),
            'motivos' => Ajuste::MOTIVOS,
        ]);
    }

    public function create()
    {
        return view('almacen.ajustes.create', [
            'motivos' => Ajuste::MOTIVOS,
            'articulos' => Articulo::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'motivo' => ['required', Rule::in(array_keys(Ajuste::MOTIVOS))],
            'observaciones' => ['required', 'string', 'min:10', 'max:1000'],
            'lineas' => ['required', 'array', 'min:1'],
            'lineas.*.articulo_id' => ['required', 'distinct', 'exists:articulos,id'],
            'lineas.*.existencia_fisica' => ['required', 'numeric', 'min:0'],
        ], ['lineas.required' => 'Agrega al menos un artículo.']);

        $ajuste = DB::transaction(function () use ($data) {
            $ajuste = Ajuste::create([
                'correlativo' => Correlativo::siguiente(Ajuste::class, 'AJU'),
                'fecha' => now()->toDateString(),
                'motivo' => $data['motivo'],
                'observaciones' => $data['observaciones'],
                'user_id' => auth()->id(),
            ]);
            $cambios = 0;
            foreach ($data['lineas'] as $l) {
                $articulo = Articulo::lockForUpdate()->findOrFail($l['articulo_id']);
                $diferencia = round((float) $l['existencia_fisica'] - (float) $articulo->existencia, 2);
                $ajuste->detalles()->create([
                    'articulo_id' => $articulo->id,
                    'existencia_sistema' => $articulo->existencia,
                    'existencia_fisica' => $l['existencia_fisica'],
                    'diferencia' => $diferencia,
                    'costo_unitario' => $articulo->costo_promedio,
                ]);
                if ($diferencia > 0) {
                    Inventario::entrada($articulo->id, $diferencia, (float) $articulo->costo_promedio, 'ajuste', $ajuste->correlativo, $ajuste);
                } elseif ($diferencia < 0) {
                    Inventario::salida($articulo->id, abs($diferencia), 'ajuste', $ajuste->correlativo, $ajuste);
                }
                $cambios += $diferencia != 0 ? 1 : 0;
            }

            return $ajuste;
        });

        ActivityLog::record('almacen', 'create', "Registró el ajuste {$ajuste->correlativo} ({$ajuste->motivo_label}).");

        return redirect()->route('ajustes.show', $ajuste)->with('success', "Ajuste {$ajuste->correlativo} aplicado al inventario.");
    }

    public function show(Ajuste $ajuste)
    {
        return view('almacen.ajustes.show', ['ajuste' => $ajuste->load(['detalles.articulo', 'usuario'])]);
    }
}
