@extends('layouts.app')

@section('title', 'Editar Usuario: ' . $user->name)
@section('header_title', 'Modificar Usuario')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Ribbon Header -->
        <div class="bg-[#0F172A] px-6 py-4 text-white border-b-[3px] border-[#1E3A5F] flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold">Modificar Usuario: {{ $user->name }}</h2>
                <p class="text-xs text-slate-300">ID de Usuario: #{{ $user->id }}</p>
            </div>
            <a href="{{ route('users.index') }}" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition inline-flex items-center gap-1 cursor-pointer">
                <span>&larr; Volver</span>
            </a>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Usuario / Nick</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">DUI / Identificación</label>
                    <input type="text" name="document_id" value="{{ old('document_id', $user->document_id) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. Expediente / Carnet</label>
                    <input type="text" name="file_number" value="{{ old('file_number', $user->file_number) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>
            </div>

            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs font-bold text-slate-700 mb-2">Origen de autenticación</p>
                <div class="flex flex-wrap gap-4 text-xs text-slate-700">
                    <label class="inline-flex items-center gap-2 cursor-pointer"><input type="radio" name="auth_source" value="local" @checked(old('auth_source', $user->auth_source ?? 'local') !== 'ldap')> Local (contraseña propia del sistema)</label>
                    <label class="inline-flex items-center gap-2 cursor-pointer"><input type="radio" name="auth_source" value="ldap" @checked(old('auth_source', $user->auth_source) === 'ldap')> Directorio Activo (usuario de red)</label>
                </div>
                <p class="text-[11px] text-slate-500 mt-2">Con Directorio Activo, el usuario entra con su clave de red; el campo «usuario» debe ser su cuenta de red (sin el dominio).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Unidad organizativa</label>
                    <select name="unidad_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none"><option value="">— Sin unidad —</option>@foreach($unidades as $u)<option value="{{ $u->id }}" @selected(old('unidad_id', $user->unidad_id) == $u->id)>{{ $u->nombre }}</option>@endforeach</select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Rol de Acceso *</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Solicitante</option>
                        <option value="operator" {{ old('role', $user->role) === 'operator' ? 'selected' : '' }}>Jefe de unidad (aprueba)</option>
                        <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Guardalmacén</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administración</option>
                    </select>
                </div>
            </div>

            <!-- Cambio de Contraseña -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-700">Nueva Contraseña (Opcional)</label>
                    <button type="button" onclick="generateEditPassword()" class="text-xs text-[#0F2744] hover:text-[#1E3A5F] font-bold inline-flex items-center gap-1 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Generar Clave</span>
                    </button>
                </div>
                <div class="relative">
                    <input type="password" name="password" id="edit_user_password" minlength="8" placeholder="Dejar en blanco para conservar la actual" class="w-full pl-3.5 pr-9 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                    <button type="button" onclick="toggleEditPasswordVisibility('edit_user_password', 'eye_edit')" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer" title="Mostrar/Ocultar contraseña">
                        <svg id="eye_edit" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                    <span class="text-xs text-slate-700 font-semibold">Cuenta Activa (Desmarcar para suspender acceso)</span>
                </label>
            </div>

            <div class="pt-4 flex items-center justify-between border-t border-slate-100">
                <div>
                    @if($user->id !== auth()->id())
                        <button type="button" onclick="if(confirm('¿Confirmas la eliminación permanente de este usuario?')) document.getElementById('deleteUserForm').submit();" class="text-xs text-rose-600 hover:text-rose-800 font-semibold">
                            Eliminar Usuario
                        </button>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">Cancelar</a>
                    <button type="submit" class="px-5 py-2.5 bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Guardar Cambios</span>
                    </button>
                </div>
            </div>
        </form>

        @if($user->id !== auth()->id())
            <form id="deleteUserForm" action="{{ route('users.destroy', $user) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>
</div>

<script>
    function toggleEditPasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) icon.classList.add('text-[#0F2744]');
        } else {
            input.type = 'password';
            if (icon) icon.classList.remove('text-[#0F2744]');
        }
    }

    function generateEditPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%&*';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        const p1 = document.getElementById('edit_user_password');
        if (p1) {
            p1.type = 'text';
            p1.value = pass;
        }
        const icon = document.getElementById('eye_edit');
        if (icon) icon.classList.add('text-[#0F2744]');
    }
</script>
@endsection
