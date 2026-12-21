<?php

namespace App\Console\Commands;

use App\Services\LdapAuthService;
use Illuminate\Console\Command;

/**
 * php artisan ldap:check [usuario]
 * Diagnóstico: extensión, configuración, alcance de red, cuenta de servicio y (opcional) login de un usuario.
 */
class LdapCheckCommand extends Command
{
    protected $signature = 'ldap:check {usuario? : Usuario a probar (pide la contraseña sin mostrarla)}';

    protected $description = 'Verifica la extensión PHP LDAP, la configuración y la conexión al Directorio Activo';

    public function handle(LdapAuthService $ldap): int
    {
        $ok = true;
        $line = function (bool $good, string $label, string $detail = '') use (&$ok) {
            $ok = $ok && $good;
            $this->line(($good ? '  ✔ ' : '  ✘ ') . $label . ($detail ? "  — {$detail}" : ''));
        };

        $this->info('Diagnóstico LDAP');
        $line(extension_loaded('ldap'), 'Extensión PHP ldap', extension_loaded('ldap') ? PHP_VERSION : 'no instalada (ver modules/ldap-auth/README.md)');
        $line((bool) config('ldap.enabled'), 'LDAP_ENABLED', config('ldap.enabled') ? 'true' : 'false → el login no consultará el directorio');
        foreach (['host' => 'LDAP_HOST', 'domain' => 'LDAP_DOMAIN', 'base_dn' => 'LDAP_BASE_DN', 'email_domain' => 'LDAP_EMAIL_DOMAIN'] as $key => $env) {
            $line((bool) config("ldap.{$key}"), $env, (string) config("ldap.{$key}") ?: 'vacío');
        }
        $line(true, 'LDAP_PORT / TIMEOUT', config('ldap.port') . ' / ' . config('ldap.timeout') . 's');

        if (extension_loaded('ldap') && config('ldap.host')) {
            $line($ldap->reachable(), 'Servidor alcanzable por red', config('ldap.host') . ':' . config('ldap.port'));
            if (config('ldap.service_user')) {
                $r = $ldap->testConnection();
                $line($r['success'], 'Cuenta de servicio', $r['message']);
            } else {
                $this->line('  · Cuenta de servicio no configurada (solo se necesita para el buscador del alta de usuarios).');
            }

            if ($user = $this->argument('usuario')) {
                $data = $ldap->authenticate($user, (string) $this->secret("Contraseña de {$user}"));
                $line((bool) $data, "Login de {$user}", $data ? "{$data['name']} <{$data['email']}> · {$data['department']}" : 'credenciales rechazadas');
            }
        }

        $this->newLine();
        $ok ? $this->info('Todo listo.') : $this->warn('Hay puntos por corregir.');

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
