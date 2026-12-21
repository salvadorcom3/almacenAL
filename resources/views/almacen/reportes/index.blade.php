@extends('layouts.app')
@section('title', 'Reportes del almacén')
@section('header_title', 'Reportes')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <x-ribbon-panel title="Reportes del almacén" subtitle="Existencias valoradas para el cierre contable, consumo por unidad y movimientos del período.">
            <x-slot:icon><x-ui.icon name="file-excel" class="w-5 h-5" /></x-slot:icon>
        </x-ribbon-panel>

        <div class="grid md:grid-cols-3 gap-0 divide-y md:divide-y-0 md:divide-x divide-slate-200">
            <div class="p-5 space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900">Existencias valoradas</h3>
                <p class="text-xs text-slate-500">Inventario a la fecha, agrupado por específico de gasto, a costo promedio ponderado.</p>
                <div class="flex gap-2">
                    <x-ui.button size="sm" icon="file-excel" :href="route('reportes.existencias', 'xlsx')">Excel</x-ui.button>
                    <x-ui.button size="sm" variant="secondary" icon="file-pdf" :href="route('reportes.existencias', 'pdf')" target="_blank">PDF</x-ui.button>
                </div>
            </div>
            <form method="GET" action="{{ route('reportes.consumo') }}" class="p-5 space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900">Consumo por unidad</h3>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="desde" value="{{ $desde }}" class="{{ $inp }}">
                    <input type="date" name="hasta" value="{{ $hasta }}" class="{{ $inp }}">
                </div>
                <select name="unidad" class="{{ $inp }}"><option value="">Todas las unidades</option>@foreach($unidades as $u)<option value="{{ $u->id }}">{{ $u->nombre }}</option>@endforeach</select>
                <x-ui.button size="sm" icon="file-excel">Descargar Excel</x-ui.button>
            </form>
            <form method="GET" action="{{ route('reportes.movimientos') }}" class="p-5 space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900">Movimientos del período</h3>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="desde" value="{{ $desde }}" class="{{ $inp }}">
                    <input type="date" name="hasta" value="{{ $hasta }}" class="{{ $inp }}">
                </div>
                <p class="text-xs text-slate-500">Todas las entradas y salidas del kardex con su saldo.</p>
                <x-ui.button size="sm" icon="file-excel">Descargar Excel</x-ui.button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200"><h3 class="text-sm font-extrabold text-slate-900">Valor del inventario por específico</h3></div>
        <table class="w-full">
            <thead><tr><th class="{{ $th }}">Específico</th><th class="{{ $th }}">Nombre</th><th class="{{ $th }} text-right">Artículos</th><th class="{{ $th }} text-right">Valor</th><th class="{{ $th }}"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @php $total = $porEspecifico->sum('valor'); @endphp
                @foreach($porEspecifico->where('articulos_count', '>', 0) as $e)
                    <tr>
                        <td class="{{ $td }} font-mono text-xs font-bold">{{ $e->codigo }}</td>
                        <td class="{{ $td }}">{{ $e->nombre }}</td>
                        <td class="{{ $td }} text-right">{{ $e->articulos_count }}</td>
                        <td class="{{ $td }} text-right font-bold">${{ number_format($e->valor, 2) }}</td>
                        <td class="{{ $td }} w-1/4"><div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-[#1E3A5F]" style="width: {{ $total > 0 ? round($e->valor / $total * 100, 1) : 0 }}%"></div></div></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr class="bg-slate-50"><td colspan="3" class="{{ $td }} text-right font-bold">Total</td><td class="{{ $td }} text-right text-lg font-black">${{ number_format($total, 2) }}</td><td></td></tr></tfoot>
        </table>
    </div>
</div>
@endsection
