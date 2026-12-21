<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Articulo;
use App\Models\Especifico;
use App\Services\ExcelInstitucional;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticuloController extends Controller
{
    public const UNIDADES_MEDIDA = ['Unidad', 'Caja', 'Paquete', 'Resma', 'Rollo', 'Galón', 'Litro', 'Frasco', 'Bolsa', 'Par', 'Juego', 'Docena', 'Cartucho', 'Fardo', 'Libra', 'Metro'];

    private const MENSAJES_BARRAS = [
        'codigo_barras.unique' => 'Ese código de barras ya está asignado a otro artículo.',
        'codigo_barras.regex' => 'El código de barras tiene caracteres no válidos.',
        'codigo_barras.required' => 'Falta el código de barras.',
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $articulos = Articulo::with('especifico')
            ->when($q !== '', fn ($w) => $w->where(fn ($s) => $s->where('nombre', 'like', "%{$q}%")->orWhere('codigo', 'like', "%{$q}%")->orWhere('codigo_barras', $q)))
            ->when($request->filled('especifico'), fn ($w) => $w->where('especifico_id', $request->integer('especifico')))
            ->when($request->query('nivel') === 'bajo', fn ($w) => $w->bajoMinimo())
            ->when($request->query('nivel') === 'agotado', fn ($w) => $w->where('existencia', '<=', 0))
            ->when($request->query('estado') !== 'todos', fn ($w) => $w->where('activo', true))
            ->orderBy('codigo')->paginate(25)->withQueryString();

        return view('almacen.articulos.index', [
            'articulos' => $articulos,
            'especificos' => Especifico::where('activo', true)->orderBy('codigo')->get(),
            'unidadesMedida' => self::UNIDADES_MEDIDA,
            'puedeEditar' => in_array(auth()->user()->role, ['admin', 'staff']),
        ]);
    }

    public function store(Request $request)
    {
        $articulo = Articulo::create($this->validar($request));
        ActivityLog::record('almacen', 'create', "Creó el artículo {$articulo->codigo} «{$articulo->nombre}».");

        return back()->with('success', "Artículo {$articulo->codigo} creado.");
    }

    public function update(Request $request, Articulo $articulo)
    {
        $articulo->update($this->validar($request, $articulo));
        ActivityLog::record('almacen', 'update', "Modificó el artículo {$articulo->codigo} «{$articulo->nombre}».");

        return back()->with('success', 'Cambios guardados.');
    }

    /** Captura con lector: pantalla donde se escanea el código de barras de cada producto. */
    public function captura()
    {
        return view('almacen.articulos.captura', [
            'especificos' => Especifico::where('activo', true)->orderBy('codigo')->get(),
            'unidadesMedida' => self::UNIDADES_MEDIDA,
            'sinCodigo' => Articulo::where('activo', true)->whereNull('codigo_barras')->count(),
        ]);
    }

    /** JSON para la captura: ?codigo= busca el artículo escaneado; ?q= lista artículos sin código de barras para asignarlo. */
    public function buscarCodigo(Request $request)
    {
        if ($request->has('q')) {
            $q = mb_substr(trim((string) $request->query('q')), 0, 60);
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $candidatos = Articulo::where('activo', true)->whereNull('codigo_barras')
                ->when($q !== '', fn ($w) => $w->where(fn ($s) => $s->where('nombre', 'like', $like)->orWhere('codigo', 'like', $like)))
                ->orderBy('codigo')->limit(15)->get(['id', 'codigo', 'nombre', 'unidad_medida']);

            return response()->json(['candidatos' => $candidatos]);
        }

        $codigo = Articulo::normalizarCodigo($request->query('codigo'));
        if ($codigo === '' || mb_strlen($codigo) > 64) {
            return response()->json(['encontrado' => false, 'codigo' => $codigo, 'error' => 'Código vacío o demasiado largo.'], 422);
        }
        $a = Articulo::with('especifico')->porCodigo($codigo)->first();

        return response()->json($a ? ['encontrado' => true, 'codigo' => $codigo, 'articulo' => [
            'id' => $a->id, 'codigo' => $a->codigo, 'codigo_barras' => $a->codigo_barras, 'nombre' => $a->nombre,
            'especifico' => $a->especifico->codigo, 'unidad_medida' => $a->unidad_medida, 'ubicacion' => $a->ubicacion,
            'existencia' => number_format((float) $a->existencia, 2), 'nivel' => $a->nivel, 'activo' => $a->activo,
            'url' => route('articulos.show', $a),
        ]] : ['encontrado' => false, 'codigo' => $codigo]);
    }

    /** Asigna a un artículo existente el código de barras leído con el lector. */
    public function asignarCodigo(Request $request, Articulo $articulo)
    {
        $request->merge(['codigo_barras' => Articulo::normalizarCodigo($request->input('codigo_barras'))]);
        $data = $request->validate(['codigo_barras' => $this->reglasCodigoBarras($articulo, true)], self::MENSAJES_BARRAS, ['codigo_barras' => 'código de barras']);
        $anterior = $articulo->codigo_barras;
        $articulo->update(['codigo_barras' => $data['codigo_barras']]);
        ActivityLog::record('almacen', 'update', "Asignó el código de barras {$data['codigo_barras']} al artículo {$articulo->codigo}" . ($anterior ? " (antes {$anterior})." : '.'));

        return back()->with('success', "Código {$data['codigo_barras']} asignado a {$articulo->codigo} · {$articulo->nombre}.");
    }

    public function show(Request $request, Articulo $articulo)
    {
        [$desde, $hasta] = $this->rango($request);
        $movimientos = $articulo->movimientos()->with(['unidad', 'usuario'])->whereBetween('fecha', [$desde, $hasta])->orderBy('id')->get();
        $saldoInicial = $articulo->movimientos()->where('fecha', '<', $desde)->orderByDesc('id')->first();

        $barcode = (new \Picqer\Barcode\BarcodeGeneratorSVG())->getBarcode($articulo->codigo, \Picqer\Barcode\BarcodeGeneratorSVG::TYPE_CODE_128, 1.6, 48);

        return view('almacen.articulos.show', [
            'articulo' => $articulo->load('especifico'),
            'movimientos' => $movimientos,
            'saldoInicial' => $saldoInicial,
            'desde' => $desde, 'hasta' => $hasta,
            'barcode' => $barcode,
            'especificos' => Especifico::where('activo', true)->orderBy('codigo')->get(),
            'unidadesMedida' => self::UNIDADES_MEDIDA,
        ]);
    }

    public function kardexExcel(Request $request, Articulo $articulo)
    {
        [$desde, $hasta] = $this->rango($request);
        $filas = $articulo->movimientos()->with('unidad')->whereBetween('fecha', [$desde, $hasta])->orderBy('id')->get()->map(fn ($m) => [
            $m->fecha->format('d/m/Y'), $m->documento, $m->unidad?->nombre ?? ucfirst($m->origen),
            $m->tipo === 'entrada' ? (float) $m->cantidad : null, $m->tipo === 'salida' ? (float) $m->cantidad : null,
            (float) $m->costo_unitario, (float) $m->total, (float) $m->saldo_cantidad, (float) $m->saldo_costo, (float) $m->saldo_valor,
        ]);

        return ExcelInstitucional::descargar(
            "Kardex {$articulo->codigo}", "{$articulo->nombre} ({$articulo->unidad_medida}) · del " . date('d/m/Y', strtotime($desde)) . ' al ' . date('d/m/Y', strtotime($hasta)),
            ['Fecha' => 'texto', 'Documento' => 'texto', 'Unidad / origen' => 'texto', 'Entrada' => 'numero', 'Salida' => 'numero', 'Costo unitario' => 'costo', 'Total' => 'moneda', 'Saldo cantidad' => 'numero', 'Costo promedio' => 'costo', 'Saldo valor' => 'moneda'],
            $filas, 'kardex_' . $articulo->codigo
        );
    }

    public function kardexPdf(Request $request, Articulo $articulo)
    {
        [$desde, $hasta] = $this->rango($request);
        $movimientos = $articulo->movimientos()->with('unidad')->whereBetween('fecha', [$desde, $hasta])->orderBy('id')->get();
        ActivityLog::record('almacen', 'export', "Imprimió el kardex de {$articulo->codigo}.");

        return Pdf::loadView('almacen.pdf.kardex', compact('articulo', 'movimientos', 'desde', 'hasta'))->setPaper('letter', 'landscape')
            ->stream("kardex_{$articulo->codigo}.pdf");
    }

    private function rango(Request $request): array
    {
        $desde = $request->date('desde')?->toDateString() ?? now()->startOfYear()->toDateString();
        $hasta = $request->date('hasta')?->toDateString() ?? now()->toDateString();

        return [$desde, $hasta];
    }

    /** El código de barras es único y no puede coincidir con el código del sistema de otro artículo. */
    private function reglasCodigoBarras(?Articulo $articulo, bool $requerido = false): array
    {
        return [$requerido ? 'required' : 'nullable', 'string', 'max:64', 'regex:/^[\x20-\x7E]+$/',
            Rule::unique('articulos', 'codigo_barras')->ignore($articulo),
            function ($attr, $valor, $fail) use ($articulo) {
                if (Articulo::where('codigo', mb_strtoupper($valor))->when($articulo, fn ($w) => $w->whereKeyNot($articulo->id))->exists()) {
                    $fail('Ese código de barras coincide con el código del sistema de otro artículo.');
                }
            }];
    }

    private function validar(Request $request, ?Articulo $articulo = null): array
    {
        $request->merge(['codigo_barras' => Articulo::normalizarCodigo($request->input('codigo_barras')) ?: null]);
        $data = $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('articulos')->ignore($articulo)],
            'codigo_barras' => $this->reglasCodigoBarras($articulo),
            'nombre' => ['required', 'string', 'max:200'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'especifico_id' => ['required', 'exists:especificos,id'],
            'unidad_medida' => ['required', Rule::in(self::UNIDADES_MEDIDA)],
            'ubicacion' => ['nullable', 'string', 'max:60'],
            'stock_minimo' => ['required', 'numeric', 'min:0'],
            'stock_maximo' => ['required', 'numeric', 'min:0', 'gte:stock_minimo'],
        ], self::MENSAJES_BARRAS, ['codigo_barras' => 'código de barras', 'especifico_id' => 'específico', 'stock_maximo' => 'existencia máxima', 'stock_minimo' => 'existencia mínima']);
        $data['codigo'] = mb_strtoupper($data['codigo']);
        if (Articulo::where('codigo_barras', $data['codigo'])->when($articulo, fn ($w) => $w->whereKeyNot($articulo->id))->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['codigo' => 'Ese código ya es el código de barras de otro artículo.']);
        }
        $data['activo'] = $articulo ? $request->boolean('activo') : true;

        return $data;
    }
}
