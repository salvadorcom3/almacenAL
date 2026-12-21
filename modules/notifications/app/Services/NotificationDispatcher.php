<?php

namespace App\Services;

use App\Mail\InstitutionalGenericMail;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Despacho de avisos (patrón BibliotecaAL): campana + correo opcional según las preferencias por tipo de evento.
 * El correo nunca detiene la operación (SafeMailService).
 *   NotificationDispatcher::send($user, 'registro_creado', 'Título', 'Mensaje', url: route('...'));
 * Desarrollado por: Mauricio Cardoza
 */
class NotificationDispatcher
{
    public static function events(): array
    {
        return config('institutional.notifications.events', []);
    }

    public static function preferences(): array
    {
        $guardadas = [];
        if (Schema::hasColumn('system_settings', 'notification_prefs')) {
            $guardadas = json_decode((string) DB::table('system_settings')->value('notification_prefs'), true) ?: [];
        }
        $prefs = [];
        foreach (array_keys(self::events()) as $event) {
            $prefs[$event] = (bool) ($guardadas[$event] ?? true);
        }

        return $prefs;
    }

    public static function savePreferences(array $prefs): void
    {
        $limpias = [];
        foreach (array_keys(self::events()) as $event) {
            $limpias[$event] = !empty($prefs[$event]);
        }
        $id = DB::table('system_settings')->value('id');
        $datos = ['notification_prefs' => json_encode($limpias), 'updated_at' => now()];
        $id ? DB::table('system_settings')->where('id', $id)->update($datos)
            : DB::table('system_settings')->insert($datos + ['created_at' => now()]);
    }

    public static function send(User $user, string $event, string $title, string $message, string $type = 'info', ?string $url = null): AppNotification
    {
        $notification = AppNotification::notify($user->id, $title, $message, $type, null, $url);

        if (self::preferences()[$event] ?? false) {
            SafeMailService::send($user, new InstitutionalGenericMail($title, $title, [$message], $url ? 'Ver detalle' : null, $url), 'el aviso');
        }

        return $notification;
    }
}
