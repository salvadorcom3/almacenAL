<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model
{
    public const TIPOS = [
        'compra' => 'Compra',
        'donacion' => 'Donación',
        'devolucion' => 'Devolución de unidad',
        'transferencia' => 'Transferencia',
        'inicial' => 'Inventario inicial',
    ];

    protected $fillable = ['correlativo', 'fecha', 'tipo', 'proveedor_id', 'orden_compra', 'factura', 'acta_recepcion', 'observaciones', 'total', 'user_id'];
    protected $casts = ['fecha' => 'date', 'total' => 'decimal:2'];

    public function detalles() { return $this->hasMany(IngresoDetalle::class); }
    public function proveedor() { return $this->belongsTo(Proveedor::class); }
    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }
    public function getTipoLabelAttribute(): string { return self::TIPOS[$this->tipo] ?? $this->tipo; }
}
