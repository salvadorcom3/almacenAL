<?php

namespace App\Contracts;

use App\Models\User;
use Carbon\Carbon;

/**
 * Fuente de avisos en vivo para la campana (patrón BibliotecaAL: reservas / prórrogas pendientes).
 * Regístrala en config/institutional.php → notifications.pollers.
 *
 * Cada item: ['id' => 'reserva_12', 'title', 'body', 'url', 'action_label', 'badge', 'badge_class', 'time']
 */
interface NotificationPoller
{
    /** Avisos NUEVOS desde $since (el navegador los muestra como toast + sonido + aviso de escritorio). */
    public function items(User $user, Carbon $since): array;

    /** Pendientes totales que suman al globo rojo de la campana (0 si no aplica al usuario). */
    public function pendingCount(User $user): int;
}
