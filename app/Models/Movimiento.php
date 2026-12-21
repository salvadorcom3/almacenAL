<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Línea del kardex. Se escribe solo desde App\Services\Inventario. */
class Movimiento extends Model
{
    protected $fillable = ['articulo_id', 'fecha', 'tipo', 'origen', 'documento', 'referencia_type', 'referencia_id', 'unidad_id', 'cantidad', 'costo_unitario', 'total', 'saldo_cantidad', 'saldo_costo', 'saldo_valor', 'user_id'];
    protected $casts = ['fecha' => 'date', 'cantidad' => 'decimal:2', 'costo_unitario' => 'decimal:4', 'total' => 'decimal:2', 'saldo_cantidad' => 'decimal:2', 'saldo_costo' => 'decimal:4', 'saldo_valor' => 'decimal:2'];

    public function articulo() { return $this->belongsTo(Articulo::class); }
    public function unidad() { return $this->belongsTo(Unidad::class); }
    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }
    public function referencia() { return $this->morphTo(); }
}
