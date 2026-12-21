<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Articulo;
use App\Models\Ingreso;
use App\Models\Proveedor;
use App\Services\Correlativo;
use App\Services\Inventario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Ingresos al almacén con su acta de recepción. Cada línea entra al kardex a su costo de adquisición. */
class IngresoController extends Controller
{
    public function index(Request $request)
    {
        $ingresos = Ingreso::with(['proveedor', 'usuario'])->withCount('detalles')
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo', $request->query('tipo')))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('correlativo', 'like', '%' . $request->query('q') . '%')
                ->orWhere('orden_compra', 'like', '%' . $request->query('q') . '%')->orWhere('factura', 'like', '%' . $request->query('q') . '%')))
            ->latest('id')->paginate(20)->withQueryString();

        return view('almacen.ingresos.index', ['ingresos' => $ingresos, 'tipos' => Ingreso::TIPOS]);
    }

    public function create()
    {
        return view('almacen.ingresos.create', [
            'tipos' => Ingreso::TIPOS,
            'proveedores' => Proveedor::where('activo', true)->orderBy('nombre')->get(),
            'articulos' => Articulo::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'fecha' => ['required', 'date', 'before_or_equal:today'],
            'tipo' => ['required', Rule::in(array_keys(Ingreso::TIPOS))],
            'proveedor_id' => ['nullable', 'required_if:tipo,compra', 'exists:proveedores,id'],
            'orden_compra' => ['nullable', 'required_if:tipo,compra', 'string', 'max:40'],
            'factura' => ['nullable', 'string', 'max:40'],
            'acta_recepcion' => ['nullable', 'string', 'max:40'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
            'lineas' => ['required', 'array', 'min:1'],
            'lineas.*.articulo_id' => ['required', 'distinct', 'exists:articulos,id'],
            'lineas.*.cantidad' => ['required', 'numeric', 'gt:0'],
            'lineas.*.costo_unitario' => ['required', 'numeric', 'min:0'],
        ], [
            'lineas.required' => 'Agrega al menos un artículo.',
            'lineas.*.articulo_id.distinct' => 'Un artículo está repetido; une las cantidades en una sola línea.',
        ], ['proveedor_id' => 'proveedor', 'orden_compra' => 'orden de compra']);

        $ingreso = DB::transaction(function () use ($data) {
            $ingreso = Ingreso::create([
                'correlativo' => Correlativo::siguiente(Ingreso::class, 'ING'),
                'user_id' => auth()->id(),
            ] + collect($data)->except('lineas')->all());

            $total = 0;
            foreach ($data['lineas'] as $l) {
                $subtotal = round($l['cantidad'] * $l['costo_unitario'], 2);
                $ingreso->detalles()->create(['articulo_id' => $l['articulo_id'], 'cantidad' => $l['cantidad'], 'costo_unitario' => $l['costo_unitario'], 'subtotal' => $subtotal]);
                Inventario::entrada((int) $l['articulo_id'], (float) $l['cantidad'], (float) $l['costo_unitario'], 'ingreso', $ingreso->correlativo, $ingreso, $data['fecha']);
                $total += $subtotal;
            }
            $ingreso->update(['total' => $total]);

            return $ingreso;
        });

        ActivityLog::record('almacen', 'create', "Registró el ingreso {$ingreso->correlativo} ({$ingreso->tipo_label}) por $" . number_format((float) $ingreso->total, 2) . '.');

        return redirect()->route('ingresos.show', $ingreso)->with('success', "Ingreso {$ingreso->correlativo} registrado y cargado al inventario.");
    }

    public function show(Ingreso $ingreso)
    {
        return view('almacen.ingresos.show', ['ingreso' => $ingreso->load(['detalles.articulo.especifico', 'proveedor', 'usuario'])]);
    }

    public function pdf(Ingreso $ingreso)
    {
        return Pdf::loadView('almacen.pdf.ingreso', ['ingreso' => $ingreso->load(['detalles.articulo.especifico', 'proveedor', 'usuario'])])
            ->setPaper('letter')->stream("acta_recepcion_{$ingreso->correlativo}.pdf");
    }
}
