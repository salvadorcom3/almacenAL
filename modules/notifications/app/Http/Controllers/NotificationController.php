<?php

namespace App\Http\Controllers;

use App\Contracts\NotificationPoller;
use App\Models\AppNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Controlador del Centro de Notificaciones Institucional
 * Basado en el motor en tiempo real de BibliotecaAL:
 * - Sondeo reactivo (polling) con retorno de activas e incrementales.
 * - Marcado al vuelo en 'hover' (mouseenter) sin recargar la página.
 * - Síntesis de sonido Web Audio API + Toasts flotantes con z-index absoluto.
 */
class NotificationController extends Controller
{
    /**
     * Resuelve el usuario activo o devuelve el usuario de demostración principal para el showcase público.
     */
    protected function resolveUser(Request $request): ?\App\Models\User
    {
        return $request->user();
    }

    /**
     * Marca todas las notificaciones del usuario como leídas.
     */
    public function markAllAsRead(Request $request)
    {
        $user = $this->resolveUser($request);

        if ($user) {
            AppNotification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'remaining_count' => 0,
                'message' => 'Todas las notificaciones fueron marcadas como leídas.',
            ]);
        }

        return back()->with('success', 'Bandeja de notificaciones marcada como leída.');
    }

    /**
     * Marca una notificación individual como leída al pasar el cursor (hover) o al hacer clic.
     * Soporta contrato JSON { kind: string, id: string|int } o parámetro de ruta /{id}.
     */
    public function markSingleAsRead(Request $request, $id = null)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No hay usuario disponible'], 404);
        }

        $notifId = $id ?: $request->input('id');
        $kind = $request->input('kind', 'app_notification');

        // Limpiar prefijos si vinieron en el ID (e.g. notif_123 -> 123)
        if (is_string($notifId) && str_contains($notifId, '_')) {
            $parts = explode('_', $notifId);
            $notifId = end($parts);
        }

        if ($notifId) {
            AppNotification::where('id', $notifId)
                ->where('user_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => Carbon::now()]);
        }

        $remainingCount = AppNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        if ($request->wantsJson() || $request->ajax() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'remaining_count' => $remainingCount,
            ]);
        }

        return back();
    }

    /**
     * Sondeo periódico en tiempo real (Polling cada 8-10 segundos).
     * Devuelve conteo de no leídas, listado sincronizado para el dropdown y nuevos toasts.
     */
    public function poll(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No hay usuario'], 404);
        }

        $tz = config('app.timezone', 'America/El_Salvador');
        $sinceTimestamp = (int) $request->input('since', 0);
        $sinceDate = $sinceTimestamp > 0 
            ? Carbon::createFromTimestamp($sinceTimestamp, $tz)
            : now($tz)->subSeconds(30);

        // Conteo total de no leídas
        $unreadCount = AppNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();

        // Notificaciones nuevas para Toasts y Avisos de Escritorio
        $newNotifications = AppNotification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->where('created_at', '>', $sinceDate)
            ->latest()
            ->take(5)
            ->get();

        $newItems = [];
        foreach ($newNotifications as $n) {
            $newItems[] = [
                'id' => 'notif_' . $n->id,
                'raw_id' => $n->id,
                'kind' => 'app_notification',
                'title' => $n->title,
                'body' => $n->message,
                'message' => $n->message,
                'url' => $n->action_url ?: '#',
                'action_label' => 'Ver Detalle',
                'time' => 'Hace un momento',
                'badge' => $n->badge ?: 'Nueva',
                'badge_class' => $n->badge_class ?: 'bg-amber-100 text-amber-900 border-amber-300',
            ];
        }

        // Consultar pollers adicionales registrados en config
        foreach (config('institutional.notifications.pollers', []) as $pollerClass) {
            if (class_exists($pollerClass)) {
                $poller = app($pollerClass);
                if ($poller instanceof NotificationPoller) {
                    $unreadCount += $poller->pendingCount($user);
                    $newItems = array_merge($newItems, $poller->items($user, $sinceDate));
                }
            }
        }

        // Listado completo de activas para sincronizar el dropdown sin recargar
        $allNotifications = AppNotification::where('user_id', $user->id)
            ->latest()
            ->take(15)
            ->get();

        $activeItems = [];
        foreach ($allNotifications as $an) {
            $isUnread = is_null($an->read_at);
            $activeItems[] = [
                'id' => 'notif_' . $an->id,
                'raw_id' => $an->id,
                'kind' => 'app_notification',
                'title' => $an->title,
                'body' => $an->message,
                'message' => $an->message,
                'url' => $an->action_url ?: '#',
                'time' => $an->created_at ? $an->created_at->diffForHumans() : 'Reciente',
                'is_unread' => $isUnread,
                'badge' => $an->badge ?: ($isUnread ? 'Nueva' : 'Archivada'),
                'badge_class' => $an->badge_class ?: ($isUnread ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-slate-100 text-slate-600 border-slate-200'),
            ];
        }

        // Orden unificado: Nuevas y activas SIEMPRE arriba
        usort($activeItems, function ($a, $b) {
            $uA = $a['is_unread'] ? 1 : 0;
            $uB = $b['is_unread'] ? 1 : 0;
            return $uB <=> $uA;
        });

        return response()->json([
            'success' => true,
            'is_staff' => in_array($user->role ?? '', ['admin', 'staff', 'operator', 'librarian']),
            'count' => $unreadCount,
            'active_items' => $activeItems,
            'new_items' => $newItems,
            'timestamp' => now($tz)->timestamp,
        ]);
    }

    /**
     * Endpoint de demostración para simular una notificación entrante en vivo.
     */
    public function simulate(Request $request)
    {
        $user = $this->resolveUser($request);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No hay usuario'], 404);
        }

        $notif = AppNotification::create([
            'user_id' => $user->id,
            'title' => $request->input('title', 'Notificación de Demostración'),
            'message' => $request->input('message', 'El sistema ha generado un evento reactivo institucional con audio D5+A5 y toast.'),
            'badge' => $request->input('badge', 'Alerta'),
            'badge_class' => $request->input('badge_class', 'bg-emerald-100 text-emerald-800 border-emerald-300'),
            'action_url' => $request->input('url', '#'),
        ]);

        return response()->json([
            'success' => true,
            'notification' => $notif,
            'message' => 'Notificación creada exitosamente. El polling la detectará de inmediato.',
        ]);
    }
}
