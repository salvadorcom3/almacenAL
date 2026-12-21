<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\NotificationDispatcher;
use Illuminate\Http\Request;

class NotificationSettingController extends Controller
{
    public function index()
    {
        return view('notifications.index', [
            'events' => NotificationDispatcher::events(),
            'prefs' => NotificationDispatcher::preferences(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(['events' => ['array'], 'events.*' => ['boolean']]);
        NotificationDispatcher::savePreferences($data['events'] ?? []);
        ActivityLog::record('configuracion', 'update_notification_settings', 'Actualizó las preferencias de avisos por correo.');

        return back()->with('success', 'Preferencias de notificaciones actualizadas.');
    }
}
