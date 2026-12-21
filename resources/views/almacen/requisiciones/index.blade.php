@extends('layouts.app')
@section('title', 'Requisiciones')
@section('header_title', 'Requisiciones')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel title="Requisiciones de materiales" subtitle="Solicitud de la unidad → aprobación de la jefatura → despacho del almacén.">
        <x-slot:icon><x-ui.icon name="clipboard" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="plus" :href="route('requisiciones.create')">Nueva requisición</x-ui.button>
    </x-ribbon-panel>

    <div class="flex items-center gap-1 overflow-x-auto px-4 pt-3 border-b border-slate-200">
        @foreach(['' => 'Todas'] + array_map(fn ($e) => $e[1], $estados) as $k => $v)
            <a href="{{ route('requisiciones.index', array_filter(['estado' => $k, 'q' => request('q')])) }}" class="min-h-[44px] flex items-center px-4 text-xs font-bold whitespace-nowrap border-b-2 {{ (string) request('estado') === (string) $k ? 'border-[#0F2744] text-[#0F2744]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">{{ $v }}</a>
        @endforeach
        <form method="GET" class="ml-auto mb-2 flex-shrink-0">
            <input type="hidden" name="estado" value="{{ request('estado') }}">
            <input name="q" value="{{ request('q') }}" placeholder="REQ-2026-..." class="w-40 px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono outline-none focus:border-[#0F172A]">
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr><th class="{{ $th }}">Correlativo</th><th class="{{ $th }}">Fecha</th><th class="{{ $th }}">Unidad</th><th class="{{ $th }}">Solicitante</th><th class="{{ $th }} text-right">Líneas</th><th class="{{ $th }}">Estado</th><th class="{{ $th }} text-right">Valor despachado</th><th class="{{ $th }}"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($requisiciones as $r)
                    <tr class="hover:bg-slate-50/60">
                        <td class="{{ $td }} font-mono text-xs font-bold">{{ $r->correlativo }}</td>
                        <td class="{{ $td }}">{{ $r->fecha->format('d/m/Y') }}</td>
                        <td class="{{ $td }}">{{ $r->unidad->nombre }}</td>
                        <td class="{{ $td }}">{{ $r->solicitante->name }}</td>
                        <td class="{{ $td }} text-right">{{ $r->detalles_count }}</td>
                        <td class="{{ $td }}"><x-ui.status :color="$r->estado_info[0]">{{ $r->estado_info[1] }}</x-ui.status></td>
                        <td class="{{ $td }} text-right">{{ $r->estado === 'despachada' ? '$' . number_format((float) $r->total, 2) : '—' }}</td>
                        <td class="{{ $td }} text-right"><x-ui.button size="sm" variant="secondary" icon="eye" :href="route('requisiciones.show', $r)">Abrir</x-ui.button></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-10 text-center text-xs text-slate-500">No hay requisiciones.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $requisiciones->links() }}</div>
</div>
@endsection
