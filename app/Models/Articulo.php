<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    protected $fillable = ['codigo', 'nombre', 'descripcion', 'especifico_id', 'unidad_medida', 'ubicacion', 'stock_minimo', 'stock_maximo', 'activo'];
    protected $casts = [
        'activo' => 'boolean',
        'stock_minimo' => 'decimal:2',
        'stock_maximo' => 'decimal:2',
        'existencia' => 'decimal:2',
        'costo_promedio' => 'decimal:4',
    ];

    public function especifico() { return $this->belongsTo(Especifico::class); }
    public function movimientos() { return $this->hasMany(Movimiento::class); }

    public function scopeBajoMinimo(Builder $q): Builder
    {
        return $q->where('activo', true)->where('stock_minimo', '>', 0)->whereColumn('existencia', '<=', 'stock_minimo');
    }

    public function getValorAttribute(): float
    {
        return round((float) $this->existencia * (float) $this->costo_promedio, 2);
    }

    /** Estado de la existencia: agotado, bajo mínimo, sobre máximo o normal. */
    public function getNivelAttribute(): array
    {
        $e = (float) $this->existencia;
        if ($e <= 0) return ['rose', 'Agotado'];
        if ((float) $this->stock_minimo > 0 && $e <= (float) $this->stock_minimo) return ['amber', 'Bajo mínimo'];
        if ((float) $this->stock_maximo > 0 && $e > (float) $this->stock_maximo) return ['blue', 'Sobre máximo'];
        return ['emerald', 'Normal'];
    }
}
