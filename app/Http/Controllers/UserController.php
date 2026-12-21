<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use App\Services\SafeMailService;
use App\Mail\InstitutionalGenericMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('document_id', 'like', "%{$search}%")
                  ->orWhere('file_number', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($request->has('is_active') && $request->input('is_active') !== '') {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'selectedRole' => $role,
        ]);
    }

    public function create()
    {
        return view('users.create', ['unidades' => \App\Models\Unidad::where('activo', true)->orderBy('nombre')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username' => [$request->input('auth_source') === 'ldap' ? 'required' : 'nullable', 'string', 'max:100', 'unique:users'],
            'document_id' => ['nullable', 'string', 'max:50'],
            'file_number' => ['nullable', 'string', 'max:50'],
            'unidad_id' => ['nullable', 'exists:unidades,id'],
            'role' => ['required', 'string', Rule::in(['admin', 'staff', 'operator', 'user'])],
            'auth_source' => ['nullable', Rule::in(['local', 'ldap'])],
            // Los usuarios de Directorio Activo no necesitan contraseña local (se valida contra LDAP)
            'password' => [$request->input('auth_source') === 'ldap' ? 'nullable' : 'required', 'string', 'min:8'],
            'send_welcome_email' => ['nullable', 'boolean'],
        ]);

        $validated['auth_source'] = $validated['auth_source'] ?? 'local';
        $validated['password'] = $validated['password'] ?? \Illuminate\Support\Str::random(40);
        $plainPassword = $validated['password'];
        $validated['password'] = Hash::make($plainPassword);
        $validated['is_active'] = true;
        unset($validated['send_welcome_email']);

        $validated['department'] = \App\Models\Unidad::find($validated['unidad_id'] ?? null)?->nombre;
        $user = User::create($validated);

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'crear_usuario',
                "Se creó la cuenta para {$user->name} ({$user->email}) con rol {$user->role}",
                $user
            );
        }

        if ($request->boolean('send_welcome_email') && class_exists(SafeMailService::class) && class_exists(InstitutionalGenericMail::class)) {
            SafeMailService::send(
                $user,
                new InstitutionalGenericMail(
                    'Bienvenido al Sistema Institucional',
                    "Bienvenido(a), {$user->name}",
                    [
                        "Se ha habilitado tu cuenta en el sistema institucional con el rol: " . strtoupper($user->role) . ".",
                        ...($user->auth_source === 'ldap' ? [
                            "Ingresa con tu usuario de red ({$user->username}) y la misma contraseña de tu equipo y correo institucional.",
                        ] : [
                            "Tu nombre de usuario o correo para ingresar es: {$user->email}.",
                            "Por motivos de seguridad, te recomendamos cambiar tu contraseña una vez que inicies sesión.",
                        ]),
                    ],
                    'Acceder al Sistema',
                    url('/login')
                ),
                'la bienvenida al nuevo usuario'
            );
        }

        return redirect()->route('users.index')->with('success', 'Usuario dado de alta exitosamente.');
    }

    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user, 'unidades' => \App\Models\Unidad::where('activo', true)->orderBy('nombre')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'username' => ['nullable', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'document_id' => ['nullable', 'string', 'max:50'],
            'file_number' => ['nullable', 'string', 'max:50'],
            'unidad_id' => ['nullable', 'exists:unidades,id'],
            'role' => ['required', 'string', Rule::in(['admin', 'staff', 'operator', 'user'])],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
            'auth_source' => ['nullable', Rule::in(['local', 'ldap'])],
        ]);
        if ($request->input('auth_source') === 'ldap' && empty($validated['username']) && empty($user->username)) {
            return back()->withInput()->withErrors(['username' => 'Un usuario de Directorio Activo necesita su cuenta de red en el campo «usuario».']);
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['department'] = \App\Models\Unidad::find($validated['unidad_id'] ?? null)?->nombre;
        $user->update($validated);

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'actualizar_usuario',
                "Se modificaron los datos del usuario {$user->name} (ID: #{$user->id})",
                $user
            );
        }

        return redirect()->route('users.index')->with('success', 'Datos del usuario actualizados correctamente.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta de usuario activa.');
        }

        $userName = $user->name;
        $user->delete();

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'eliminar_usuario',
                "Se eliminó permanentemente al usuario {$userName} (ID: #{$user->id})"
            );
        }

        return redirect()->route('users.index')->with('success', "Usuario {$userName} eliminado del sistema.");
    }
}
