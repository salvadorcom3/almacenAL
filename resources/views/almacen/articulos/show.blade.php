@extends('layouts.app')
@section('title', 'Kardex ' . $articulo->codigo)
@section('header_title', 'Kardex')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel :title="$articulo->nombre" :subtitle="$articulo->codigo . ' · ' . $articulo->especifico->etiqueta">
        <x-slot:icon><x-ui.icon name="barcode" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('articulos.index')">Volver</x-ui.button>
        <button type="button" data-modal-open="articuloEditar" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-bold cursor-pointer"><x-ui.icon name="pencil" class="w-4 h-4" /> Editar</button>
    </x-ribbon-panel>

    <div class="grid sm:grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-slate-200 border-b border-slate-200">
        @foreach([['Existencia', number_format((float) $articulo->existencia, 2) . ' ' . $articulo->unidad_medida], ['Costo promedio', '$' . number_format((float) $articulo->costo_promedio, 4)], ['Valor en inventario', '$' . number_format($articulo->valor, 2)], ['Mínimo / máximo', number_format((float) $articulo->stock_minimo, 2) . ' / ' . number_format((float) $articulo->stock_maximo, 2)]] as [$k, $v])
            <div class="p-4"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $k }}</p><p class="text-lg font-black text-slate-900 mt-1">{{ $v }}</p></div>
        @endforeach
        <div class="p-4 flex flex-col items-center justify-center gap-1">
            <div class="[&_svg]:max-w-full">{!! $barcode !!}</div>
            <p class="text-[10px] text-slate-500 font-mono">Sistema {{ $articulo->codigo }}</p>
            <p class="text-[10px] text-slate-500 font-mono flex items-center gap-1"><x-ui.icon name="barcode" class="w-3 h-3" />{{ $articulo->codigo_barras ? 'Barras ' . $articulo->codigo_barras : 'Sin código de barras' }}</p>
            <x-ui.status :color="$articulo->nivel[0]">{{ $articulo->nivel[1] }}</x-ui.status>
        </div>
    </div>

    <form method="GET" class="p-4 border-b border-slate-200 flex flex-wrap items-end gap-3">
        <label class="block"><span class="{{ $lbl }}">Desde</span><input type="date" name="desde" value="{{ $desde }}" class="{{ $inp }}"></label>
        <label class="block"><span class="{{ $lbl }}">Hasta</span><input type="date" name="hasta" value="{{ $hasta }}" class="{{ $inp }}"></label>
        <button class="h-[42px] px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold cursor-pointer">Consultar</button>
        <div class="ml-auto flex gap-2">
            <x-ui.button variant="secondary" icon="file-excel" :href="route('articulos.kardex.excel', [$articulo, 'desde' => $desde, 'hasta' => $hasta])" data-preloader="true">Excel</x-ui.button>
            <x-ui.button variant="secondary" icon="file-pdf" :href="route('articulos.kardex.pdf', [$articulo, 'desde' => $desde, 'hasta' => $hasta])" target="_blank">PDF</x-ui.button>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr>
                <th class="{{ $th }}">Fecha</th><th class="{{ $th }}">Documento</th><th class="{{ $th }}">Unidad / origen</th>
                <th class="{{ $th }} text-right">Entrada</th><th class="{{ $th }} text-right">Salida</th><th class="{{ $th }} text-right">Costo unit.</th><th class="{{ $th }} text-right">Total</th>
                <th class="{{ $th }} text-right">Saldo</th><th class="{{ $th }} text-right">Costo prom.</th><th class="{{ $th }} text-right">Saldo valor</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                <tr class="bg-slate-50/70">
                    <td colspan="7" class="{{ $td }} text-xs font-bold text-slate-500">Saldo al {{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }}</td>
                    <td class="{{ $td }} text-right font-bold">{{ number_format((float) ($saldoInicial->saldo_cantidad ?? 0), 2) }}</td>
                    <td class="{{ $td }} text-right text-xs">${{ number_format((float) ($saldoInicial->saldo_costo ?? 0), 4) }}</td>
                    <td class="{{ $td }} text-right font-bold">${{ number_format((float) ($saldoInicial->saldo_valor ?? 0), 2) }}</td>
                </tr>
                @forelse($movimientos as $m)
                    @php $doc = match ($m->origen) { 'ingreso' => route('ingresos.show', $m->referencia_id), 'requisicion' => route('requisiciones.show', $m->referencia_id), 'ajuste' => route('ajustes.show', $m->referencia_id), default => '#' }; @endphp
                    <tr>
                        <td class="{{ $td }} whitespace-nowrap">{{ $m->fecha->format('d/m/Y') }}</td>
                        <td class="{{ $td }} whitespace-nowrap"><a href="{{ $doc }}" class="font-mono text-xs text-[#0F2744] hover:underline">{{ $m->documento }}</a></td>
                        <td class="{{ $td }} text-xs">{{ $m->unidad?->nombre ?? ucfirst($m->origen) }}</td>
                        <td class="{{ $td }} text-right text-emerald-700 font-semibold">{{ $m->tipo === 'entrada' ? number_format((float) $m->cantidad, 2) : '' }}</td>
                        <td class="{{ $td }} text-right text-rose-700 font-semibold">{{ $m->tipo === 'salida' ? number_format((float) $m->cantidad, 2) : '' }}</td>
                        <td class="{{ $td }} text-right text-xs">${{ number_format((float) $m->costo_unitario, 4) }}</td>
                        <td class="{{ $td }} text-right">${{ number_format((float) $m->total, 2) }}</td>
                        <td class="{{ $td }} text-right font-bold">{{ number_format((float) $m->saldo_cantidad, 2) }}</td>
                        <td class="{{ $td }} text-right text-xs">${{ number_format((float) $m->saldo_costo, 4) }}</td>
                        <td class="{{ $td }} text-right font-bold">${{ number_format((float) $m->saldo_valor, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="p-8 text-center text-xs text-slate-500">Sin movimientos en el período.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<x-ui.modal id="articuloEditar" title="Editar artículo" :subtitle="$articulo->codigo" icon="pencil" size="lg" :action="route('articulos.update', $articulo)" method="PUT" sheet>
    @include('almacen.articulos._form', ['a' => $articulo])
    <x-slot:footer><button type="button" data-modal-close>Cancelar</button><button type="submit">Guardar</button></x-slot:footer>
</x-ui.modal>
@endsection
