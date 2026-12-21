{{--
    Editor de líneas de artículos (ingresos, requisiciones, ajustes).
    @include('almacen.partials.lineas', ['articulos' => $articulos, 'campos' => [['cantidad', 'Cantidad']], 'subtotal' => false, 'mostrarExistencia' => true])
    Cada campo: [nombre, etiqueta, min]. Con 'subtotal' => true multiplica cantidad × costo_unitario.
--}}
@php
    $subtotal = $subtotal ?? false;
    $mostrarExistencia = $mostrarExistencia ?? true;
    $previas = old('lineas', [[]]);
@endphp
<div data-lineas class="space-y-3">
    <div class="overflow-x-auto border border-slate-200 rounded-2xl">
        <table class="w-full">
            <thead><tr>
                <th class="{{ $th }} w-[45%]">Artículo</th>
                @if($mostrarExistencia)<th class="{{ $th }} text-right">Existencia</th>@endif
                @foreach($campos as [$nombre, $etiqueta])<th class="{{ $th }}">{{ $etiqueta }}</th>@endforeach
                @if($subtotal)<th class="{{ $th }} text-right">Subtotal</th>@endif
                <th class="{{ $th }}"></th>
            </tr></thead>
            <tbody data-cuerpo class="divide-y divide-slate-100">
                @foreach($previas as $i => $prev)
                    <tr data-fila>
                        <td class="px-3 py-2">
                            <select name="lineas[{{ $i }}][articulo_id]" required data-articulo class="{{ $inp }}">
                                <option value="">— Selecciona —</option>
                                @foreach($articulos as $a)
                                    <option value="{{ $a->id }}" data-existencia="{{ (float) $a->existencia }}" data-unidad="{{ $a->unidad_medida }}" data-costo="{{ (float) $a->costo_promedio }}" @selected(($prev['articulo_id'] ?? null) == $a->id)>{{ $a->codigo }} · {{ $a->nombre }}</option>
                                @endforeach
                            </select>
                        </td>
                        @if($mostrarExistencia)<td class="px-3 py-2 text-right text-xs text-slate-500 whitespace-nowrap" data-existencia>—</td>@endif
                        @foreach($campos as [$nombre, $etiqueta, $min])
                            <td class="px-3 py-2"><input type="number" step="0.01" min="{{ $min ?? 0 }}" name="lineas[{{ $i }}][{{ $nombre }}]" value="{{ $prev[$nombre] ?? '' }}" required data-campo="{{ $nombre }}" class="{{ $inp }} min-w-[110px] text-right"></td>
                        @endforeach
                        @if($subtotal)<td class="px-3 py-2 text-right text-sm font-bold text-slate-800 whitespace-nowrap" data-subtotal>$0.00</td>@endif
                        <td class="px-3 py-2 text-right"><button type="button" data-quitar class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 cursor-pointer" aria-label="Quitar línea"><x-ui.icon name="trash" class="w-4 h-4" /></button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between">
        <button type="button" data-agregar class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-dashed border-slate-400 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer"><x-ui.icon name="plus" class="w-4 h-4" /> Agregar artículo</button>
        @if($subtotal)<p class="text-sm text-slate-600">Total: <strong data-total class="text-lg text-slate-900">$0.00</strong></p>@endif
    </div>
</div>

@push('scripts')
<script>
(() => {
    const box = document.querySelector('[data-lineas]');
    const cuerpo = box.querySelector('[data-cuerpo]');
    const molde = cuerpo.querySelector('[data-fila]').cloneNode(true);
    const fmt = n => '$' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function renumerar() {
        cuerpo.querySelectorAll('[data-fila]').forEach((fila, i) => {
            fila.querySelectorAll('[name^="lineas["]').forEach(el => el.name = el.name.replace(/lineas\[\d+\]/, `lineas[${i}]`));
        });
    }
    function calcular() {
        let total = 0;
        cuerpo.querySelectorAll('[data-fila]').forEach(fila => {
            const opt = fila.querySelector('[data-articulo]').selectedOptions[0];
            const ex = fila.querySelector('[data-existencia]');
            if (ex) ex.textContent = opt && opt.value ? `${Number(opt.dataset.existencia).toFixed(2)} ${opt.dataset.unidad}` : '—';
            const cant = parseFloat(fila.querySelector('[data-campo="cantidad"]')?.value) || 0;
            const costo = parseFloat(fila.querySelector('[data-campo="costo_unitario"]')?.value) || 0;
            const sub = fila.querySelector('[data-subtotal]');
            if (sub) { sub.textContent = fmt(cant * costo); total += cant * costo; }
        });
        const t = box.querySelector('[data-total]');
        if (t) t.textContent = fmt(total);
    }
    box.addEventListener('click', e => {
        if (e.target.closest('[data-agregar]')) {
            const nueva = molde.cloneNode(true);
            nueva.querySelectorAll('input').forEach(i => i.value = '');
            nueva.querySelector('select').value = '';
            cuerpo.appendChild(nueva);
            renumerar(); calcular();
            nueva.querySelector('select').focus();
        }
        const quitar = e.target.closest('[data-quitar]');
        if (quitar && cuerpo.querySelectorAll('[data-fila]').length > 1) {
            quitar.closest('[data-fila]').remove();
            renumerar(); calcular();
        }
    });
    box.addEventListener('input', calcular);
    box.addEventListener('change', e => {
        // En ingresos sugiere el costo promedio vigente si el campo está vacío
        if (e.target.matches('[data-articulo]')) {
            const costo = e.target.closest('[data-fila]').querySelector('[data-campo="costo_unitario"]');
            const opt = e.target.selectedOptions[0];
            if (costo && !costo.value && opt?.dataset.costo > 0) costo.value = Number(opt.dataset.costo).toFixed(4);
        }
        calcular();
    });
    calcular();
})();
</script>
@endpush
