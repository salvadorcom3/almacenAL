@extends('layouts.app')
@section('title', 'Catálogo de artículos')
@section('header_title', 'Artículos')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel title="Catálogo de artículos" subtitle="Bienes de uso y consumo con existencia y costo promedio ponderado.">
        <x-slot:icon><x-ui.icon name="barcode" class="w-5 h-5" /></x-slot:icon>
        @if($puedeEditar)
            <button type="button" data-modal-open="articuloNuevo" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-bold cursor-pointer"><x-ui.icon name="plus" class="w-4 h-4 text-emerald-400" /> Nuevo artículo</button>
            <x-ui.button variant="glass" icon="barcode" :href="route('articulos.captura')">Captura con lector</x-ui.button>
            <x-ui.button variant="glass" icon="file-excel" :href="route('reportes.existencias', 'xlsx')">Excel</x-ui.button>
        @endif
    </x-ribbon-panel>

    <form method="GET" class="p-4 border-b border-slate-200 grid sm:grid-cols-4 gap-3 items-end">
        <label class="block sm:col-span-2"><span class="{{ $lbl }}">Buscar</span><input name="q" value="{{ request('q') }}" placeholder="Código, código de barras o nombre" class="{{ $inp }}"></label>
        <label class="block"><span class="{{ $lbl }}">Específico</span>
            <select name="especifico" class="{{ $inp }}"><option value="">Todos</option>@foreach($especificos as $e)<option value="{{ $e->id }}" @selected(request('especifico') == $e->id)>{{ $e->codigo }} · {{ $e->nombre }}</option>@endforeach</select>
        </label>
        <div class="flex gap-2">
            <select name="nivel" class="{{ $inp }}"><option value="">Toda existencia</option><option value="bajo" @selected(request('nivel') === 'bajo')>Bajo mínimo</option><option value="agotado" @selected(request('nivel') === 'agotado')>Agotados</option></select>
            <button class="h-[42px] px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold cursor-pointer"><x-ui.icon name="search" class="w-4 h-4" /></button>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr>
                <th class="{{ $th }}">Código</th><th class="{{ $th }}">Artículo</th><th class="{{ $th }}">Específico</th><th class="{{ $th }}">U. medida</th>
                <th class="{{ $th }} text-right">Existencia</th>@if($puedeEditar)<th class="{{ $th }} text-right">Costo prom.</th><th class="{{ $th }} text-right">Valor</th>@endif
                <th class="{{ $th }}">Estado</th>@if($puedeEditar)<th class="{{ $th }}"></th>@endif
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($articulos as $a)
                    <tr class="hover:bg-slate-50/60 {{ $a->activo ? '' : 'opacity-60' }}">
                        <td class="{{ $td }} font-mono text-xs whitespace-nowrap">{{ $a->codigo }}@if($a->codigo_barras)<span class="flex items-center gap-1 text-[10px] text-slate-400 mt-0.5" title="Código de barras"><x-ui.icon name="barcode" class="w-3 h-3" />{{ $a->codigo_barras }}</span>@endif</td>
                        <td class="{{ $td }}"><span class="font-semibold text-slate-900">{{ $a->nombre }}</span>@if($a->ubicacion)<span class="block text-[11px] text-slate-400">{{ $a->ubicacion }}</span>@endif</td>
                        <td class="{{ $td }} text-xs font-mono">{{ $a->especifico->codigo }}</td>
                        <td class="{{ $td }} text-xs">{{ $a->unidad_medida }}</td>
                        <td class="{{ $td }} text-right font-bold">{{ number_format((float) $a->existencia, 2) }}</td>
                        @if($puedeEditar)
                            <td class="{{ $td }} text-right text-xs">${{ number_format((float) $a->costo_promedio, 4) }}</td>
                            <td class="{{ $td }} text-right">${{ number_format($a->valor, 2) }}</td>
                        @endif
                        <td class="{{ $td }}"><x-ui.status :color="$a->nivel[0]">{{ $a->nivel[1] }}</x-ui.status></td>
                        @if($puedeEditar)
                            <td class="{{ $td }} text-right whitespace-nowrap"><x-ui.button size="sm" variant="secondary" icon="eye" :href="route('articulos.show', $a)">Kardex</x-ui.button></td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="9" class="p-10 text-center text-xs text-slate-500">No hay artículos con esos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $articulos->links() }}</div>
</div>

@if($puedeEditar)
<x-ui.modal id="articuloNuevo" title="Nuevo artículo" subtitle="Se crea con existencia cero; entra al inventario con un ingreso." icon="plus" size="lg" :action="route('articulos.store')" sheet>
    @include('almacen.articulos._form', ['a' => null])
    <x-slot:footer><button type="button" data-modal-close>Cancelar</button><button type="submit">Guardar</button></x-slot:footer>
</x-ui.modal>
@endif
@endsection
