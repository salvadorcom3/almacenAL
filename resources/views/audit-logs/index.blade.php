@extends('layouts.app')

@section('title', 'Bitácora de Auditoría')
@section('header_title', 'Bitácora de Actividades y Auditoría')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Ribbon Header -->
        <div class="relative overflow-hidden bg-[#0F172A] px-6 sm:px-8 py-5 md:py-6 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b-[3px] border-[#1E3A5F] group min-h-[110px]">
            <!-- Velo Institucional Translúcido -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/75 to-[#0F172A]/50 backdrop-blur-xs pointer-events-none"></div>
            <div class="absolute inset-0 ring-1 ring-inset ring-white/10 pointer-events-none"></div>

            <div class="relative z-10 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-white flex-shrink-0 shadow-inner">
                    <svg class="w-6 h-6 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white leading-tight drop-shadow-md font-panel-title">
                        Registro de Auditoría y Trazabilidad
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed drop-shadow font-panel-subtitle mt-0.5">Trazabilidad de acciones de seguridad, modificaciones y accesos de usuarios.</p>
                </div>
            </div>

            <div class="relative z-10 flex items-center gap-2.5 flex-wrap">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/15 backdrop-blur-md text-slate-200 border border-white/15 font-mono shadow-inner transition">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ date('d/m/Y') }}
                </span>
            </div>
        </div>

        <!-- Métricas -->
        <div class="grid grid-cols-3 divide-x divide-slate-100 border-b border-slate-100 text-center">
            <div class="py-3"><p class="text-lg font-bold text-slate-900">{{ number_format($stats['total']) }}</p><p class="text-[10px] uppercase font-bold text-slate-400">Registros</p></div>
            <div class="py-3"><p class="text-lg font-bold text-slate-900">{{ number_format($stats['today']) }}</p><p class="text-[10px] uppercase font-bold text-slate-400">Hoy</p></div>
            <div class="py-3"><p class="text-lg font-bold text-slate-900">{{ number_format($stats['users_today']) }}</p><p class="text-[10px] uppercase font-bold text-slate-400">Usuarios activos hoy</p></div>
        </div>

        <!-- Buscador y Filtros -->
        <div class="p-4 sm:p-5 bg-white border-b border-slate-100">
            <form action="{{ route('audit-logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-4">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Buscar por acción, detalle, usuario o IP</label>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Ej. login, 192.168.1.1, Carlos..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none h-[38px]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Módulo</label>
                    <select name="module" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none h-[38px]">
                        <option value="">Todos</option>
                        @foreach($modules as $m)
                            <option value="{{ $m }}" @selected($module === $m)>{{ config("institutional.audit.modules.$m", ucfirst($m)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Desde</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none h-[38px]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Hasta</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none h-[38px]">
                </div>
                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 bg-[#0F2744] hover:bg-[#1E3A5F] text-white font-semibold text-sm py-2 px-3 rounded-xl shadow-md transition cursor-pointer flex items-center justify-center gap-1.5 h-[38px]">
                        <x-ui.icon name="search" class="w-4 h-4" /><span>Filtrar</span>
                    </button>
                    <a href="{{ route('audit-logs.export', request()->query()) }}" title="Exportar CSV" class="px-3 text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-xl transition flex items-center justify-center h-[38px] text-xs font-bold">CSV</a>
                    @if(request()->hasAny(['search','module','action','start_date','end_date']))
                        <a href="{{ route('audit-logs.index') }}" class="p-2 text-slate-500 hover:text-slate-800 bg-slate-100 rounded-xl transition flex items-center justify-center h-[38px] w-[38px]">&times;</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-bold uppercase">
                        <th class="py-3 px-4">Fecha y Hora</th>
                        <th class="py-3 px-4">Usuario</th>
                        <th class="py-3 px-4">Módulo</th>
                        <th class="py-3 px-4">Acción</th>
                        <th class="py-3 px-4">Descripción</th>
                        <th class="py-3 px-4">Dirección IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                {{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : 'N/A' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-800">
                                {{ $log->user_name ?? $log->user->name ?? 'Sistema / Invitado' }}
                                @if($log->user_role)<span class="block text-[10px] font-medium text-slate-400">{{ config('institutional.roles.'.$log->user_role, $log->user_role) }}</span>@endif
                            </td>
                            <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $log->module_label }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-md font-bold bg-slate-100 border border-slate-200 text-slate-700 whitespace-nowrap">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-700 max-w-md truncate">
                                {{ $log->description }}
                            </td>
                            <td class="py-3 px-4 text-slate-500 font-mono text-[11px]">
                                {{ $log->ip_address ?? '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                No se encontraron registros de auditoría.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
