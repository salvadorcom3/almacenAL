@extends('layouts.app')
@section('title', 'Registrar ingreso')
@section('header_title', 'Nuevo ingreso')

@section('content')
<form method="POST" action="{{ route('ingresos.store') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" data-preloader="true" data-preloader-title="Registrando ingreso..." data-preloader-msg="Actualizando existencias y kardex">
    @csrf
    <x-ribbon-panel title="Registrar ingreso" subtitle="Recepción de bienes: cada línea entra al kardex y recalcula el costo promedio.">
        <x-slot:icon><x-ui.icon name="download" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('ingresos.index')">Volver</x-ui.button>
    </x-ribbon-panel>

    <div class="p-5 sm:p-6 space-y-6">
        <div class="grid sm:grid-cols-3 gap-4">
            <label class="block"><span class="{{ $lbl }}">Tipo de ingreso</span>
                <select name="tipo" id="tipoIngreso" required class="{{ $inp }}">@foreach($tipos as $k => $v)<option value="{{ $k }}" @selected(old('tipo', 'compra') === $k)>{{ $v }}</option>@endforeach</select>
            </label>
            <label class="block"><span class="{{ $lbl }}">Fecha de recepción</span><input type="date" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="{{ $inp }}"></label>
            <label class="block"><span class="{{ $lbl }}">Proveedor</span>
                <select name="proveedor_id" class="{{ $inp }}"><option value="">— Sin proveedor —</option>@foreach($proveedores as $p)<option value="{{ $p->id }}" @selected(old('proveedor_id') == $p->id)>{{ $p->nombre }}</option>@endforeach</select>
            </label>
            <label class="block"><span class="{{ $lbl }}">Orden de compra</span><input name="orden_compra" value="{{ old('orden_compra') }}" maxlength="40" placeholder="OC-2026-0001" class="{{ $inp }} font-mono"></label>
            <label class="block"><span class="{{ $lbl }}">Factura / CCF</span><input name="factura" value="{{ old('factura') }}" maxlength="40" class="{{ $inp }} font-mono"></label>
            <label class="block"><span class="{{ $lbl }}">Acta de recepción</span><input name="acta_recepcion" value="{{ old('acta_recepcion') }}" maxlength="40" class="{{ $inp }} font-mono"></label>
        </div>
        <p class="text-[11px] text-slate-500 -mt-3">En compras, el proveedor y la orden de compra son obligatorios.</p>

        @include('almacen.partials.lineas', ['articulos' => $articulos, 'campos' => [['cantidad', 'Cantidad', 0.01], ['costo_unitario', 'Costo unitario ($)', 0]], 'subtotal' => true])

        <label class="block"><span class="{{ $lbl }}">Observaciones</span><textarea name="observaciones" rows="2" maxlength="1000" class="{{ $inp }}">{{ old('observaciones') }}</textarea></label>
    </div>
    <div class="px-5 sm:px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
        <x-ui.button variant="secondary" :href="route('ingresos.index')">Cancelar</x-ui.button>
        <x-ui.button icon="check">Registrar ingreso</x-ui.button>
    </div>
</form>
@endsection
