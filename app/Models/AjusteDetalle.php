<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AjusteDetalle extends Model
{
    public $timestamps = false;
    protected $fillable = ['ajuste_id', 'articulo_id', 'existencia_sistema', 'existencia_fisica', 'diferencia', 'costo_unitario'];
    protected $casts = ['existencia_sistema' => 'decimal:2', 'existencia_fisica' => 'decimal:2', 'diferencia' => 'decimal:2', 'costo_unitario' => 'decimal:4'];

    public function articulo() { return $this->belongsTo(Articulo::class); }
}
