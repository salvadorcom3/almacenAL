@extends('layouts.app')
@section('title', 'Ingresos al almacén')
@section('header_title', 'Ingresos')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel title="Ingresos al almacén" subtitle="Compras recibidas por orden de compra, donaciones, devoluciones e inventario inicial.">
        <x-slot:icon><x-ui.icon name="download" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="plus" :href="route('ingresos.create')">Registrar ingreso</x-ui.button>
    </x-ribbon-panel>

    <form method="GET" class="p-4 border-b border-slate-200 flex flex-wrap gap-3 items-end">
        <label class="block flex-1 min-w-[200px]"><span class="{{ $lbl }}">Buscar</span><input name="q" value="{{ request('q') }}" placeholder="Correlativo, orden de compra o factura" class="{{ $inp }}"></label>
        <label class="block"><span class="{{ $lbl }}">Tipo</span><select name="tipo" class="{{ $inp }}"><option value="">Todos</option>@foreach($tipos as $k => $v)<option value="{{ $k }}" @selected(request('tipo') === $k)>{{ $v }}</option>@endforeach</select></label>
        <button class="h-[42px] px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold cursor-pointer">Filtrar</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr><th class="{{ $th }}">Correlativo</th><th class="{{ $th }}">Fecha</th><th class="{{ $th }}">Tipo</th><th class="{{ $th }}">Proveedor</th><th class="{{ $th }}">Orden de compra</th><th class="{{ $th }}">Factura</th><th class="{{ $th }} text-right">Líneas</th><th class="{{ $th }} text-right">Total</th><th class="{{ $th }}"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($ingresos as $i)
                    <tr class="hover:bg-slate-50/60">
                        <td class="{{ $td }} font-mono text-xs font-bold">{{ $i->correlativo }}</td>
                        <td class="{{ $td }}">{{ $i->fecha->format('d/m/Y') }}</td>
                        <td class="{{ $td }}"><x-ui.status :color="$i->tipo === 'compra' ? 'blue' : 'slate'">{{ $i->tipo_label }}</x-ui.status></td>
                        <td class="{{ $td }}">{{ $i->proveedor?->nombre ?? '—' }}</td>
                        <td class="{{ $td }} font-mono text-xs">{{ $i->orden_compra ?? '—' }}</td>
                        <td class="{{ $td }} font-mono text-xs">{{ $i->factura ?? '—' }}</td>
                        <td class="{{ $td }} text-right">{{ $i->detalles_count }}</td>
                        <td class="{{ $td }} text-right font-bold">${{ number_format((float) $i->total, 2) }}</td>
                        <td class="{{ $td }} text-right"><x-ui.button size="sm" variant="secondary" icon="eye" :href="route('ingresos.show', $i)">Ver</x-ui.button></td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="p-10 text-center text-xs text-slate-500">Sin ingresos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $ingresos->links() }}</div>
</div>
@endsection
