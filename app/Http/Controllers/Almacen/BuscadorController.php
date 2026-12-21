<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Ingreso;
use App\Models\Requisicion;
use Illuminate\Http\Request;

/** Buscador del topbar (formato del módulo global-search del kit): artículos, requisiciones e ingresos. */
class BuscadorController extends Controller
{
    public function live(Request $request)
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, 60);
        $user = $request->user();
        $almacen = in_array($user->role, ['admin', 'staff']);
        $groups = [];

        if (mb_strlen($q) >= 2) {
            $like = '%' . addcslashes($q, '%_\\') . '%';

            $articulos = Articulo::where('activo', true)->where(fn ($w) => $w->where('nombre', 'like', $like)->orWhere('codigo', 'like', $like)->orWhere('codigo_barras', $q))->limit(6)->get()
                ->map(fn ($a) => ['title' => $a->nombre, 'subtitle' => $a->codigo . ' · ' . number_format((float) $a->existencia, 2) . ' ' . $a->unidad_medida, 'badge' => $a->nivel[1],
                    'url' => $almacen ? route('articulos.show', $a) : route('articulos.index', ['q' => $a->codigo])])->all();
            if ($articulos) {
                $groups[] = ['title' => 'Artículos', 'url_all' => route('articulos.index', ['q' => $q]), 'items' => $articulos];
            }

            $reqs = Requisicion::visiblePara($user)->with('unidad')->where('correlativo', 'like', $like)->latest('id')->limit(5)->get()
                ->map(fn ($r) => ['title' => $r->correlativo, 'subtitle' => $r->unidad->nombre . ' · ' . $r->fecha->format('d/m/Y'), 'badge' => $r->estado_info[1], 'url' => route('requisiciones.show', $r)])->all();
            if ($reqs) {
                $groups[] = ['title' => 'Requisiciones', 'items' => $reqs];
            }

            if ($almacen) {
                $ingresos = Ingreso::where(fn ($w) => $w->where('correlativo', 'like', $like)->orWhere('orden_compra', 'like', $like)->orWhere('factura', 'like', $like))->latest('id')->limit(5)->get()
                    ->map(fn ($i) => ['title' => $i->correlativo, 'subtitle' => $i->tipo_label . ' · OC ' . ($i->orden_compra ?: '—'), 'badge' => '$' . number_format((float) $i->total, 2), 'url' => route('ingresos.show', $i)])->all();
                if ($ingresos) {
                    $groups[] = ['title' => 'Ingresos', 'items' => $ingresos];
                }
            }
        }

        return response()->json(['query' => $q, 'total' => array_sum(array_map(fn ($g) => count($g['items']), $groups)), 'groups' => $groups]);
    }
}
