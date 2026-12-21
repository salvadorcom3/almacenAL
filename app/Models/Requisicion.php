<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Requisicion extends Model
{
    public const ESTADOS = [
        'enviada' => ['amber', 'Pendiente de aprobación'],
        'aprobada' => ['blue', 'Aprobada · por despachar'],
        'despachada' => ['emerald', 'Despachada'],
        'rechazada' => ['rose', 'Rechazada'],
        'anulada' => ['slate', 'Anulada'],
    ];

    protected $table = 'requisiciones';
    protected $fillable = ['correlativo', 'fecha', 'unidad_id', 'solicitante_id', 'justificacion', 'estado', 'aprobado_por', 'aprobado_at', 'motivo_rechazo', 'despachado_por', 'despachado_at', 'recibido_por', 'total'];
    protected $casts = ['fecha' => 'date', 'aprobado_at' => 'datetime', 'despachado_at' => 'datetime', 'total' => 'decimal:2'];

    public function detalles() { return $this->hasMany(RequisicionDetalle::class); }
    public function unidad() { return $this->belongsTo(Unidad::class); }
    public function solicitante() { return $this->belongsTo(User::class, 'solicitante_id'); }
    public function aprobador() { return $this->belongsTo(User::class, 'aprobado_por'); }
    public function despachador() { return $this->belongsTo(User::class, 'despachado_por'); }

    public function getEstadoInfoAttribute(): array { return self::ESTADOS[$this->estado] ?? ['slate', $this->estado]; }

    /** Lo que cada rol puede ver: almacén y administración todo; jefe su unidad; solicitante lo suyo. */
    public function scopeVisiblePara(Builder $q, User $user): Builder
    {
        return match (true) {
            in_array($user->role, ['admin', 'staff']) => $q,
            $user->role === 'operator' => $q->where(fn ($w) => $w->where('unidad_id', $user->unidad_id)->orWhere('solicitante_id', $user->id)),
            default => $q->where('solicitante_id', $user->id),
        };
    }

    public function puedeAprobar(User $user): bool
    {
        return $this->estado === 'enviada' && ($user->role === 'admin' || ($user->role === 'operator' && $user->unidad_id === $this->unidad_id));
    }

    public function puedeDespachar(User $user): bool
    {
        return $this->estado === 'aprobada' && in_array($user->role, ['admin', 'staff']);
    }

    public function puedeAnular(User $user): bool
    {
        return in_array($this->estado, ['enviada', 'aprobada']) && ($user->id === $this->solicitante_id || $user->role === 'admin');
    }
}
