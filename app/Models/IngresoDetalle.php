<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngresoDetalle extends Model
{
    public $timestamps = false;
    protected $fillable = ['ingreso_id', 'articulo_id', 'cantidad', 'costo_unitario', 'subtotal'];
    protected $casts = ['cantidad' => 'decimal:2', 'costo_unitario' => 'decimal:4', 'subtotal' => 'decimal:2'];

    public function articulo() { return $this->belongsTo(Articulo::class); }
}
