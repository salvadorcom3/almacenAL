@extends('layouts.app')
@section('title', 'Ingreso ' . $ingreso->correlativo)
@section('header_title', 'Ingreso')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel :title="'Ingreso ' . $ingreso->correlativo" :subtitle="$ingreso->tipo_label . ' · ' . $ingreso->fecha->format('d/m/Y') . ' · registrado por ' . $ingreso->usuario->name">
        <x-slot:icon><x-ui.icon name="download" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('ingresos.index')">Volver</x-ui.button>
        <x-ui.button variant="glass" icon="file-pdf" :href="route('ingresos.pdf', $ingreso)" target="_blank">Acta de recepción</x-ui.button>
    </x-ribbon-panel>

    <dl class="grid sm:grid-cols-4 gap-4 p-5 border-b border-slate-200 text-sm">
        @foreach(['Proveedor' => $ingreso->proveedor?->nombre, 'Orden de compra' => $ingreso->orden_compra, 'Factura / CCF' => $ingreso->factura, 'Acta de recepción' => $ingreso->acta_recepcion] as $k => $v)
            <div><dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $k }}</dt><dd class="font-semibold text-slate-900 mt-0.5">{{ $v ?: '—' }}</dd></div>
        @endforeach
        @if($ingreso->observaciones)<div class="sm:col-span-4"><dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Observaciones</dt><dd class="text-slate-700 mt-0.5">{{ $ingreso->observaciones }}</dd></div>@endif
    </dl>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr><th class="{{ $th }}">Código</th><th class="{{ $th }}">Artículo</th><th class="{{ $th }}">Específico</th><th class="{{ $th }} text-right">Cantidad</th><th class="{{ $th }} text-right">Costo unitario</th><th class="{{ $th }} text-right">Subtotal</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($ingreso->detalles as $d)
                    <tr>
                        <td class="{{ $td }} font-mono text-xs">{{ $d->articulo->codigo }}</td>
                        <td class="{{ $td }}"><a href="{{ route('articulos.show', $d->articulo) }}" class="hover:underline">{{ $d->articulo->nombre }}</a></td>
                        <td class="{{ $td }} font-mono text-xs">{{ $d->articulo->especifico->codigo }}</td>
                        <td class="{{ $td }} text-right">{{ number_format((float) $d->cantidad, 2) }} <span class="text-[11px] text-slate-400">{{ $d->articulo->unidad_medida }}</span></td>
                        <td class="{{ $td }} text-right">${{ number_format((float) $d->costo_unitario, 4) }}</td>
                        <td class="{{ $td }} text-right font-bold">${{ number_format((float) $d->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr class="bg-slate-50"><td colspan="5" class="{{ $td }} text-right font-bold">Total</td><td class="{{ $td }} text-right text-lg font-black text-slate-900">${{ number_format((float) $ingreso->total, 2) }}</td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
