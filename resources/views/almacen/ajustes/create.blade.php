@extends('layouts.app')
@section('title', 'Nuevo ajuste')
@section('header_title', 'Nuevo ajuste')

@section('content')
<form method="POST" action="{{ route('ajustes.store') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" onsubmit="return confirm('El ajuste modifica existencias y queda en el kardex. ¿Continuar?')">
    @csrf
    <x-ribbon-panel title="Ajuste de inventario" subtitle="Escribe la existencia física contada; el sistema calcula la diferencia y la registra a costo promedio.">
        <x-slot:icon><x-ui.icon name="refresh" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('ajustes.index')">Volver</x-ui.button>
    </x-ribbon-panel>
    <div class="p-5 sm:p-6 space-y-5">
        <label class="block max-w-sm"><span class="{{ $lbl }}">Motivo</span>
            <select name="motivo" required class="{{ $inp }}">@foreach($motivos as $k => $v)<option value="{{ $k }}" @selected(old('motivo') === $k)>{{ $v }}</option>@endforeach</select>
        </label>
        @include('almacen.partials.lineas', ['articulos' => $articulos, 'campos' => [['existencia_fisica', 'Existencia física', 0]]])
        <label class="block"><span class="{{ $lbl }}">Observaciones (acta, responsables del conteo)</span><textarea name="observaciones" rows="3" required minlength="10" maxlength="1000" class="{{ $inp }}">{{ old('observaciones') }}</textarea></label>
    </div>
    <div class="px-5 sm:px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
        <x-ui.button variant="secondary" :href="route('ajustes.index')">Cancelar</x-ui.button>
        <x-ui.button icon="check">Aplicar ajuste</x-ui.button>
    </div>
</form>
@endsection
