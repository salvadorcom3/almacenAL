<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ajuste extends Model
{
    public const MOTIVOS = [
        'toma_fisica' => 'Toma física de inventario',
        'merma' => 'Merma',
        'vencimiento' => 'Producto vencido',
        'dano' => 'Daño o deterioro',
        'error' => 'Corrección de registro',
    ];

    protected $fillable = ['correlativo', 'fecha', 'motivo', 'observaciones', 'user_id'];
    protected $casts = ['fecha' => 'date'];

    public function detalles() { return $this->hasMany(AjusteDetalle::class); }
    public function usuario() { return $this->belongsTo(User::class, 'user_id'); }
    public function getMotivoLabelAttribute(): string { return self::MOTIVOS[$this->motivo] ?? $this->motivo; }
}
