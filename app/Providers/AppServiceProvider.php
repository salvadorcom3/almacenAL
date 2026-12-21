<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra servicios de la aplicación.
     */
    public function register(): void
    {
        // Configuración del módulo ldap-auth (config('ldap.*')); sin esto el login no consulta el Directorio Activo
        if (is_file($ldap = base_path('modules/ldap-auth/config/ldap.php'))) {
            $this->mergeConfigFrom($ldap, 'ldap');
        }
    }

    /**
     * Inicializa servicios de la aplicación.
     */
    public function boot(): void
    {
        foreach (glob(base_path('modules/*/database/migrations')) as $path) {
            $this->loadMigrationsFrom($path);
        }
        if ($this->app->runningInConsole()) {
            $this->commands([
                \App\Console\Commands\VerificarBitacora::class,
                \App\Console\Commands\DepurarBitacora::class,
                \App\Console\Commands\VerificarIntegridad::class,
                \App\Console\Commands\BackupDatabase::class,
                \App\Console\Commands\LdapCheckCommand::class,
            ]);
        }
        // La pantalla de integridad también ejecuta estos comandos desde la web
        \Illuminate\Console\Application::starting(fn ($artisan) => $artisan->resolveCommands([
            \App\Console\Commands\VerificarBitacora::class,
            \App\Console\Commands\VerificarIntegridad::class,
        ]));
        if (config('institutional.auto_migrate') && !$this->app->runningInConsole()) {
            \App\Support\AutoMigrator::ensure();
        }

        // Rate limiter para login seguro
        RateLimiter::for('login', function (Request $request) {
            $identifier = (string) $request->input('login', $request->input('email', ''));
            $key = Str::transliterate(Str::lower($identifier) . '|' . $request->ip());
            return Limit::perMinute(5)->by($key)->response(function (Request $request, array $headers) {
                return back()->withInput($request->except('password'))->withErrors([
                    'login' => 'Demasiados intentos de acceso fallidos. Por seguridad, espera 1 minuto antes de reintentar.',
                ]);
            });
        });

        // Forzar HTTPS solo si está explícitamente configurado o detrás de proxy HTTPS
        if (env('FORCE_HTTPS', false) || request()->header('X-Forwarded-Proto') === 'https' || request()->server('HTTP_X_FORWARDED_PROTO') === 'https' || request()->isSecure()) {
            URL::forceScheme('https');
        }

        // Imágenes institucionales cargadas desde el Panel de control (la BD caída no debe romper el arranque)
        try {
            \App\Services\ImagenInstitucional::aplicarConfig();
        } catch (\Throwable $e) {
        }

        // Clases compartidas de las vistas de almacenAL (mismas del kit)
        \Illuminate\Support\Facades\View::share([
            'inp' => 'w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-[#0F172A]/20 focus:border-[#0F172A] focus:bg-white outline-none transition',
            'lbl' => 'block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5',
            'th' => 'px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-50 whitespace-nowrap',
            'td' => 'px-4 py-3 text-sm text-slate-700',
        ]);

        // Auto-registro de namespaces de vistas para micro-sistemas modulares (modules/*/resources/views)
        foreach (glob(base_path('modules/*/resources/views')) as $viewPath) {
            $moduleName = basename(dirname(dirname($viewPath)));
            \Illuminate\Support\Facades\View::addNamespace($moduleName, $viewPath);
            // También agregar al buscador de vistas plano
            \Illuminate\Support\Facades\View::addLocation($viewPath);
        }
    }
}
