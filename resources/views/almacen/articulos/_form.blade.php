{{-- Campos del artículo. Variables: $a (Articulo|null), $especificos, $unidadesMedida, $inp, $lbl --}}
<div class="grid grid-cols-2 gap-3">
    <label class="block"><span class="{{ $lbl }}">Código</span><input name="codigo" value="{{ $a?->codigo }}" required maxlength="30" placeholder="54114-0001" class="{{ $inp }} font-mono uppercase"></label>
    <label class="block"><span class="{{ $lbl }}">Unidad de medida</span>
        <select name="unidad_medida" required class="{{ $inp }}">@foreach($unidadesMedida as $u)<option @selected($a?->unidad_medida === $u)>{{ $u }}</option>@endforeach</select>
    </label>
</div>
<label class="block"><span class="{{ $lbl }}">Código de barras (lector)</span>
    <span class="relative block">
        <x-ui.icon name="barcode" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
        <input name="codigo_barras" value="{{ old('codigo_barras', $a?->codigo_barras) }}" maxlength="64" autocomplete="off" data-escaner placeholder="Escanea con la pistola o escríbelo" class="{{ $inp }} pl-9 font-mono">
    </span>
    <span class="block text-[11px] text-slate-400 mt-1">El código del fabricante. Opcional; distinto del código del sistema.</span>
</label>
<label class="block"><span class="{{ $lbl }}">Nombre</span><input name="nombre" value="{{ $a?->nombre }}" required maxlength="200" class="{{ $inp }}"></label>
<label class="block"><span class="{{ $lbl }}">Específico de gasto</span>
    <select name="especifico_id" required class="{{ $inp }}">@foreach($especificos as $e)<option value="{{ $e->id }}" @selected($a?->especifico_id === $e->id)>{{ $e->codigo }} · {{ $e->nombre }}</option>@endforeach</select>
</label>
<div class="grid grid-cols-3 gap-3">
    <label class="block"><span class="{{ $lbl }}">Mínimo</span><input type="number" step="0.01" min="0" name="stock_minimo" value="{{ $a ? (float) $a->stock_minimo : 0 }}" required class="{{ $inp }}"></label>
    <label class="block"><span class="{{ $lbl }}">Máximo</span><input type="number" step="0.01" min="0" name="stock_maximo" value="{{ $a ? (float) $a->stock_maximo : 0 }}" required class="{{ $inp }}"></label>
    <label class="block"><span class="{{ $lbl }}">Ubicación</span><input name="ubicacion" value="{{ $a?->ubicacion }}" maxlength="60" placeholder="Estante A-3" class="{{ $inp }}"></label>
</div>
<label class="block"><span class="{{ $lbl }}">Descripción</span><textarea name="descripcion" rows="2" maxlength="1000" class="{{ $inp }}">{{ $a?->descripcion }}</textarea></label>
@if($a)<x-ui.switch name="activo" label="Artículo activo (visible para requisiciones)" :checked="$a->activo" />@endif
@once
@push('scripts')
<script>
// El lector envía Enter al final de cada lectura: en el campo del código de barras no debe enviar el formulario.
document.addEventListener('keydown', e => {
    if (e.key === 'Enter' && e.target.matches('input[data-escaner]')) { e.preventDefault(); e.target.select(); }
});
</script>
@endpush
@endonce
