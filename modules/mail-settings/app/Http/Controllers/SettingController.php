<?php

namespace App\Http\Controllers;

use App\Mail\TestSmtpMail;
use App\Models\ActivityLog;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

/**
 * Micro-sistema Panel de Control (origen: ParqueoAL / BibliotecaAL):
 * credenciales SMTP editables + prueba de conexión + diagnóstico + limpieza de caché. Solo administradores.
 */
class SettingController extends Controller
{
    protected function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403, 'El Panel de Control está reservado a la Administración.');
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $tab = in_array($request->query('tab'), ['mail', 'diagnostics', 'imagenes', 'ldap']) ? $request->query('tab') : 'diagnostics';
        $setting = SystemSetting::current();
        $stats = [
            'users' => User::count(),
            'logs' => class_exists(ActivityLog::class) ? ActivityLog::count() : 0,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_driver' => config('database.default'),
            'environment' => app()->environment(),
        ];

        $imagenes = class_exists(\App\Services\ImagenInstitucional::class) ? \App\Services\ImagenInstitucional::actuales() : [];

        return view('settings.index', compact('setting', 'tab', 'stats', 'imagenes'));
    }

    public function updateMail(Request $request)
    {
        $this->ensureAdmin();
        $setting = SystemSetting::current();

        $data = $request->validate([
            'mail_mailer' => 'required|in:smtp,log',
            'mail_host' => 'required|string|max:150',
            'mail_port' => 'required|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:150',
            'mail_password' => 'nullable|string|max:250',
            'mail_encryption' => 'nullable|in:tls,ssl,none',
            'mail_from_address' => 'nullable|email|max:150',
            'mail_from_name' => 'nullable|string|max:150',
        ], [
            'mail_host.required' => 'El host o servidor SMTP es obligatorio.',
            'mail_port.required' => 'El puerto SMTP es obligatorio.',
        ]);

        // Campos vacíos conservan el valor almacenado (útil para no re-escribir la contraseña)
        foreach (['mail_password', 'mail_from_address', 'mail_from_name'] as $keep) {
            if (empty($data[$keep])) {
                unset($data[$keep]);
            }
        }

        $setting->update($data);
        SystemSetting::applyMailConfig();

        ActivityLog::record('configuracion', 'update_mail_settings',
            "Se actualizaron los parámetros del servidor de correo ({$setting->mail_from_address} en {$setting->mail_host}:{$setting->mail_port}).",
            ['mail_host' => $setting->mail_host, 'mail_port' => $setting->mail_port, 'mail_username' => $setting->mail_username, 'mail_encryption' => $setting->mail_encryption]);

        return redirect()->route('settings.index', ['tab' => 'mail'])->with('success', 'Parámetros del servidor de correo actualizados.');
    }

    public function testMail(Request $request)
    {
        $this->ensureAdmin();
        $request->validate(['test_email' => 'required|email'], [
            'test_email.required' => 'Ingrese el correo de destino para la prueba.',
            'test_email.email' => 'Ingrese un correo electrónico válido.',
        ]);

        $target = trim($request->input('test_email'));
        $setting = SystemSetting::current();
        SystemSetting::applyMailConfig();

        try {
            Mail::to($target)->send(new TestSmtpMail([
                'host' => $setting->mail_host, 'port' => $setting->mail_port, 'username' => $setting->mail_username,
                'encryption' => $setting->mail_encryption, 'from_name' => $setting->mail_from_name,
                'tested_at' => now()->format('d/m/Y h:i:s A'),
            ], $setting));

            ActivityLog::record('comunicacion', 'test_mail_success', "Prueba SMTP exitosa hacia {$target}.");

            return back()->with('success', "¡Conexión SMTP exitosa! Se envió el correo de diagnóstico a {$target}.");
        } catch (\Throwable $e) {
            ActivityLog::record('seguridad', 'test_mail_failed', "Fallo en prueba SMTP hacia {$target}: {$e->getMessage()}");

            return back()->with('error', 'Error al conectar con el servidor SMTP: ' . $e->getMessage());
        }
    }

    public function clearCache()
    {
        $this->ensureAdmin();

        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('config:clear');
        ActivityLog::record('configuracion', 'clear_cache', 'Ejecutó la limpieza de caché y vistas compiladas.');

        return redirect()->route('settings.index', ['tab' => 'diagnostics'])->with('success', 'Caché y vistas limpiadas correctamente.');
    }
}
