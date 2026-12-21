<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Especifico;
use App\Models\Proveedor;
use App\Models\Unidad;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Configuración del almacén: unidades organizativas, específicos de gasto y proveedores (patrón catálogos del kit). */
class CatalogoController extends Controller
{
    public const TIPOS = ['unidades', 'especificos', 'proveedores'];

    private const DEF = [
        'unidades' => ['modelo' => Unidad::class, 'titulo' => 'Unidades organizativas', 'singular' => 'unidad', 'admin' => true,
            'sub' => 'Dependencias que solicitan materiales y su jefatura aprobadora.'],
        'especificos' => ['modelo' => Especifico::class, 'titulo' => 'Específicos de gasto', 'singular' => 'específico', 'admin' => true,
            'sub' => 'Objetos específicos del clasificador presupuestario (rubro 541, bienes de uso y consumo).'],
        'proveedores' => ['modelo' => Proveedor::class, 'titulo' => 'Proveedores', 'singular' => 'proveedor', 'admin' => false,
            'sub' => 'Empresas que entregan bienes al almacén.'],
    ];

    public function index(string $tipo)
    {
        $def = self::DEF[$tipo];
        $orden = $tipo === 'proveedores' ? 'nombre' : 'codigo';

        return view('almacen.configuracion', [
            'tipo' => $tipo, 'def' => $def, 'tipos' => self::DEF,
            'items' => $def['modelo']::query()->when($tipo === 'unidades', fn ($q) => $q->with('jefe')->withCount('usuarios'))->orderBy($orden)->get(),
            'jefes' => $tipo === 'unidades' ? User::whereIn('role', ['operator', 'admin'])->where('is_active', true)->orderBy('name')->get() : collect(),
            'editable' => !$def['admin'] || auth()->user()->isAdmin(),
        ]);
    }

    public function store(Request $request, string $tipo)
    {
        $def = $this->def($tipo);
        $item = $def['modelo']::create($this->validar($request, $tipo) + ['activo' => true]);
        ActivityLog::record('configuracion', 'create', "Agregó {$def['singular']} «" . ($item->nombre) . '».');

        return back()->with('success', ucfirst($def['singular']) . ' agregado.');
    }

    public function update(Request $request, string $tipo, int $id)
    {
        $def = $this->def($tipo);
        $item = $def['modelo']::findOrFail($id);
        $item->update($this->validar($request, $tipo, $id) + ['activo' => $request->boolean('activo')]);
        ActivityLog::record('configuracion', 'update', "Modificó {$def['singular']} «{$item->nombre}».");

        return back()->with('success', 'Cambios guardados.');
    }

    private function def(string $tipo): array
    {
        $def = self::DEF[$tipo];
        abort_if($def['admin'] && !auth()->user()->isAdmin(), 403, 'Solo la administración modifica este catálogo.');

        return $def;
    }

    private function validar(Request $request, string $tipo, ?int $id = null): array
    {
        return match ($tipo) {
            'unidades' => $request->validate([
                'codigo' => ['required', 'string', 'max:20', Rule::unique('unidades')->ignore($id)],
                'nombre' => ['required', 'string', 'max:160'],
                'jefe_id' => ['nullable', 'exists:users,id'],
            ]),
            'especificos' => $request->validate([
                'codigo' => ['required', 'digits:5', Rule::unique('especificos')->ignore($id)],
                'nombre' => ['required', 'string', 'max:160'],
            ]),
            'proveedores' => $request->validate([
                'nombre' => ['required', 'string', 'max:160'],
                'nit' => ['nullable', 'string', 'max:20'],
                'nrc' => ['nullable', 'string', 'max:20'],
                'contacto' => ['nullable', 'string', 'max:120'],
                'telefono' => ['nullable', 'string', 'max:30'],
                'correo' => ['nullable', 'email', 'max:120'],
            ]),
        };
    }
}
