@extends('layouts.app')
@section('title', 'Ajuste ' . $ajuste->correlativo)
@section('header_title', 'Ajuste')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel :title="'Ajuste ' . $ajuste->correlativo" :subtitle="$ajuste->motivo_label . ' · ' . $ajuste->fecha->format('d/m/Y') . ' · ' . $ajuste->usuario->name">
        <x-slot:icon><x-ui.icon name="refresh" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('ajustes.index')">Volver</x-ui.button>
    </x-ribbon-panel>
    <p class="p-5 border-b border-slate-200 text-sm text-slate-700">{{ $ajuste->observaciones }}</p>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr><th class="{{ $th }}">Artículo</th><th class="{{ $th }} text-right">En sistema</th><th class="{{ $th }} text-right">Física</th><th class="{{ $th }} text-right">Diferencia</th><th class="{{ $th }} text-right">Costo prom.</th><th class="{{ $th }} text-right">Efecto</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($ajuste->detalles as $d)
                    @php $dif = (float) $d->diferencia; @endphp
                    <tr>
                        <td class="{{ $td }}"><a href="{{ route('articulos.show', $d->articulo) }}" class="font-semibold hover:underline">{{ $d->articulo->nombre }}</a><span class="block font-mono text-[11px] text-slate-400">{{ $d->articulo->codigo }}</span></td>
                        <td class="{{ $td }} text-right">{{ number_format((float) $d->existencia_sistema, 2) }}</td>
                        <td class="{{ $td }} text-right">{{ number_format((float) $d->existencia_fisica, 2) }}</td>
                        <td class="{{ $td }} text-right font-bold {{ $dif > 0 ? 'text-emerald-700' : ($dif < 0 ? 'text-rose-700' : 'text-slate-400') }}">{{ $dif > 0 ? '+' : '' }}{{ number_format($dif, 2) }}</td>
                        <td class="{{ $td }} text-right text-xs">${{ number_format((float) $d->costo_unitario, 4) }}</td>
                        <td class="{{ $td }} text-right font-bold">${{ number_format($dif * (float) $d->costo_unitario, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
