<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Movimiento;
use App\Models\Requisicion;

class PanelController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $almacen = in_array($user->role, ['admin', 'staff']);
        $visibles = Requisicion::visiblePara($user);

        $tarjetas = [
            ['Por aprobar', (clone $visibles)->where('estado', 'enviada')->count(), 'clipboard', route('requisiciones.index', ['estado' => 'enviada'])],
            ['Por despachar', (clone $visibles)->where('estado', 'aprobada')->count(), 'arrow-right', route('requisiciones.index', ['estado' => 'aprobada'])],
        ];
        if ($almacen) {
            $tarjetas[] = ['Bajo mínimo', Articulo::bajoMinimo()->count(), 'warning', route('articulos.index', ['nivel' => 'bajo'])];
            $tarjetas[] = ['Valor del inventario', '$' . number_format((float) Articulo::where('activo', true)->selectRaw('SUM(existencia * costo_promedio) as v')->value('v'), 2), 'database', route('reportes.index')];
        } else {
            $tarjetas[] = ['Despachadas este mes', (clone $visibles)->where('estado', 'despachada')->where('despachado_at', '>=', now()->startOfMonth())->count(), 'check', route('requisiciones.index', ['estado' => 'despachada'])];
        }

        $consumoMes = Movimiento::where('tipo', 'salida')->where('origen', 'requisicion')->where('fecha', '>=', now()->startOfMonth()->toDateString())
            ->when(!$almacen, fn ($q) => $q->where('unidad_id', $user->unidad_id))->sum('total');

        return view('almacen.panel', [
            'tarjetas' => $tarjetas,
            'almacen' => $almacen,
            'consumoMes' => (float) $consumoMes,
            'pendientes' => (clone $visibles)->with(['unidad', 'solicitante'])->whereIn('estado', ['enviada', 'aprobada'])->latest()->limit(8)->get(),
            'bajos' => $almacen ? Articulo::bajoMinimo()->orderByRaw('existencia / NULLIF(stock_minimo, 0)')->limit(8)->get() : collect(),
            'movimientos' => $almacen ? Movimiento::with(['articulo', 'unidad'])->latest('id')->limit(8)->get() : collect(),
        ]);
    }
}
