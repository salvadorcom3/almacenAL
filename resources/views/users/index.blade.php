@extends('layouts.app')

@section('title', 'Padrón de Usuarios')
@section('header_title', 'Administración de Usuarios y Accesos')

@section('content')
<div class="space-y-6">
    <!-- Panel Hero Bento Ribbon (#0F172A + Borde Azul #1E3A5F) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="relative overflow-hidden bg-[#0F172A] px-6 sm:px-8 py-5 md:py-6 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b-[3px] border-[#1E3A5F] group min-h-[110px]">
            <!-- Velo Institucional Translúcido -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/75 to-[#0F172A]/50 backdrop-blur-xs pointer-events-none"></div>
            <div class="absolute inset-0 ring-1 ring-inset ring-white/10 pointer-events-none"></div>

            <div class="relative z-10 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-white flex-shrink-0 shadow-inner">
                    <svg class="w-6 h-6 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white leading-tight drop-shadow-md font-panel-title">
                        Padrón y Directorio de Usuarios
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed drop-shadow font-panel-subtitle mt-0.5">Control de cuentas, perfiles de acceso y dependencias institucionales.</p>
                </div>
            </div>

            <div class="relative z-10 flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('users.create') }}" class="bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/20 text-xs font-semibold px-3.5 py-2 rounded-xl shadow-inner flex items-center gap-1.5 transition cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <span>Nuevo Usuario</span>
                </a>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/15 backdrop-blur-md text-slate-200 border border-white/15 font-mono shadow-inner transition">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ date('d/m/Y') }}
                </span>
            </div>
        </div>

        <!-- Buscador y Filtros -->
        <div class="p-4 sm:p-5 bg-white">
            <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-7">
                    <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Buscar por Nombre, DUI/Identificación, Correo o Unidad</label>
                    <div class="relative">
                        <input type="text" id="search" name="search" value="{{ $search ?? '' }}" autocomplete="off" placeholder="Ej. Carlos Martínez, 04512345-6, carlos@institucion.gob..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition h-[38px]">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="sm:col-span-3">
                    <label for="role" class="block text-xs font-semibold text-slate-600 mb-1">Rol de Acceso</label>
                    <select id="role" name="role" onchange="this.form.submit()" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 focus:bg-white transition h-[38px]">
                        <option value="">Todos los roles</option>
                        <option value="admin" {{ ($selectedRole ?? '') === 'admin' ? 'selected' : '' }}>Administración</option>
                        <option value="staff" {{ ($selectedRole ?? '') === 'staff' ? 'selected' : '' }}>Guardalmacén</option>
                        <option value="operator" {{ ($selectedRole ?? '') === 'operator' ? 'selected' : '' }}>Jefe de unidad</option>
                        <option value="user" {{ ($selectedRole ?? '') === 'user' ? 'selected' : '' }}>Solicitante</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 bg-[#0F2744] hover:bg-[#1E3A5F] text-white font-semibold text-sm py-2 px-4 rounded-xl shadow-md hover:shadow-lg transition cursor-pointer flex items-center justify-center gap-1.5 h-[38px]">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Filtrar</span>
                    </button>
                    @if(!empty($search) || !empty($selectedRole))
                        <a href="{{ route('users.index') }}" class="p-2 text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition flex items-center justify-center h-[38px] w-[38px]" title="Limpiar Filtros">
                            &times;
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla Institucional de Usuarios -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-xs text-slate-500 font-semibold uppercase">
                        <th class="py-3.5 px-4">Usuario</th>
                        <th class="py-3.5 px-4">Identificación / Unidad</th>
                        <th class="py-3.5 px-4">Rol</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 leading-tight">{{ $user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="text-xs font-semibold text-slate-700">{{ $user->document_id ?? 'Sin documento' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $user->department ?? 'General' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-bold border {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 border-purple-200' : ($user->role === 'staff' ? 'bg-blue-100 text-blue-800 border-blue-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                    {{ config('institutional.roles.' . $user->role, ucfirst($user->role)) }}
                                </span>
                                @if($user->auth_source === 'ldap')<span class="ml-1 px-1.5 py-0.5 rounded-md text-[10px] font-bold border bg-blue-50 text-blue-800 border-blue-200" title="Entra con su usuario de red">AD</span>@endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $user->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    {{ $user->is_active ? 'Activo' : 'Suspendido' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="px-3 py-1.5 bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-xs font-semibold rounded-xl shadow-md hover:shadow-lg transition flex items-center gap-1 cursor-pointer" title="Editar Perfil">
                                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        <span>Editar</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                No se encontraron usuarios con los criterios indicados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
