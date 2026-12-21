@extends('layouts.app')
@section('title', 'Ajustes de inventario')
@section('header_title', 'Ajustes')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel title="Ajustes y toma física" subtitle="Cuadre de existencias contra el conteo físico, mermas, vencimientos y daños.">
        <x-slot:icon><x-ui.icon name="refresh" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="plus" :href="route('ajustes.create')">Nuevo ajuste</x-ui.button>
    </x-ribbon-panel>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr><th class="{{ $th }}">Correlativo</th><th class="{{ $th }}">Fecha</th><th class="{{ $th }}">Motivo</th><th class="{{ $th }}">Responsable</th><th class="{{ $th }} text-right">Artículos</th><th class="{{ $th }}"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($ajustes as $a)
                    <tr class="hover:bg-slate-50/60">
                        <td class="{{ $td }} font-mono text-xs font-bold">{{ $a->correlativo }}</td>
                        <td class="{{ $td }}">{{ $a->fecha->format('d/m/Y') }}</td>
                        <td class="{{ $td }}">{{ $a->motivo_label }}</td>
                        <td class="{{ $td }}">{{ $a->usuario->name }}</td>
                        <td class="{{ $td }} text-right">{{ $a->detalles_count }}</td>
                        <td class="{{ $td }} text-right"><x-ui.button size="sm" variant="secondary" icon="eye" :href="route('ajustes.show', $a)">Ver</x-ui.button></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-10 text-center text-xs text-slate-500">Sin ajustes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $ajustes->links() }}</div>
</div>
@endsection
