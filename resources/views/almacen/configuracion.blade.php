@extends('layouts.app')
@section('title', $def['titulo'])
@section('header_title', 'Configuración')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel :title="$def['titulo']" :subtitle="$def['sub']">
        <x-slot:icon><x-ui.icon name="cog" class="w-5 h-5" /></x-slot:icon>
    </x-ribbon-panel>

    <div class="flex items-center gap-1 overflow-x-auto px-4 pt-3 border-b border-slate-200">
        @foreach($tipos as $k => $t)
            <a href="{{ route('catalogo.index', $k) }}" class="min-h-[44px] flex items-center px-4 text-xs font-bold whitespace-nowrap border-b-2 {{ $k === $tipo ? 'border-[#0F2744] text-[#0F2744]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">{{ $t['titulo'] }}</a>
        @endforeach
        @if($editable)
            <button type="button" data-modal-open="itemNuevo" class="ml-auto mb-2 min-h-[44px] px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-xs font-bold flex items-center gap-1.5 cursor-pointer flex-shrink-0"><x-ui.icon name="plus" class="w-4 h-4" /> Agregar</button>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead><tr>
                @if($tipo !== 'proveedores')<th class="{{ $th }}">Código</th>@endif
                <th class="{{ $th }}">Nombre</th>
                @if($tipo === 'unidades')<th class="{{ $th }}">Jefatura aprobadora</th><th class="{{ $th }} text-right">Usuarios</th>@endif
                @if($tipo === 'proveedores')<th class="{{ $th }}">NIT</th><th class="{{ $th }}">NRC</th><th class="{{ $th }}">Contacto</th>@endif
                <th class="{{ $th }}">Estado</th>@if($editable)<th class="{{ $th }}"></th>@endif
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($items as $item)
                    <tr class="{{ $item->activo ? '' : 'opacity-60' }}">
                        @if($tipo !== 'proveedores')<td class="{{ $td }} font-mono text-xs font-bold">{{ $item->codigo }}</td>@endif
                        <td class="{{ $td }} font-semibold text-slate-900">{{ $item->nombre }}</td>
                        @if($tipo === 'unidades')<td class="{{ $td }}">{{ $item->jefe?->name ?? '—' }}</td><td class="{{ $td }} text-right">{{ $item->usuarios_count }}</td>@endif
                        @if($tipo === 'proveedores')<td class="{{ $td }} font-mono text-xs">{{ $item->nit ?? '—' }}</td><td class="{{ $td }} font-mono text-xs">{{ $item->nrc ?? '—' }}</td><td class="{{ $td }} text-xs">{{ collect([$item->contacto, $item->telefono, $item->correo])->filter()->implode(' · ') ?: '—' }}</td>@endif
                        <td class="{{ $td }}"><x-ui.status :color="$item->activo ? 'emerald' : 'slate'">{{ $item->activo ? 'Activo' : 'Inactivo' }}</x-ui.status></td>
                        @if($editable)<td class="{{ $td }} text-right"><button type="button" data-modal-open="item{{ $item->id }}" class="px-3 py-1.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">Editar</button></td>@endif
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-10 text-center text-xs text-slate-500">Sin registros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($editable)
    @foreach(array_merge([null], $items->all()) as $item)
        <x-ui.modal :id="$item ? 'item' . $item->id : 'itemNuevo'" :title="($item ? 'Editar ' : 'Agregar ') . $def['singular']" icon="cog" size="lg"
                    :action="$item ? route('catalogo.update', [$tipo, $item->id]) : route('catalogo.store', $tipo)" :method="$item ? 'PUT' : 'POST'">
            @if($tipo !== 'proveedores')
                <label class="block"><span class="{{ $lbl }}">Código</span><input name="codigo" value="{{ $item?->codigo }}" required maxlength="20" class="{{ $inp }} font-mono"></label>
            @endif
            <label class="block"><span class="{{ $lbl }}">Nombre</span><input name="nombre" value="{{ $item?->nombre }}" required maxlength="160" class="{{ $inp }}"></label>
            @if($tipo === 'unidades')
                <label class="block"><span class="{{ $lbl }}">Jefatura que aprueba</span>
                    <select name="jefe_id" class="{{ $inp }}"><option value="">— Sin asignar —</option>@foreach($jefes as $j)<option value="{{ $j->id }}" @selected($item?->jefe_id === $j->id)>{{ $j->name }}</option>@endforeach</select>
                </label>
            @endif
            @if($tipo === 'proveedores')
                <div class="grid grid-cols-2 gap-3">
                    <label class="block"><span class="{{ $lbl }}">NIT</span><input name="nit" value="{{ $item?->nit }}" maxlength="20" class="{{ $inp }} font-mono"></label>
                    <label class="block"><span class="{{ $lbl }}">NRC</span><input name="nrc" value="{{ $item?->nrc }}" maxlength="20" class="{{ $inp }} font-mono"></label>
                    <label class="block"><span class="{{ $lbl }}">Contacto</span><input name="contacto" value="{{ $item?->contacto }}" maxlength="120" class="{{ $inp }}"></label>
                    <label class="block"><span class="{{ $lbl }}">Teléfono</span><input name="telefono" value="{{ $item?->telefono }}" maxlength="30" class="{{ $inp }}"></label>
                </div>
                <label class="block"><span class="{{ $lbl }}">Correo</span><input type="email" name="correo" value="{{ $item?->correo }}" maxlength="120" class="{{ $inp }}"></label>
            @endif
            @if($item)<x-ui.switch name="activo" label="Activo" :checked="$item->activo" />@endif
            <x-slot:footer><button type="button" data-modal-close>Cancelar</button><button type="submit">Guardar</button></x-slot:footer>
        </x-ui.modal>
    @endforeach
@endif
@endsection
