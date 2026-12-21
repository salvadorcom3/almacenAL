@extends('layouts.app')
@section('title', 'Panel del almacén')
@section('header_title', 'Panel')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <x-ribbon-panel title="Almacén institucional" subtitle="{{ auth()->user()->name }} · {{ config('institutional.roles.' . auth()->user()->role) }}{{ auth()->user()->unidad ? ' · ' . auth()->user()->unidad->nombre : '' }}">
            <x-slot:icon><x-ui.icon name="building" class="w-5 h-5" /></x-slot:icon>
            <x-ui.button variant="glass" icon="plus" :href="route('requisiciones.create')">Nueva requisición</x-ui.button>
            @if($almacen)<x-ui.button variant="glass" icon="download" :href="route('ingresos.create')">Registrar ingreso</x-ui.button>@endif
        </x-ribbon-panel>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($tarjetas as [$label, $valor, $icono, $url])
            <a href="{{ $url }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm hover:border-[#1E3A5F] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-[#0F2744]"><x-ui.icon :name="$icono" class="w-4 h-4" /></span>
                    <x-ui.icon name="arrow-right" class="w-4 h-4 text-slate-300 group-hover:text-[#0F2744] transition" />
                </div>
                <p class="text-2xl font-black text-slate-900 mt-3">{{ $valor }}</p>
                <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">{{ $label }}</p>
            </a>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900">Requisiciones en curso</h3>
                <span class="text-[11px] text-slate-500">Consumo del mes: <strong class="text-slate-800">${{ number_format($consumoMes, 2) }}</strong></span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($pendientes as $r)
                    <a href="{{ route('requisiciones.show', $r) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-800 font-mono">{{ $r->correlativo }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $r->unidad->nombre }} · {{ $r->solicitante->name }} · {{ $r->fecha->format('d/m/Y') }}</p>
                        </div>
                        <x-ui.status :color="$r->estado_info[0]">{{ $r->estado_info[1] }}</x-ui.status>
                    </a>
                @empty
                    <p class="p-8 text-center text-xs text-slate-500">No hay requisiciones pendientes.</p>
                @endforelse
            </div>
        </div>

        @if($almacen)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900">Existencias en o bajo el mínimo</h3>
                <a href="{{ route('articulos.index', ['nivel' => 'bajo']) }}" class="text-[11px] font-bold text-[#0F2744] hover:underline">Ver todos</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($bajos as $a)
                    <a href="{{ route('articulos.show', $a) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ $a->nombre }}</p>
                            <p class="text-[11px] text-slate-500 font-mono">{{ $a->codigo }} · mínimo {{ number_format((float) $a->stock_minimo, 2) }}</p>
                        </div>
                        <span class="text-sm font-black {{ (float) $a->existencia <= 0 ? 'text-rose-600' : 'text-amber-600' }}">{{ number_format((float) $a->existencia, 2) }}</span>
                        <span class="text-[11px] text-slate-400 w-16">{{ $a->unidad_medida }}</span>
                    </a>
                @empty
                    <p class="p-8 text-center text-xs text-slate-500">Todas las existencias están sobre su mínimo.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden lg:col-span-2">
            <div class="px-5 py-4 border-b border-slate-200"><h3 class="text-sm font-extrabold text-slate-900">Últimos movimientos del kardex</h3></div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead><tr><th class="{{ $th }}">Fecha</th><th class="{{ $th }}">Documento</th><th class="{{ $th }}">Artículo</th><th class="{{ $th }}">Unidad</th><th class="{{ $th }} text-right">Cantidad</th><th class="{{ $th }} text-right">Total</th><th class="{{ $th }} text-right">Saldo</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($movimientos as $m)
                            <tr>
                                <td class="{{ $td }} whitespace-nowrap">{{ $m->fecha->format('d/m/Y') }}</td>
                                <td class="{{ $td }} font-mono text-xs whitespace-nowrap">{{ $m->documento }}</td>
                                <td class="{{ $td }}"><a href="{{ route('articulos.show', $m->articulo) }}" class="hover:underline">{{ $m->articulo->nombre }}</a></td>
                                <td class="{{ $td }} text-xs">{{ $m->unidad?->nombre ?? ucfirst($m->origen) }}</td>
                                <td class="{{ $td }} text-right font-bold {{ $m->tipo === 'entrada' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $m->tipo === 'entrada' ? '+' : '−' }}{{ number_format((float) $m->cantidad, 2) }}</td>
                                <td class="{{ $td }} text-right">${{ number_format((float) $m->total, 2) }}</td>
                                <td class="{{ $td }} text-right">{{ number_format((float) $m->saldo_cantidad, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-8 text-center text-xs text-slate-500">Sin movimientos todavía.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
