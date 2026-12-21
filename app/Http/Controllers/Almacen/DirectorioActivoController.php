<?php

namespace App\Http\Controllers\Almacen;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\LdapAuthService;
use Illuminate\Http\Request;

/** Diagnóstico del Directorio Activo desde el Panel de control (solo administración). Nunca registra contraseñas. */
class DirectorioActivoController extends Controller
{
    public function probarConexion(LdapAuthService $ldap)
    {
        $alcanzable = $ldap->reachable();
        $resultado = config('ldap.service_user') ? $ldap->testConnection() : [
            'success' => $alcanzable,
            'message' => $alcanzable ? 'Servidor alcanzable. (Sin cuenta de servicio configurada: el buscador del alta de usuarios no estará disponible.)' : 'Servidor no alcanzable (' . config('ldap.host') . ':' . config('ldap.port') . ').',
        ];
        ActivityLog::record('configuracion', 'update', 'Probó la conexión con el Directorio Activo: ' . ($resultado['success'] ? 'correcta' : 'fallida') . '.');

        return redirect()->route('settings.index', ['tab' => 'ldap'])->with('ldap_prueba', $resultado);
    }

    public function probarUsuario(Request $request, LdapAuthService $ldap)
    {
        $data = $request->validate(['usuario' => ['required', 'string', 'max:120'], 'clave' => ['required', 'string', 'max:200']]);

        $datos = rescue(fn () => $ldap->authenticate($data['usuario'], $data['clave']), null, false);
        $registrado = $datos ? User::whereRaw('LOWER(username) = ?', [strtolower($datos['username'])])->orWhereRaw('LOWER(email) = ?', [strtolower((string) $datos['email'])])->first() : null;

        ActivityLog::record('configuracion', 'update', "Probó la cuenta «{$data['usuario']}» contra el Directorio Activo: " . ($datos ? 'válida' : 'rechazada') . '.');

        return redirect()->route('settings.index', ['tab' => 'ldap'])->withInput($request->only('usuario'))->with('ldap_usuario', [
            'success' => (bool) $datos,
            'message' => $datos ? 'Credenciales válidas en el Directorio Activo.' : ($ldap->reachable() ? 'El Directorio Activo rechazó el usuario o la contraseña.' : 'El Directorio Activo no respondió.'),
            'datos' => $datos,
            'registrado' => $registrado ? "{$registrado->name} · " . config('institutional.roles.' . $registrado->role, $registrado->role) . ($registrado->auth_source === 'ldap' ? ' · entra con Directorio Activo' : ' · cuenta local (cámbiala a Directorio Activo en el padrón)') : null,
        ]);
    }
}
