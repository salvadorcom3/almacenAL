<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Micro-sistema Directorio Activo / LDAP (origen: BibliotecaAL → ParqueoAL → VisitasAL).
 * Genérico: todo sale de config/ldap.php. No incluye cuentas de prueba ni credenciales por defecto.
 */
class LdapAuthService
{
    /**
     * Valida usuario/correo + contraseña en el directorio.
     *
     * @return array{username:string,email:string,name:string,department:?string,phone:?string,title:?string}|null
     */
    public function authenticate(string $login, string $password): ?array
    {
        if (!function_exists('ldap_connect') || !config('ldap.enabled') || trim($login) === '' || $password === '') {
            return null;
        }

        [$username, $email] = $this->normalize($login);
        $domain = config('ldap.domain');
        $emailDomain = config('ldap.email_domain');

        $conn = $this->connect(1.5);
        if (!$conn) {
            return null;
        }

        $candidates = array_filter(array_unique([
            $domain ? "{$domain}\\{$username}" : null,     // DOMINIO\usuario
            $emailDomain ? "{$username}@{$emailDomain}" : null,
            $username,
            trim($login),
        ]));

        $bound = false;
        foreach ($candidates as $rdn) {
            if (@ldap_bind($conn, $rdn, $password)) {
                $bound = true;
                break;
            }
        }

        if (!$bound) {
            @ldap_unbind($conn);
            return null;
        }

        $data = ['username' => strtolower($username), 'email' => $email, 'name' => ucwords(str_replace('.', ' ', $username)), 'department' => null, 'phone' => null, 'title' => null];

        if ($entry = $this->lookup($conn, $username)) {
            $data = array_merge($data, array_filter([
                'name' => $entry['displayname'][0] ?? $entry['cn'][0] ?? null,
                'email' => isset($entry['mail'][0]) ? strtolower($entry['mail'][0]) : null,
                'username' => isset($entry['samaccountname'][0]) ? strtolower($entry['samaccountname'][0]) : null,
                'department' => $entry['department'][0] ?? $entry['physicaldeliveryofficename'][0] ?? null,
                'phone' => $entry['telephonenumber'][0] ?? $entry['mobile'][0] ?? null,
                'title' => $entry['title'][0] ?? $entry['description'][0] ?? null,
            ]));
        }

        @ldap_unbind($conn);

        return $data;
    }

    /** ¿El servidor LDAP responde por red? (distingue "contraseña incorrecta" de "servidor inalcanzable") */
    public function reachable(): bool
    {
        if (!function_exists('ldap_connect') || !config('ldap.enabled') || !config('ldap.host')) {
            return false;
        }
        $probe = @fsockopen(config('ldap.host'), (int) config('ldap.port', 389), $errno, $errstr, 1.5);
        if (!$probe) {
            return false;
        }
        fclose($probe);

        return true;
    }

    /** Diagnóstico para el Panel de Control: ¿alcanzable? ¿acepta la cuenta de servicio? */
    public function testConnection(): array
    {
        if (!function_exists('ldap_connect')) {
            return ['success' => false, 'message' => 'La extensión PHP LDAP no está instalada.'];
        }
        $conn = $this->connect(1.5);
        if (!$conn) {
            return ['success' => false, 'message' => 'Servidor LDAP no alcanzable (' . config('ldap.host') . ':' . config('ldap.port') . ').'];
        }
        if (config('ldap.service_user') && !@ldap_bind($conn, config('ldap.service_user'), (string) config('ldap.service_password'))) {
            return ['success' => false, 'message' => 'Servidor alcanzable, pero la cuenta de servicio fue rechazada.'];
        }
        @ldap_unbind($conn);

        return ['success' => true, 'message' => 'Conexión LDAP correcta.'];
    }

    /** Busca un usuario con la cuenta de servicio (para autocompletar formularios de alta). */
    public function findUser(string $login): ?array
    {
        if (!function_exists('ldap_connect') || !config('ldap.service_user')) {
            return null;
        }
        $conn = $this->connect(0.5);
        if (!$conn || !@ldap_bind($conn, config('ldap.service_user'), (string) config('ldap.service_password'))) {
            return null;
        }
        [$username] = $this->normalize($login);
        $entry = $this->lookup($conn, $username);
        @ldap_unbind($conn);

        return $entry ? [
            'username' => strtolower($entry['samaccountname'][0] ?? $username),
            'name' => $entry['displayname'][0] ?? $entry['cn'][0] ?? $username,
            'email' => strtolower($entry['mail'][0] ?? ''),
            'department' => $entry['department'][0] ?? null,
            'phone' => $entry['telephonenumber'][0] ?? null,
            'title' => $entry['title'][0] ?? null,
        ] : null;
    }

    /** @return array{0:string,1:string} [usuario, correo] */
    protected function normalize(string $login): array
    {
        $clean = trim($login);
        if ($domain = config('ldap.domain')) {
            $clean = preg_replace('/^' . preg_quote($domain, '/') . '[\\\\\/]/i', '', $clean);
        }
        if (str_contains($clean, '@')) {
            return [explode('@', $clean)[0], strtolower($clean)];
        }

        return [$clean, strtolower($clean . ($this->emailDomain() ? '@' . $this->emailDomain() : ''))];
    }

    protected function emailDomain(): ?string
    {
        return config('ldap.email_domain');
    }

    /** @return resource|\LDAP\Connection|null */
    protected function connect(float $socketTimeout)
    {
        $host = config('ldap.host');
        $port = (int) config('ldap.port', 389);
        if (!$host) {
            return null;
        }
        $probe = @fsockopen($host, $port, $errno, $errstr, $socketTimeout);
        if (!$probe) {
            Log::info("[LDAP] {$host}:{$port} no alcanzable ({$errstr}).");
            return null;
        }
        fclose($probe);

        $conn = @ldap_connect($host, $port);
        if (!$conn) {
            return null;
        }
        $timeout = (int) config('ldap.timeout', 3);
        @ldap_set_option($conn, LDAP_OPT_PROTOCOL_VERSION, 3);
        @ldap_set_option($conn, LDAP_OPT_REFERRALS, 0);
        @ldap_set_option($conn, LDAP_OPT_NETWORK_TIMEOUT, $timeout);
        @ldap_set_option($conn, LDAP_OPT_TIMELIMIT, $timeout);

        return $conn;
    }

    protected function lookup($conn, string $username): ?array
    {
        $baseDn = config('ldap.base_dn');
        if (!$baseDn) {
            return null;
        }
        try {
            $u = ldap_escape($username, '', LDAP_ESCAPE_FILTER);
            $result = @ldap_search($conn, $baseDn, "(|(sAMAccountName={$u})(mail={$u}@*)(userPrincipalName={$u}@*)(cn={$u}))",
                ['cn', 'displayname', 'mail', 'samaccountname', 'department', 'physicaldeliveryofficename', 'telephonenumber', 'mobile', 'title', 'description'], 0, 1);
            $entries = $result ? @ldap_get_entries($conn, $result) : null;

            return !empty($entries['count']) ? $entries[0] : null;
        } catch (\Throwable $e) {
            Log::info('[LDAP] Búsqueda de atributos no disponible: ' . $e->getMessage());
            return null;
        }
    }
}
