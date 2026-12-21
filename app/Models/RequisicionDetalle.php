<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequisicionDetalle extends Model
{
    public $timestamps = false;
    protected $fillable = ['requisicion_id', 'articulo_id', 'cantidad_solicitada', 'cantidad_aprobada', 'cantidad_despachada', 'costo_unitario', 'subtotal'];
    protected $casts = ['cantidad_solicitada' => 'decimal:2', 'cantidad_aprobada' => 'decimal:2', 'cantidad_despachada' => 'decimal:2', 'costo_unitario' => 'decimal:4', 'subtotal' => 'decimal:2'];

    public function articulo() { return $this->belongsTo(Articulo::class); }
}
