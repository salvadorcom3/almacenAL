<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Articulo;
use App\Models\Especifico;
use App\Models\Ingreso;
use App\Models\Proveedor;
use App\Models\Requisicion;
use App\Models\Unidad;
use App\Models\User;
use App\Services\Correlativo;
use App\Services\Inventario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Datos de demostración del almacén. Los específicos son referencia del rubro 541 del clasificador
 * presupuestario: verificarlos con la Unidad Financiera Institucional antes de producción.
 */
class AlmacenSeeder extends Seeder
{
    public function run(): void
    {
        $especificos = [
            '54101' => 'Productos alimenticios para personas',
            '54104' => 'Productos textiles y vestuarios',
            '54105' => 'Productos de papel y cartón',
            '54107' => 'Productos químicos',
            '54110' => 'Combustibles y lubricantes',
            '54112' => 'Minerales metálicos y productos derivados',
            '54114' => 'Materiales de oficina',
            '54115' => 'Materiales informáticos',
            '54118' => 'Herramientas, repuestos y accesorios',
            '54119' => 'Materiales eléctricos',
            '54199' => 'Bienes de uso y consumo diversos',
        ];
        foreach ($especificos as $codigo => $nombre) {
            Especifico::updateOrCreate(['codigo' => $codigo], ['nombre' => $nombre, 'activo' => true]);
        }
        $esp = Especifico::pluck('id', 'codigo');

        $unidades = [
            'GA' => 'Gerencia Administrativa',
            'DTI' => 'Dirección de Tecnologías de la Información',
            'COM' => 'Dirección de Comunicaciones',
            'SG' => 'Servicios Generales',
            'RRHH' => 'Gerencia de Recursos Humanos',
            'UACI' => 'Unidad de Compras Públicas',
        ];
        foreach ($unidades as $codigo => $nombre) {
            Unidad::updateOrCreate(['codigo' => $codigo], ['nombre' => $nombre, 'activo' => true]);
        }
        $u = Unidad::pluck('id', 'codigo');

        $usuarios = [
            ['admin@gob.sv', null, null, null, 'admin', 'GA'],
            ['guardalmacen@gob.sv', 'Carlos Ernesto Rivas', 'guardalmacen', 'Almacen2026!', 'staff', 'GA'],
            ['jefe.dti@gob.sv', 'Ana Gabriela Martínez', 'jefe.dti', 'Jefe2026!', 'operator', 'DTI'],
            ['solicitante.dti@gob.sv', 'Luis Alberto Henríquez', 'solicitante', 'Solicita2026!', 'user', 'DTI'],
            ['jefe.com@gob.sv', 'María José Flores', 'jefe.com', 'Jefe2026!', 'operator', 'COM'],
            ['staff@gob.sv', null, null, null, 'user', 'SG'],
        ];
        foreach ($usuarios as [$correo, $nombre, $usuario, $clave, $rol, $unidad]) {
            $datos = ['role' => $rol, 'unidad_id' => $u[$unidad], 'department' => $unidades[$unidad], 'is_active' => true];
            if ($nombre) {
                $datos += ['name' => $nombre, 'username' => $usuario, 'password' => Hash::make($clave), 'email_verified_at' => now()];
            }
            User::updateOrCreate(['email' => $correo], $datos);
        }
        Unidad::where('codigo', 'DTI')->update(['jefe_id' => User::where('email', 'jefe.dti@gob.sv')->value('id')]);
        Unidad::where('codigo', 'COM')->update(['jefe_id' => User::where('email', 'jefe.com@gob.sv')->value('id')]);

        $proveedores = [
            ['Distribuidora Escolar y de Oficina, S.A. de C.V.', '0614-010101-101-1', '123456-7', 'Roberto Cáceres'],
            ['Tecnología e Insumos, S.A. de C.V.', '0614-020202-102-2', '234567-8', 'Patricia Linares'],
            ['Químicos y Limpieza Industrial, S.A. de C.V.', '0614-030303-103-3', '345678-9', 'Jorge Mejía'],
            ['Ferretería El Constructor, S.A. de C.V.', '0614-040404-104-4', '456789-0', 'Sandra Portillo'],
        ];
        foreach ($proveedores as [$nombre, $nit, $nrc, $contacto]) {
            Proveedor::updateOrCreate(['nombre' => $nombre], ['nit' => $nit, 'nrc' => $nrc, 'contacto' => $contacto, 'telefono' => '2222-' . rand(1000, 9999), 'activo' => true]);
        }

        // [específico, nombre, unidad de medida, ubicación, mínimo, máximo, existencia inicial, costo]
        $articulos = [
            ['54105', 'Papel bond carta 75 g', 'Resma', 'A-1', 40, 300, 180, 3.85],
            ['54105', 'Papel bond oficio 75 g', 'Resma', 'A-1', 20, 150, 60, 4.60],
            ['54105', 'Papel higiénico jumbo', 'Rollo', 'C-2', 50, 400, 220, 2.15],
            ['54105', 'Toalla de papel para manos', 'Paquete', 'C-2', 30, 200, 25, 3.40],
            ['54105', 'Folder manila tamaño carta', 'Caja', 'A-3', 10, 60, 32, 7.90],
            ['54114', 'Bolígrafo tinta azul', 'Caja', 'A-2', 15, 100, 48, 2.75],
            ['54114', 'Bolígrafo tinta negra', 'Caja', 'A-2', 10, 80, 9, 2.75],
            ['54114', 'Grapas estándar 26/6', 'Caja', 'A-2', 20, 120, 75, 0.95],
            ['54114', 'Clips metálicos No. 1', 'Caja', 'A-2', 20, 120, 64, 0.60],
            ['54114', 'Marcador para pizarra (juego de 4)', 'Juego', 'A-4', 10, 60, 18, 4.25],
            ['54114', 'Libreta rayada tamaño carta', 'Unidad', 'A-4', 25, 150, 90, 1.35],
            ['54114', 'Cinta adhesiva transparente', 'Rollo', 'A-4', 20, 100, 0, 0.85],
            ['54115', 'Tóner HP 26A negro', 'Cartucho', 'B-1', 4, 30, 12, 68.50],
            ['54115', 'Tóner HP 58A negro', 'Cartucho', 'B-1', 4, 30, 3, 74.90],
            ['54115', 'Mouse óptico USB', 'Unidad', 'B-2', 5, 40, 22, 6.80],
            ['54115', 'Teclado USB en español', 'Unidad', 'B-2', 5, 40, 14, 11.25],
            ['54115', 'Memoria USB 64 GB', 'Unidad', 'B-2', 5, 30, 10, 9.90],
            ['54107', 'Desinfectante multiusos', 'Galón', 'C-1', 15, 80, 40, 5.40],
            ['54107', 'Jabón líquido para manos', 'Galón', 'C-1', 10, 60, 8, 6.95],
            ['54107', 'Cloro al 5 %', 'Galón', 'C-1', 10, 60, 36, 3.20],
            ['54101', 'Café molido 400 g', 'Bolsa', 'D-1', 20, 120, 55, 4.75],
            ['54101', 'Azúcar 1 kg', 'Bolsa', 'D-1', 15, 100, 40, 1.10],
            ['54101', 'Agua purificada en garrafón', 'Unidad', 'D-2', 30, 150, 70, 2.00],
            ['54119', 'Foco LED 12 W', 'Unidad', 'E-1', 20, 100, 45, 2.60],
            ['54119', 'Extensión eléctrica 3 m', 'Unidad', 'E-1', 5, 30, 11, 5.50],
            ['54118', 'Cinta métrica 5 m', 'Unidad', 'E-2', 2, 15, 6, 4.10],
        ];
        $contador = [];
        foreach ($articulos as [$e, $nombre, $um, $ubic, $min, $max]) {
            $contador[$e] = ($contador[$e] ?? 0) + 1;
            Articulo::updateOrCreate(['nombre' => $nombre], [
                'codigo' => $e . '-' . str_pad((string) $contador[$e], 4, '0', STR_PAD_LEFT),
                'especifico_id' => $esp[$e], 'unidad_medida' => $um, 'ubicacion' => 'Estante ' . $ubic,
                'stock_minimo' => $min, 'stock_maximo' => $max, 'activo' => true,
            ]);
        }

        if (Ingreso::exists()) {
            return; // El movimiento de demostración se carga una sola vez
        }

        $guardalmacen = User::where('email', 'guardalmacen@gob.sv')->first();
        $jefe = User::where('email', 'jefe.dti@gob.sv')->first();
        $solicitante = User::where('email', 'solicitante.dti@gob.sv')->first();
        $jefeCom = User::where('email', 'jefe.com@gob.sv')->first();
        auth()->setUser($guardalmacen);

        DB::transaction(function () use ($articulos, $guardalmacen, $jefe, $solicitante, $jefeCom, $u) {
            // 1. Inventario inicial (al inicio del año)
            $inicio = now()->startOfYear()->toDateString();
            $ingreso = Ingreso::create(['correlativo' => Correlativo::siguiente(Ingreso::class, 'ING'), 'fecha' => $inicio, 'tipo' => 'inicial',
                'observaciones' => 'Carga del inventario físico al inicio del ejercicio.', 'user_id' => $guardalmacen->id]);
            $total = 0;
            foreach ($articulos as [$e, $nombre, , , , , $existencia, $costo]) {
                if ($existencia <= 0) continue;
                $a = Articulo::where('nombre', $nombre)->first();
                $ingreso->detalles()->create(['articulo_id' => $a->id, 'cantidad' => $existencia, 'costo_unitario' => $costo, 'subtotal' => round($existencia * $costo, 2)]);
                Inventario::entrada($a->id, $existencia, $costo, 'ingreso', $ingreso->correlativo, $ingreso, $inicio);
                $total += round($existencia * $costo, 2);
            }
            $ingreso->update(['total' => $total]);

            // 2. Compra por orden de compra (cambia el costo promedio)
            $fechaCompra = now()->subDays(12)->toDateString();
            $compra = Ingreso::create(['correlativo' => Correlativo::siguiente(Ingreso::class, 'ING'), 'fecha' => $fechaCompra, 'tipo' => 'compra',
                'proveedor_id' => Proveedor::where('nombre', 'like', 'Distribuidora%')->value('id'), 'orden_compra' => 'OC-' . now()->year . '-0145',
                'factura' => 'CCF-00087321', 'acta_recepcion' => 'AR-' . now()->year . '-031', 'user_id' => $guardalmacen->id]);
            $total = 0;
            foreach ([['Papel bond carta 75 g', 120, 3.95], ['Bolígrafo tinta azul', 30, 2.90], ['Cinta adhesiva transparente', 60, 0.80], ['Libreta rayada tamaño carta', 50, 1.40]] as [$nombre, $cant, $costo]) {
                $a = Articulo::where('nombre', $nombre)->first();
                $compra->detalles()->create(['articulo_id' => $a->id, 'cantidad' => $cant, 'costo_unitario' => $costo, 'subtotal' => round($cant * $costo, 2)]);
                Inventario::entrada($a->id, $cant, $costo, 'ingreso', $compra->correlativo, $compra, $fechaCompra);
                $total += round($cant * $costo, 2);
            }
            $compra->update(['total' => $total]);

            // 3. Requisiciones en distintos estados
            $crear = function (User $quien, string $justificacion, array $lineas, string $estado, int $dias) {
                $r = Requisicion::create(['correlativo' => Correlativo::siguiente(Requisicion::class, 'REQ'), 'fecha' => now()->subDays($dias)->toDateString(),
                    'unidad_id' => $quien->unidad_id, 'solicitante_id' => $quien->id, 'justificacion' => $justificacion, 'estado' => $estado]);
                $r->forceFill(['created_at' => now()->subDays($dias)->setTime(8, 30)])->save();
                foreach ($lineas as [$nombre, $cant]) {
                    $r->detalles()->create(['articulo_id' => Articulo::where('nombre', $nombre)->value('id'), 'cantidad_solicitada' => $cant]);
                }
                return $r;
            };

            $r1 = $crear($solicitante, 'Materiales de oficina para el trimestre del área de soporte técnico.', [['Papel bond carta 75 g', 20], ['Bolígrafo tinta azul', 4], ['Tóner HP 26A negro', 2], ['Mouse óptico USB', 3]], 'enviada', 8);
            foreach ($r1->detalles as $d) $d->update(['cantidad_aprobada' => $d->cantidad_solicitada]);
            $r1->update(['estado' => 'aprobada', 'aprobado_por' => $jefe->id, 'aprobado_at' => now()->subDays(7)->setTime(10, 15)]);
            $tot = 0;
            foreach ($r1->detalles as $d) {
                $m = Inventario::salida($d->articulo_id, (float) $d->cantidad_aprobada, 'requisicion', $r1->correlativo, $r1, now()->subDays(6)->toDateString(), $r1->unidad_id);
                $d->update(['cantidad_despachada' => $d->cantidad_aprobada, 'costo_unitario' => $m->costo_unitario, 'subtotal' => $m->total]);
                $tot += (float) $m->total;
            }
            $r1->update(['estado' => 'despachada', 'despachado_por' => $guardalmacen->id, 'despachado_at' => now()->subDays(6)->setTime(14, 40), 'recibido_por' => $solicitante->name, 'total' => $tot]);

            $r2 = $crear($jefeCom, 'Insumos para la cobertura de la sesión plenaria.', [['Memoria USB 64 GB', 4], ['Café molido 400 g', 6], ['Agua purificada en garrafón', 10]], 'aprobada', 2);
            foreach ($r2->detalles as $d) $d->update(['cantidad_aprobada' => $d->cantidad_solicitada]);
            $r2->update(['aprobado_por' => $jefeCom->id, 'aprobado_at' => now()->subDays(2)->setTime(11, 5)]);

            $crear($solicitante, 'Reposición de insumos de limpieza y tóner para impresoras del tercer nivel.', [['Tóner HP 58A negro', 2], ['Jabón líquido para manos', 3], ['Papel higiénico jumbo', 24]], 'enviada', 0);

            $r4 = $crear($solicitante, 'Teclados adicionales para capacitación.', [['Teclado USB en español', 10]], 'rechazada', 15);
            $r4->update(['aprobado_por' => $jefe->id, 'aprobado_at' => now()->subDays(14)->setTime(9, 20), 'motivo_rechazo' => 'La capacitación se reprogramó; solicitar nuevamente con la fecha confirmada.']);

            AppNotification::notify($jefe->id, 'Requisición por aprobar', "{$solicitante->name} solicita materiales.", 'warning', null, route('requisiciones.index', ['estado' => 'enviada']));
            AppNotification::notify($guardalmacen->id, 'Despachar requisición', 'Requisición aprobada de la Dirección de Comunicaciones.', 'info', null, route('requisiciones.index', ['estado' => 'aprobada']));
        });

        $this->command?->info('✅ Datos de demostración del almacén cargados.');
    }
}
