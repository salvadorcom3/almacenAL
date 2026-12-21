<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Articulo;
use App\Models\Requisicion;
use App\Services\AvisosAlmacen;
use App\Services\Correlativo;
use App\Services\Inventario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Requisición de materiales: la unidad solicita → el jefe de la unidad aprueba (puede reducir cantidades)
 * → el guardalmacén despacha contra existencia a costo promedio → queda el comprobante firmado.
 */
class RequisicionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $requisiciones = Requisicion::visiblePara($user)->with(['unidad', 'solicitante'])->withCount('detalles')
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->query('estado')))
            ->when($request->filled('q'), fn ($q) => $q->where('correlativo', 'like', '%' . $request->query('q') . '%'))
            ->latest('id')->paginate(20)->withQueryString();

        return view('almacen.requisiciones.index', ['requisiciones' => $requisiciones, 'estados' => Requisicion::ESTADOS]);
    }

    public function create(Request $request)
    {
        if (!$request->user()->unidad_id) {
            return redirect()->route('requisiciones.index')->with('error', 'Tu usuario no tiene unidad organizativa asignada. Pide a la administración que la configure.');
        }

        return view('almacen.requisiciones.create', [
            'articulos' => Articulo::with('especifico')->where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user->unidad_id, 422, 'Usuario sin unidad organizativa.');
        $data = $request->validate([
            'justificacion' => ['required', 'string', 'min:10', 'max:1000'],
            'lineas' => ['required', 'array', 'min:1', 'max:50'],
            'lineas.*.articulo_id' => ['required', 'distinct', 'exists:articulos,id'],
            'lineas.*.cantidad' => ['required', 'numeric', 'gt:0', 'max:100000'],
        ], ['lineas.required' => 'Agrega al menos un artículo.', 'lineas.*.articulo_id.distinct' => 'Hay un artículo repetido.']);

        $requisicion = DB::transaction(function () use ($data, $user) {
            $r = Requisicion::create([
                'correlativo' => Correlativo::siguiente(Requisicion::class, 'REQ'),
                'fecha' => now()->toDateString(),
                'unidad_id' => $user->unidad_id,
                'solicitante_id' => $user->id,
                'justificacion' => $data['justificacion'],
                'estado' => 'enviada',
            ]);
            foreach ($data['lineas'] as $l) {
                $r->detalles()->create(['articulo_id' => $l['articulo_id'], 'cantidad_solicitada' => $l['cantidad']]);
            }

            return $r;
        });

        ActivityLog::record('almacen', 'create', "Envió la requisición {$requisicion->correlativo} de {$requisicion->unidad->nombre}.");
        AvisosAlmacen::requisicionEnviada($requisicion);

        return redirect()->route('requisiciones.show', $requisicion)->with('success', "Requisición {$requisicion->correlativo} enviada a aprobación.");
    }

    public function show(Request $request, Requisicion $requisicion)
    {
        $this->autorizarVer($request, $requisicion);

        return view('almacen.requisiciones.show', [
            'r' => $requisicion->load(['detalles.articulo', 'unidad', 'solicitante', 'aprobador', 'despachador']),
            'user' => $request->user(),
        ]);
    }

    public function aprobar(Request $request, Requisicion $requisicion)
    {
        abort_unless($requisicion->puedeAprobar($request->user()), 403);
        $data = $request->validate(['aprobada' => ['required', 'array'], 'aprobada.*' => ['required', 'numeric', 'min:0']]);

        DB::transaction(function () use ($requisicion, $data, $request) {
            foreach ($requisicion->detalles as $d) {
                $d->update(['cantidad_aprobada' => min((float) ($data['aprobada'][$d->id] ?? 0), (float) $d->cantidad_solicitada)]);
            }
            abort_if($requisicion->detalles()->where('cantidad_aprobada', '>', 0)->doesntExist(), 422, 'Aprueba al menos una línea o rechaza la requisición.');
            $requisicion->update(['estado' => 'aprobada', 'aprobado_por' => $request->user()->id, 'aprobado_at' => now()]);
        });

        ActivityLog::record('almacen', 'update', "Aprobó la requisición {$requisicion->correlativo}.");
        AvisosAlmacen::requisicionAprobada($requisicion);

        return back()->with('success', 'Requisición aprobada y enviada al almacén.');
    }

    public function rechazar(Request $request, Requisicion $requisicion)
    {
        abort_unless($requisicion->puedeAprobar($request->user()), 403);
        $data = $request->validate(['motivo_rechazo' => ['required', 'string', 'min:5', 'max:500']], [], ['motivo_rechazo' => 'motivo']);
        $requisicion->update(['estado' => 'rechazada', 'motivo_rechazo' => $data['motivo_rechazo'], 'aprobado_por' => $request->user()->id, 'aprobado_at' => now()]);

        ActivityLog::record('almacen', 'update', "Rechazó la requisición {$requisicion->correlativo}: {$data['motivo_rechazo']}");
        AvisosAlmacen::requisicionRechazada($requisicion);

        return back()->with('success', 'Requisición rechazada; se avisó al solicitante.');
    }

    public function despachar(Request $request, Requisicion $requisicion)
    {
        abort_unless($requisicion->puedeDespachar($request->user()), 403);
        $data = $request->validate([
            'despachada' => ['required', 'array'],
            'despachada.*' => ['required', 'numeric', 'min:0'],
            'recibido_por' => ['required', 'string', 'max:120'],
        ], [], ['recibido_por' => 'nombre de quien recibe']);

        DB::transaction(function () use ($requisicion, $data, $request) {
            $total = 0;
            foreach ($requisicion->detalles as $d) {
                $cantidad = min((float) ($data['despachada'][$d->id] ?? 0), (float) $d->cantidad_aprobada);
                if ($cantidad <= 0) {
                    $d->update(['cantidad_despachada' => 0, 'costo_unitario' => 0, 'subtotal' => 0]);
                    continue;
                }
                $mov = Inventario::salida($d->articulo_id, $cantidad, 'requisicion', $requisicion->correlativo, $requisicion, null, $requisicion->unidad_id);
                $d->update(['cantidad_despachada' => $cantidad, 'costo_unitario' => $mov->costo_unitario, 'subtotal' => $mov->total]);
                $total += (float) $mov->total;
            }
            abort_if($total <= 0, 422, 'No se despachó ninguna cantidad.');
            $requisicion->update(['estado' => 'despachada', 'despachado_por' => $request->user()->id, 'despachado_at' => now(), 'recibido_por' => $data['recibido_por'], 'total' => $total]);
        });

        ActivityLog::record('almacen', 'update', "Despachó la requisición {$requisicion->correlativo} por $" . number_format((float) $requisicion->total, 2) . '.');
        AvisosAlmacen::requisicionDespachada($requisicion);
        AvisosAlmacen::revisarMinimos($requisicion->detalles->pluck('articulo_id')->all());

        return back()->with('success', 'Despacho registrado y descargado del inventario.');
    }

    public function anular(Request $request, Requisicion $requisicion)
    {
        abort_unless($requisicion->puedeAnular($request->user()), 403);
        $requisicion->update(['estado' => 'anulada']);
        ActivityLog::record('almacen', 'update', "Anuló la requisición {$requisicion->correlativo}.");

        return back()->with('success', 'Requisición anulada.');
    }

    public function pdf(Request $request, Requisicion $requisicion)
    {
        $this->autorizarVer($request, $requisicion);

        return Pdf::loadView('almacen.pdf.requisicion', ['r' => $requisicion->load(['detalles.articulo', 'unidad', 'solicitante', 'aprobador', 'despachador'])])
            ->setPaper('letter')->stream("requisicion_{$requisicion->correlativo}.pdf");
    }

    private function autorizarVer(Request $request, Requisicion $requisicion): void
    {
        abort_unless(Requisicion::visiblePara($request->user())->whereKey($requisicion->id)->exists(), 403);
    }
}
