<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\Movimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

/**
 * Inventario perpetuo a costo promedio ponderado.
 * Toda entrada o salida pasa por aquí y deja su línea en el kardex (movimientos) con el saldo resultante.
 * Llamar siempre dentro de DB::transaction().
 */
class Inventario
{
    public static function entrada(int $articuloId, float $cantidad, float $costoUnitario, string $origen, string $documento, Model $referencia, ?string $fecha = null, ?int $unidadId = null): Movimiento
    {
        $articulo = Articulo::lockForUpdate()->findOrFail($articuloId);
        $existencia = (float) $articulo->existencia;
        $valorAnterior = $existencia * (float) $articulo->costo_promedio;

        $nuevaExistencia = round($existencia + $cantidad, 2);
        $nuevoValor = round($valorAnterior + $cantidad * $costoUnitario, 2);
        $nuevoCosto = $nuevaExistencia > 0 ? $nuevoValor / $nuevaExistencia : $costoUnitario;

        $articulo->forceFill(['existencia' => $nuevaExistencia, 'costo_promedio' => round($nuevoCosto, 4)])->save();

        return self::registrar($articulo, 'entrada', $cantidad, $costoUnitario, $origen, $documento, $referencia, $fecha, $unidadId, $nuevoValor);
    }

    public static function salida(int $articuloId, float $cantidad, string $origen, string $documento, Model $referencia, ?string $fecha = null, ?int $unidadId = null): Movimiento
    {
        $articulo = Articulo::lockForUpdate()->findOrFail($articuloId);
        $existencia = (float) $articulo->existencia;

        if ($cantidad > $existencia + 0.0001) {
            throw ValidationException::withMessages([
                'existencia' => "Existencia insuficiente de «{$articulo->nombre}»: hay " . number_format($existencia, 2) . " {$articulo->unidad_medida} y se piden " . number_format($cantidad, 2) . '.',
            ]);
        }

        $costo = (float) $articulo->costo_promedio;
        $nuevaExistencia = round($existencia - $cantidad, 2);
        $articulo->forceFill(['existencia' => $nuevaExistencia])->save();

        return self::registrar($articulo, 'salida', $cantidad, $costo, $origen, $documento, $referencia, $fecha, $unidadId, round($nuevaExistencia * $costo, 2));
    }

    private static function registrar(Articulo $articulo, string $tipo, float $cantidad, float $costo, string $origen, string $documento, Model $referencia, ?string $fecha, ?int $unidadId, float $saldoValor): Movimiento
    {
        return Movimiento::create([
            'articulo_id' => $articulo->id,
            'fecha' => $fecha ?? now()->toDateString(),
            'tipo' => $tipo,
            'origen' => $origen,
            'documento' => $documento,
            'referencia_type' => $referencia::class,
            'referencia_id' => $referencia->getKey(),
            'unidad_id' => $unidadId,
            'cantidad' => $cantidad,
            'costo_unitario' => round($costo, 4),
            'total' => round($cantidad * $costo, 2),
            'saldo_cantidad' => $articulo->existencia,
            'saldo_costo' => $articulo->costo_promedio,
            'saldo_valor' => $saldoValor,
            'user_id' => auth()->id() ?? $referencia->user_id ?? $referencia->despachado_por ?? 1,
        ]);
    }
}
