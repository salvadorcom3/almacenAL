<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\ActivityLog;
use Carbon\Carbon;

/**
 * Controlador de Autenticación, Seguridad y Sesión Institucional
 * Integrado en web-institucional-UI-KIT
 */
class AuthController extends Controller
{
    /**
     * Muestra la pantalla de inicio de sesión institucional.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->intended(route('users.index'));
        }

        return view('auth.login');
    }

    /**
     * Procesa la autenticación con soporte para login por email/username,
     * control de concurrencia de sesión única, y registro de bitácora.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'sometimes|required|string',
            'email' => 'sometimes|required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->input('login', $request->input('email', '')));
        $password = (string)$request->input('password', '');

        // 1. Identificar si es el usuario superadmin / root
        $isRootIdentifier = in_array(strtolower($loginInput), ['root', 'root@system', 'admin', 'admin@gob.sv']);
        
        $user = null;
        if ($isRootIdentifier) {
            $user = User::where('role', 'admin')
                ->where(function($q) use ($loginInput) {
                    $q->where('username', 'root')
                      ->orWhere('username', 'admin')
                      ->orWhere('email', $loginInput)
                      ->orWhere('id', 1);
                })->first();
            
            // Fallback al primer administrador registrado
            if (!$user) {
                $user = User::where('role', 'admin')->first() ?? User::find(1);
            }
        }

        // 2. Si no es root o no se localizó, buscar por email o username
        if (!$user) {
            $user = User::where('email', $loginInput)
                ->orWhere('username', $loginInput)
                ->first();
        }

        // 3. Validar credenciales (local primero; si el módulo ldap-auth está instalado, Directorio Activo como respaldo)
        // Los usuarios de Directorio Activo conservan un hash de su última contraseña válida (resiliencia si el
        // servidor LDAP cae, como en ParqueoAL). Se puede desactivar con LDAP_CACHE_PASSWORD=false.
        // almacenAL: un usuario de Directorio Activo se valida SIEMPRE primero contra el AD; la copia local de su
        // contraseña solo se usa si el AD no responde. Así, una clave cambiada o una cuenta deshabilitada en el AD
        // deja de entrar de inmediato. Los usuarios locales se validan con su contraseña y, si no coincide, se
        // prueba el AD (para quien escribe su usuario de red).
        $ldapError = null;
        $localOk = false;
        $esUsuarioAd = $user && $user->auth_source === 'ldap';

        if ($esUsuarioAd && $this->ldapEnabled()) {
            [$ldapUser, $ldapError, $alcanzable] = $this->attemptLdap($loginInput, $password);
            if ($ldapUser) {
                $user = $ldapUser;
                $localOk = true;
            } elseif (!$alcanzable && config('ldap.cache_password', true) && Hash::check($password, $user->password)) {
                $localOk = true; // AD caído: se acepta la última contraseña validada por el directorio
                $ldapError = null;
                if (class_exists(ActivityLog::class)) {
                    ActivityLog::record('seguridad', 'login', "Ingreso de {$user->name} con la copia local de su contraseña: el Directorio Activo no respondió.", ['user_id' => $user->id]);
                }
            }
        } else {
            $localOk = $user && (!$esUsuarioAd || config('ldap.cache_password', true)) && Hash::check($password, $user->password);
            if (!$localOk && $this->ldapEnabled()) {
                [$ldapUser, $ldapError] = $this->attemptLdap($loginInput, $password);
                if ($ldapUser) {
                    $user = $ldapUser;
                    $localOk = true;
                }
            }
        }

        if (!$localOk) {
            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'seguridad',
                    'login_failed',
                    "Intento fallido de inicio de sesión con el identificador '{$loginInput}' desde la IP {$request->ip()}.",
                    ['input' => $loginInput, 'ip' => $request->ip()]
                );
            }

            $message = $ldapError ?: 'Las credenciales proporcionadas no coinciden con los registros del sistema.';

            return back()->withErrors(['login' => $message, 'email' => $message])
                ->withInput($request->only('login', 'email'));
        }

        // 4. Validar estado de la cuenta (activo/suspendido)
        if (isset($user->is_active) && !$user->is_active) {
            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'seguridad',
                    'login_denied',
                    "Intento de inicio de sesión rechazado: La cuenta del usuario {$user->name} ({$user->email}) se encuentra suspendida.",
                    ['user_id' => $user->id, 'ip' => $request->ip()]
                );
            }

            return back()->withErrors([
                'login' => 'Acceso denegado: Esta cuenta de usuario se encuentra suspendida o inhabilitada.',
                'email' => 'Acceso denegado: Esta cuenta de usuario se encuentra suspendida o inhabilitada.',
            ])->withInput($request->only('login', 'email'));
        }

        // 5. Control de Concurrencia de Sesión Única (Single Session Enforcement)
        $singleSessionEnabled = config('institutional.single_session_per_user', true);
        $isForce = $request->boolean('force_login');
        $hasActiveSession = false;
        $otherSessionInfo = null;

        if ($singleSessionEnabled && !empty($user->current_session_id) && $user->current_session_id !== $request->session()->getId()) {
            if (Schema::hasTable('sessions')) {
                $otherDbSession = DB::table('sessions')
                    ->where('id', $user->current_session_id)
                    ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime', 1440))->getTimestamp())
                    ->first();

                if ($otherDbSession) {
                    $hasActiveSession = true;
                    $otherSessionInfo = [
                        'ip' => $otherDbSession->ip_address ?: 'Desconocida',
                        'time' => Carbon::createFromTimestamp($otherDbSession->last_activity)->diffForHumans(),
                    ];
                }
            }
        }

        // Si ya hay una sesión activa y no se forzó el inicio:
        if ($hasActiveSession && !$isForce) {
            return redirect()->route('login')->with([
                'session_conflict' => true,
                'conflict_user_email' => $user->email,
                'conflict_user_name' => $user->name,
                'conflict_password' => $password,
                'conflict_ip' => $otherSessionInfo['ip'] ?? 'Otro dispositivo',
                'conflict_time' => $otherSessionInfo['time'] ?? 'Recientemente',
                'conflict_remember' => $request->boolean('remember'),
            ])->withInput(['login' => $loginInput, 'email' => $user->email]);
        }

        // Si se forzó el inicio, invalidar la sesión previa
        if ($hasActiveSession && $isForce && Schema::hasTable('sessions')) {
            DB::table('sessions')->where('id', $user->current_session_id)->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();

            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'seguridad',
                    'session_takeover',
                    "El usuario {$user->name} ({$user->email}) cerró su sesión activa en otro dispositivo e inició una nueva sesión.",
                    ['user_id' => $user->id, 'ip' => $request->ip()]
                );
            }
        }

        // 6. Autenticar en el navegador actual
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $newSessionId = $request->session()->getId();
        $userUpdates = [
            'current_session_id' => $newSessionId,
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ];
        
        $user->update(array_filter($userUpdates, function($val, $key) {
            return \Illuminate\Support\Facades\Schema::hasColumn('users', $key);
        }, ARRAY_FILTER_USE_BOTH));

        // 7. Registro en Bitácora
        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'seguridad',
                'login',
                "El usuario {$user->name} ({$user->email}) inició sesión exitosamente con el rol [{$user->role}].",
                ['user_id' => $user->id, 'role' => $user->role, 'ip' => $request->ip()]
            );
        }

        $targetUrl = route('users.index');
        if (\Illuminate\Support\Facades\Route::has('dashboard')) {
            $targetUrl = route('dashboard');
        }

        return redirect()->intended($targetUrl)->with('success', "Bienvenido al sistema, {$user->name}.");
    }

    /**
     * Cierra la sesión activa de forma segura.
     */
    public static function demoAvailable(): bool
    {
        $request = request();

        return app()->environment('local')
            && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)
            && !$request->server('HTTP_X_FORWARDED_FOR')
            && preg_match('/^(127\.0\.0\.1|localhost|.+\.(test|localhost))$/', $request->getHost());
    }

    /**
     * Acceso de demostración en un clic para explorar los micro-sistemas protegidos.
     */
    public function demoLogin(Request $request)
    {
        abort_unless(self::demoAvailable(), 404);
        $user = User::where('username', config('institutional.root_username'))->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();
        if (Schema::hasColumn('users', 'current_session_id')) {
            $user->update(['current_session_id' => $request->session()->getId()]);
        }
        ActivityLog::record('seguridad', 'login', 'Acceso de demostración local.', ['user_id' => $user->id, 'ip' => $request->ip()]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'seguridad',
                    'logout',
                    "El usuario {$user->name} ({$user->email}) cerró sesión.",
                    ['user_id' => $user->id, 'ip' => $request->ip()]
                );
            }

            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'current_session_id')) {
                $user->update(['current_session_id' => null]);
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
                DB::table('sessions')->where('id', $request->session()->getId())->delete();
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Has cerrado sesión correctamente.');
    }

    protected function ldapEnabled(): bool
    {
        return class_exists(\App\Services\LdapAuthService::class)
            && config('ldap.enabled', false)
            && function_exists('ldap_connect');
    }

    /**
     * Valida contra el Directorio Activo (flujo ParqueoAL). Devuelve [User|null, mensaje de error|null, ¿AD alcanzable?].
     *  1. Autentica en LDAP.  2. El usuario debe existir en la BD local (autorización explícita; o ldap.auto_provision).
     *  3. Sincroniza nombre/correo/departamento y guarda el hash de la contraseña (caché resiliente).
     */
    protected function attemptLdap(string $login, string $password): array
    {
        $ldap = app(\App\Services\LdapAuthService::class);

        try {
            $data = $ldap->authenticate($login, $password);
        } catch (\Throwable $e) {
            \Log::error('[LDAP] ' . $e->getMessage());
            $data = null;
        }

        if (!$data) {
            $alcanzable = $ldap->reachable();

            return [null, $alcanzable
                ? 'Las credenciales no coinciden con el Directorio Activo ni con una cuenta autorizada.'
                : 'No se pudo contactar al servidor de Directorio Activo (LDAP). Asegúrese de estar conectado a la red institucional.', $alcanzable];
        }

        $username = strtolower(trim($data['username']));
        $user = User::whereRaw('LOWER(username) = ?', [$username])
            ->orWhereRaw('LOWER(email) = ?', [strtolower((string) $data['email'])])
            ->first();

        if (!$user) {
            if (!config('ldap.auto_provision', false)) {
                return [null, "Usuario institucional '{$username}' validado en el Directorio Activo, pero no está registrado ni autorizado en este sistema. Contacte al Administrador.", true];
            }
            $user = new User([
                'name' => $data['name'], 'email' => $data['email'], 'username' => $username,
                'role' => config('ldap.default_role', 'user'), 'is_active' => true,
            ]);
        }

        if (isset($user->is_active) && !$user->is_active) {
            return [null, 'Su cuenta se encuentra inactiva. Contacte al Administrador para solicitar acceso.', true];
        }

        // almacenAL: si no tiene unidad, se asigna la que coincide con su departamento del Directorio Activo
        if (empty($user->unidad_id) && !empty($data['department']) && class_exists(\App\Models\Unidad::class)) {
            // Se compara sin tildes ni mayúsculas: el AD suele traer «GERENCIA DE ADMINISTRACION Y FINANZAS»
            $clave = fn ($t) => \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(trim((string) $t)));
            $unidad = \App\Models\Unidad::where('activo', true)->get()->first(fn ($u) => $clave($u->nombre) === $clave($data['department']));
            if ($unidad) {
                $user->unidad_id = $unidad->id;
                $user->department = $unidad->nombre;
            }
        }

        try {
            $user->forceFill(array_filter([
                'name' => $user->name ?: ($data['name'] ?? null),
                'email' => $user->email ?: ($data['email'] ?? null),
                'department' => $user->department ?: ($data['department'] ?? null),
            ]) + [
                'auth_source' => 'ldap',
                'password' => Hash::make(config('ldap.cache_password', true) ? $password : \Illuminate\Support\Str::random(40)),
            ])->save();
        } catch (\Throwable $e) {
            \Log::warning('[LDAP] No se pudo sincronizar el usuario: ' . $e->getMessage());
        }

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record('seguridad', 'login', "Autenticación de {$user->name} validada por el Directorio Activo.", ['user_id' => $user->id]);
        }

        return [$user, null, true];
    }
}
