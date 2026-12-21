<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\Requisicion;
use App\Models\User;

/** Avisos del flujo de requisiciones (campana + correo opcional del módulo notifications). */
class AvisosAlmacen
{
    public static function requisicionEnviada(Requisicion $r): void
    {
        $destinatarios = User::where('is_active', true)
            ->where(fn ($q) => $q->where('role', 'admin')->orWhere(fn ($w) => $w->where('role', 'operator')->where('unidad_id', $r->unidad_id)))
            ->where('id', '!=', $r->solicitante_id)->get();
        foreach ($destinatarios as $u) {
            NotificationDispatcher::send($u, 'requisicion_enviada', "Requisición {$r->correlativo} por aprobar", "{$r->solicitante->name} ({$r->unidad->nombre}) solicita materiales.", 'warning', route('requisiciones.show', $r));
        }
    }

    public static function requisicionAprobada(Requisicion $r): void
    {
        NotificationDispatcher::send($r->solicitante, 'requisicion_aprobada', "Requisición {$r->correlativo} aprobada", 'Tu solicitud fue aprobada y pasó al almacén para despacho.', 'success', route('requisiciones.show', $r));
        foreach (User::where('is_active', true)->where('role', 'staff')->get() as $u) {
            NotificationDispatcher::send($u, 'requisicion_aprobada', "Despachar {$r->correlativo}", "Requisición aprobada de {$r->unidad->nombre}.", 'info', route('requisiciones.show', $r));
        }
    }

    public static function requisicionRechazada(Requisicion $r): void
    {
        NotificationDispatcher::send($r->solicitante, 'requisicion_rechazada', "Requisición {$r->correlativo} rechazada", (string) $r->motivo_rechazo, 'error', route('requisiciones.show', $r));
    }

    public static function requisicionDespachada(Requisicion $r): void
    {
        NotificationDispatcher::send($r->solicitante, 'requisicion_despachada', "Requisición {$r->correlativo} despachada", 'Tus materiales están listos en el almacén.', 'success', route('requisiciones.show', $r));
    }

    /** Tras una salida: avisa al almacén de los artículos que quedaron en o bajo su mínimo. */
    public static function revisarMinimos(array $articuloIds): void
    {
        $bajos = Articulo::whereIn('id', $articuloIds)->bajoMinimo()->get();
        if ($bajos->isEmpty()) {
            return;
        }
        $lista = $bajos->map(fn ($a) => "{$a->nombre} (" . number_format((float) $a->existencia, 2) . " {$a->unidad_medida})")->implode(', ');
        foreach (User::where('is_active', true)->whereIn('role', ['staff', 'admin'])->get() as $u) {
            NotificationDispatcher::send($u, 'stock_minimo', 'Artículos en existencia mínima', $lista, 'warning', route('articulos.index', ['nivel' => 'bajo']));
        }
    }
}
