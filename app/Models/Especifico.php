<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Objeto específico de gasto del clasificador presupuestario (rubro 541, bienes de uso y consumo). */
class Especifico extends Model
{
    protected $fillable = ['codigo', 'nombre', 'activo'];
    protected $casts = ['activo' => 'boolean'];

    public function articulos() { return $this->hasMany(Articulo::class); }
    public function getEtiquetaAttribute(): string { return "{$this->codigo} · {$this->nombre}"; }
}
