<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\LdapAuthService;
use Illuminate\Http\Request;

/** Consulta de usuarios en el Directorio Activo para el alta de usuarios (patrón ParqueoAL). Solo administradores. */
class LdapUserController extends Controller
{
    public function search(Request $request, LdapAuthService $ldap)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $login = trim((string) $request->input('login'));
        if ($login === '') {
            return response()->json(['success' => false, 'message' => 'Ingrese el usuario institucional o correo a consultar.'], 422);
        }

        $found = $ldap->findUser($login);
        if (!$found) {
            return response()->json(['success' => false, 'message' => "El usuario '{$login}' no fue encontrado en el Directorio Activo. Verifique que esté bien escrito."], 404);
        }

        $existing = User::whereRaw('LOWER(username) = ?', [strtolower($found['username'])])
            ->orWhere('email', $found['email'])->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'already_registered' => true,
                'message' => "El usuario '{$existing->username}' ({$existing->name}) ya está registrado con el rol {$existing->role}.",
            ]);
        }

        return response()->json(['success' => true, 'data' => $found]);
    }
}
