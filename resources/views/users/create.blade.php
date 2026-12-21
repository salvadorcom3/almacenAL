@extends('layouts.app')

@section('title', 'Nuevo Usuario')
@section('header_title', 'Alta de Usuario')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Ribbon Header -->
        <div class="bg-[#0F172A] px-6 py-4 text-white border-b-[3px] border-[#1E3A5F] flex items-center justify-between">
            <h2 class="text-base font-bold">Registrar Nuevo Usuario</h2>
            <a href="{{ route('users.index') }}" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition inline-flex items-center gap-1 cursor-pointer">
                <span>&larr; Volver</span>
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="p-6 space-y-5" id="userCreateForm">
            @includeIf('users._ldap-lookup')
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico Oficial *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Usuario / Nick</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">DUI / Identificación</label>
                    <input type="text" name="document_id" value="{{ old('document_id') }}" placeholder="00000000-0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. Expediente / Carnet</label>
                    <input type="text" name="file_number" value="{{ old('file_number') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Unidad organizativa</label>
                    <select name="unidad_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none"><option value="">— Sin unidad —</option>@foreach($unidades as $u)<option value="{{ $u->id }}" @selected(old('unidad_id') == $u->id)>{{ $u->nombre }}</option>@endforeach</select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Rol de Acceso *</label>
                    <select name="role" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Solicitante</option>
                        <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Jefe de unidad (aprueba)</option>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Guardalmacén</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administración</option>
                    </select>
                </div>
            </div>

            <!-- Credenciales de Acceso -->
            <div id="localPasswordBox" class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold uppercase text-slate-700">Contraseña de Acceso *</label>
                    <button type="button" onclick="generateUserPassword()" class="text-xs text-[#0F2744] hover:text-[#1E3A5F] font-bold inline-flex items-center gap-1 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Generar Clave Aleatoria</span>
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="relative">
                        <input type="password" name="password" id="user_password" required minlength="8" placeholder="Mínimo 8 caracteres" class="w-full pl-3.5 pr-9 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                        <button type="button" onclick="togglePasswordVisibility('user_password', 'eye_1')" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer" title="Mostrar/Ocultar contraseña">
                            <svg id="eye_1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="user_password_confirmation" required minlength="8" placeholder="Confirmar contraseña" class="w-full pl-3.5 pr-9 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none">
                        <button type="button" onclick="togglePasswordVisibility('user_password_confirmation', 'eye_2')" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer" title="Mostrar/Ocultar contraseña">
                            <svg id="eye_2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="send_welcome_email" value="1" {{ old('send_welcome_email', '1') ? 'checked' : '' }} class="rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                    <span class="text-xs text-slate-700 font-medium">Enviar correo electrónico con las credenciales de bienvenida (SafeMail)</span>
                </label>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition">Cancelar</a>
                <button type="submit" class="px-5 py-2.5 bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Guardar Usuario</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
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

    function generateUserPassword() {
        const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%&*';
        let pass = '';
        for (let i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        const p1 = document.getElementById('user_password');
        const p2 = document.getElementById('user_password_confirmation');
        if (p1) {
            p1.type = 'text';
            p1.value = pass;
        }
        if (p2) {
            p2.type = 'text';
            p2.value = pass;
        }
    }
</script>
@endsection
