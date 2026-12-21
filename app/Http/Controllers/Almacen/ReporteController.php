<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Articulo;
use App\Models\Especifico;
use App\Models\Movimiento;
use App\Models\Unidad;
use App\Services\ExcelInstitucional;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index()
    {
        $valores = Articulo::where('activo', true)->selectRaw('especifico_id, SUM(existencia * costo_promedio) as valor')->groupBy('especifico_id')->pluck('valor', 'especifico_id');
        $porEspecifico = Especifico::withCount(['articulos' => fn ($q) => $q->where('activo', true)])->orderBy('codigo')->get()
            ->each(fn ($e) => $e->valor = (float) ($valores[$e->id] ?? 0));

        return view('almacen.reportes.index', [
            'porEspecifico' => $porEspecifico,
            'unidades' => Unidad::orderBy('nombre')->get(),
            'desde' => now()->startOfMonth()->toDateString(),
            'hasta' => now()->toDateString(),
        ]);
    }

    /** Existencias valoradas a costo promedio, agrupadas por específico (cierre mensual para contabilidad). */
    public function existencias(Request $request, string $formato)
    {
        $articulos = Articulo::with('especifico')->where('activo', true)
            ->when($request->filled('especifico'), fn ($q) => $q->where('especifico_id', $request->integer('especifico')))
            ->get()->sortBy(fn ($a) => $a->especifico->codigo . $a->codigo);
        ActivityLog::record('almacen', 'export', 'Generó el reporte de existencias valoradas (' . strtoupper($formato) . ').');

        if ($formato === 'pdf') {
            return Pdf::loadView('almacen.pdf.existencias', ['grupos' => $articulos->groupBy(fn ($a) => $a->especifico->etiqueta)])
                ->setPaper('letter', 'landscape')->stream('existencias_valoradas.pdf');
        }

        return ExcelInstitucional::descargar('Existencias valoradas', 'Inventario a costo promedio ponderado al ' . now()->format('d/m/Y'),
            ['Específico' => 'texto', 'Código' => 'texto', 'Artículo' => 'texto', 'Unidad de medida' => 'texto', 'Ubicación' => 'texto', 'Mínimo' => 'numero', 'Existencia' => 'numero', 'Costo promedio' => 'costo', 'Valor' => 'moneda'],
            $articulos->map(fn ($a) => [$a->especifico->codigo, $a->codigo, $a->nombre, $a->unidad_medida, $a->ubicacion, (float) $a->stock_minimo, (float) $a->existencia, (float) $a->costo_promedio, $a->valor]),
            'existencias_valoradas', ['', '', 'TOTAL', '', '', '', '', '', round($articulos->sum('valor'), 2)]);
    }

    /** Consumo por unidad organizativa en el período (salidas por requisición). */
    public function consumo(Request $request)
    {
        [$desde, $hasta] = $this->rango($request);
        $filas = Movimiento::with(['articulo.especifico', 'unidad'])->where('tipo', 'salida')->where('origen', 'requisicion')
            ->whereBetween('fecha', [$desde, $hasta])
            ->when($request->filled('unidad'), fn ($q) => $q->where('unidad_id', $request->integer('unidad')))
            ->get()->groupBy(fn ($m) => $m->unidad_id . '|' . $m->articulo_id)
            ->map(fn ($g) => [$g->first()->unidad?->nombre, $g->first()->articulo->especifico->codigo, $g->first()->articulo->codigo, $g->first()->articulo->nombre, $g->first()->articulo->unidad_medida, (float) $g->sum('cantidad'), round((float) $g->sum('total'), 2)])
            ->sortBy(fn ($f) => $f[0] . $f[1] . $f[3])->values();

        return ExcelInstitucional::descargar('Consumo por unidad', 'Del ' . date('d/m/Y', strtotime($desde)) . ' al ' . date('d/m/Y', strtotime($hasta)),
            ['Unidad organizativa' => 'texto', 'Específico' => 'texto', 'Código' => 'texto', 'Artículo' => 'texto', 'Unidad de medida' => 'texto', 'Cantidad' => 'numero', 'Valor' => 'moneda'],
            $filas, 'consumo_por_unidad', ['TOTAL', '', '', '', '', '', round($filas->sum(fn ($f) => $f[6]), 2)]);
    }

    public function movimientos(Request $request)
    {
        [$desde, $hasta] = $this->rango($request);
        $movs = Movimiento::with(['articulo', 'unidad', 'usuario'])->whereBetween('fecha', [$desde, $hasta])->orderBy('id')->get();

        return ExcelInstitucional::descargar('Movimientos de almacén', 'Del ' . date('d/m/Y', strtotime($desde)) . ' al ' . date('d/m/Y', strtotime($hasta)),
            ['Fecha' => 'texto', 'Documento' => 'texto', 'Tipo' => 'texto', 'Origen' => 'texto', 'Código' => 'texto', 'Artículo' => 'texto', 'Unidad' => 'texto', 'Cantidad' => 'numero', 'Costo unitario' => 'costo', 'Total' => 'moneda', 'Saldo' => 'numero', 'Usuario' => 'texto'],
            $movs->map(fn ($m) => [$m->fecha->format('d/m/Y'), $m->documento, ucfirst($m->tipo), ucfirst($m->origen), $m->articulo->codigo, $m->articulo->nombre, $m->unidad?->nombre, (float) $m->cantidad, (float) $m->costo_unitario, (float) $m->total, (float) $m->saldo_cantidad, $m->usuario?->name]),
            'movimientos');
    }

    private function rango(Request $request): array
    {
        return [
            $request->date('desde')?->toDateString() ?? now()->startOfMonth()->toDateString(),
            $request->date('hasta')?->toDateString() ?? now()->toDateString(),
        ];
    }
}
