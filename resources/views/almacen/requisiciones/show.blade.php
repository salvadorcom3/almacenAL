@extends('layouts.app')
@section('title', 'Requisición ' . $r->correlativo)
@section('header_title', 'Requisición')

@php
    $aprobar = $r->puedeAprobar($user);
    $despachar = $r->puedeDespachar($user);
    $editable = $aprobar || $despachar;
@endphp

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel :title="'Requisición ' . $r->correlativo" :subtitle="$r->unidad->nombre . ' · ' . $r->solicitante->name . ' · ' . $r->fecha->format('d/m/Y')">
        <x-slot:icon><x-ui.icon name="clipboard" class="w-5 h-5" /></x-slot:icon>
        <x-slot:badge><x-ui.status :color="$r->estado_info[0]" class="ml-1">{{ $r->estado_info[1] }}</x-ui.status></x-slot:badge>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('requisiciones.index')">Volver</x-ui.button>
        <x-ui.button variant="glass" icon="printer" :href="route('requisiciones.pdf', $r)" target="_blank">Imprimir</x-ui.button>
    </x-ribbon-panel>

    {{-- Línea de tiempo del trámite --}}
    <ol class="grid sm:grid-cols-3 border-b border-slate-200 text-xs">
        @php
            $pasos = [
                ['Solicitada', $r->solicitante->name, $r->created_at, true],
                [$r->estado === 'rechazada' ? 'Rechazada' : 'Aprobada', $r->aprobador?->name, $r->aprobado_at, (bool) $r->aprobado_at],
                ['Despachada', $r->despachador?->name ? $r->despachador->name . ' · recibió ' . $r->recibido_por : null, $r->despachado_at, (bool) $r->despachado_at],
            ];
        @endphp
        @foreach($pasos as [$t, $quien, $cuando, $hecho])
            <li class="p-4 flex items-center gap-3 {{ !$loop->last ? 'sm:border-r border-b sm:border-b-0 border-slate-200' : '' }}">
                <span class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 {{ $hecho ? ($t === 'Rechazada' ? 'bg-rose-600 text-white' : 'bg-[#0F2744] text-white') : 'bg-slate-100 text-slate-400 border border-slate-200' }}"><x-ui.icon :name="$t === 'Rechazada' ? 'x' : 'check'" class="w-4 h-4" /></span>
                <span class="min-w-0"><span class="block font-bold text-slate-900">{{ $t }}</span><span class="block text-slate-500 truncate">{{ $hecho ? ($quien . ' · ' . $cuando?->format('d/m/Y H:i')) : 'Pendiente' }}</span></span>
            </li>
        @endforeach
    </ol>

    <div class="p-5 border-b border-slate-200 text-sm">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Justificación</p>
        <p class="text-slate-800 mt-1">{{ $r->justificacion }}</p>
        @if($r->motivo_rechazo)<x-ui.alert type="error" class="mt-3"><strong>Motivo del rechazo:</strong> {{ $r->motivo_rechazo }}</x-ui.alert>@endif
    </div>

    <form method="POST" id="formAccion" action="{{ $aprobar ? route('requisiciones.aprobar', $r) : ($despachar ? route('requisiciones.despachar', $r) : '#') }}"
          data-preloader="true" data-preloader-title="{{ $aprobar ? 'Aprobando...' : 'Registrando despacho...' }}" data-preloader-msg="Un momento">
        @csrf
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr>
                    <th class="{{ $th }}">Artículo</th><th class="{{ $th }}">U. medida</th>
                    @if($despachar)<th class="{{ $th }} text-right">Existencia</th>@endif
                    <th class="{{ $th }} text-right">Solicitada</th><th class="{{ $th }} text-right">Aprobada</th><th class="{{ $th }} text-right">Despachada</th>
                    @if($r->estado === 'despachada')<th class="{{ $th }} text-right">Costo unit.</th><th class="{{ $th }} text-right">Subtotal</th>@endif
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($r->detalles as $d)
                        <tr>
                            <td class="{{ $td }}"><span class="font-semibold text-slate-900">{{ $d->articulo->nombre }}</span><span class="block font-mono text-[11px] text-slate-400">{{ $d->articulo->codigo }}</span></td>
                            <td class="{{ $td }} text-xs">{{ $d->articulo->unidad_medida }}</td>
                            @if($despachar)
                                <td class="{{ $td }} text-right font-bold {{ (float) $d->articulo->existencia < (float) $d->cantidad_aprobada ? 'text-rose-600' : 'text-emerald-700' }}">{{ number_format((float) $d->articulo->existencia, 2) }}</td>
                            @endif
                            <td class="{{ $td }} text-right">{{ number_format((float) $d->cantidad_solicitada, 2) }}</td>
                            <td class="{{ $td }} text-right">
                                @if($aprobar)
                                    <input type="number" step="0.01" min="0" max="{{ (float) $d->cantidad_solicitada }}" name="aprobada[{{ $d->id }}]" value="{{ (float) $d->cantidad_solicitada }}" class="{{ $inp }} w-28 text-right ml-auto">
                                @else
                                    {{ $d->cantidad_aprobada !== null ? number_format((float) $d->cantidad_aprobada, 2) : '—' }}
                                @endif
                            </td>
                            <td class="{{ $td }} text-right">
                                @if($despachar)
                                    <input type="number" step="0.01" min="0" max="{{ min((float) $d->cantidad_aprobada, max(0, (float) $d->articulo->existencia)) }}" name="despachada[{{ $d->id }}]" value="{{ min((float) $d->cantidad_aprobada, max(0, (float) $d->articulo->existencia)) }}" class="{{ $inp }} w-28 text-right ml-auto">
                                @else
                                    {{ $d->cantidad_despachada !== null ? number_format((float) $d->cantidad_despachada, 2) : '—' }}
                                @endif
                            </td>
                            @if($r->estado === 'despachada')
                                <td class="{{ $td }} text-right text-xs">${{ number_format((float) $d->costo_unitario, 4) }}</td>
                                <td class="{{ $td }} text-right font-bold">${{ number_format((float) $d->subtotal, 2) }}</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                @if($r->estado === 'despachada')
                    <tfoot><tr class="bg-slate-50"><td colspan="6" class="{{ $td }} text-right font-bold">Total despachado</td><td class="{{ $td }} text-right text-lg font-black">${{ number_format((float) $r->total, 2) }}</td></tr></tfoot>
                @endif
            </table>
        </div>

        @if($despachar)
            <div class="p-5 border-t border-slate-200 grid sm:grid-cols-2 gap-4 items-end">
                <label class="block"><span class="{{ $lbl }}">Nombre de quien recibe los materiales</span><input name="recibido_por" value="{{ old('recibido_por', $r->solicitante->name) }}" required maxlength="120" class="{{ $inp }}"></label>
                <p class="text-[11px] text-slate-500">Las salidas se valoran al costo promedio vigente. Lo no despachado por falta de existencia queda registrado en cero.</p>
            </div>
        @endif
    </form>

    @if($editable || $r->puedeAnular($user))
        <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap justify-end gap-3">
            @if($r->puedeAnular($user))
                <form method="POST" action="{{ route('requisiciones.anular', $r) }}" onsubmit="return confirm('¿Anular la requisición {{ $r->correlativo }}?')" class="mr-auto">@csrf<x-ui.button variant="secondary" icon="x">Anular</x-ui.button></form>
            @endif
            @if($aprobar)
                <button type="button" data-modal-open="rechazo" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-md cursor-pointer"><x-ui.icon name="x" class="w-4 h-4" /> Rechazar</button>
                <x-ui.button icon="check" form="formAccion">Aprobar requisición</x-ui.button>
            @endif
            @if($despachar)
                <x-ui.button icon="arrow-right" form="formAccion">Registrar despacho</x-ui.button>
            @endif
        </div>
    @endif
</div>

@if($aprobar)
<x-ui.modal id="rechazo" title="Rechazar requisición" :subtitle="$r->correlativo" icon="x" :action="route('requisiciones.rechazar', $r)">
    <label class="block"><span class="{{ $lbl }}">Motivo</span><textarea name="motivo_rechazo" rows="3" required minlength="5" maxlength="500" class="{{ $inp }}"></textarea></label>
    <x-slot:footer><button type="button" data-modal-close>Cancelar</button><button type="submit" class="bg-rose-600 text-white">Rechazar</button></x-slot:footer>
</x-ui.modal>
@endif
@endsection
