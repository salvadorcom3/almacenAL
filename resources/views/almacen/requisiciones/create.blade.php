@extends('layouts.app')
@section('title', 'Nueva requisición')
@section('header_title', 'Nueva requisición')

@section('content')
<form method="POST" action="{{ route('requisiciones.store') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" data-preloader="true" data-preloader-title="Enviando requisición..." data-preloader-msg="Notificando a la jefatura">
    @csrf
    <x-ribbon-panel title="Nueva requisición de materiales" :subtitle="auth()->user()->unidad->nombre . ' · ' . auth()->user()->name">
        <x-slot:icon><x-ui.icon name="clipboard" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('requisiciones.index')">Volver</x-ui.button>
    </x-ribbon-panel>

    <div class="p-5 sm:p-6 space-y-5">
        <x-ui.alert type="info">La existencia mostrada es la actual. La jefatura puede reducir cantidades al aprobar y el almacén despacha según lo disponible.</x-ui.alert>
        @include('almacen.partials.lineas', ['articulos' => $articulos, 'campos' => [['cantidad', 'Cantidad solicitada', 0.01]]])
        <label class="block"><span class="{{ $lbl }}">Justificación del requerimiento</span>
            <textarea name="justificacion" rows="3" required minlength="10" maxlength="1000" placeholder="Para qué actividad o período se necesitan los materiales" class="{{ $inp }}">{{ old('justificacion') }}</textarea>
        </label>
    </div>
    <div class="px-5 sm:px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
        <x-ui.button variant="secondary" :href="route('requisiciones.index')">Cancelar</x-ui.button>
        <x-ui.button icon="arrow-right">Enviar a aprobación</x-ui.button>
    </div>
</form>
@endsection
