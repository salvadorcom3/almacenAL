@extends('layouts.app')
@section('title', 'Captura con lector')
@section('header_title', 'Artículos')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel title="Captura con lector" subtitle="Escanea el código de barras del producto con la pistola: se busca o se registra en el catálogo.">
        <x-slot:icon><x-ui.icon name="barcode" class="w-5 h-5" /></x-slot:icon>
        <x-ui.button variant="glass" icon="arrow-left" :href="route('articulos.index')">Catálogo</x-ui.button>
    </x-ribbon-panel>

    <div class="p-5 border-b border-slate-200 bg-slate-50/60">
        <form data-escaneo autocomplete="off" class="max-w-2xl mx-auto">
            <label for="lectura" class="{{ $lbl }}">Código leído</label>
            <div class="relative">
                <x-ui.icon name="barcode" class="w-6 h-6 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" />
                <input id="lectura" name="codigo" maxlength="64" autofocus required spellcheck="false" placeholder="Apunta la pistola al código de barras…"
                       class="w-full h-16 pl-14 pr-4 rounded-2xl border-2 border-slate-300 bg-white text-2xl font-mono text-slate-900 focus:outline-none focus:border-[#0F2744] focus:ring-4 focus:ring-[#0F2744]/10">
            </div>
            <p class="mt-2 text-xs text-slate-500 flex items-center gap-2" data-aviso-foco>
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Listo para escanear. También puedes escribir el código y pulsar Enter.
            </p>
            <p class="mt-1 text-[11px] text-slate-400">Artículos activos sin código de barras: <strong data-sin-codigo>{{ $sinCodigo }}</strong></p>
        </form>
    </div>

    {{-- Resultado de la última lectura --}}
    <div data-resultado class="p-5 border-b border-slate-200 hidden"></div>

    {{-- Historial de esta sesión de captura --}}
    <div class="p-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Lecturas de esta sesión</h3>
        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
            <table class="w-full">
                <thead><tr><th class="{{ $th }}">Hora</th><th class="{{ $th }}">Código leído</th><th class="{{ $th }}">Artículo</th><th class="{{ $th }}">Resultado</th></tr></thead>
                <tbody data-historial class="divide-y divide-slate-100">
                    <tr data-vacio><td colspan="4" class="p-6 text-center text-xs text-slate-500">Aún no hay lecturas.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Moldes del resultado (se rellenan con textContent, nunca con HTML del servidor) --}}
<template id="moldeEncontrado">
    <div class="max-w-2xl mx-auto flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center flex-shrink-0"><x-ui.icon name="check" class="w-6 h-6 text-emerald-600" /></div>
        <div class="flex-1 min-w-0">
            <p class="text-lg font-black text-slate-900" data-nombre></p>
            <p class="text-xs text-slate-500 mt-0.5">Sistema <span class="font-mono font-semibold text-slate-700" data-codigo></span> · Barras <span class="font-mono font-semibold text-slate-700" data-barras></span> · <span data-especifico></span></p>
            <p class="text-sm text-slate-700 mt-2">Existencia <strong data-existencia></strong> <span data-unidad></span> <span data-nivel class="ml-1"></span></p>
            <p class="text-[11px] text-amber-700 mt-1 hidden" data-inactivo>Artículo inactivo: no aparece en requisiciones.</p>
            <p class="text-[11px] text-amber-700 mt-1 hidden" data-sin-barras>Se encontró por el código del sistema; este artículo aún no tiene código de barras.</p>
        </div>
        <a data-kardex class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold"><x-ui.icon name="eye" class="w-4 h-4" /> Ver kardex</a>
    </div>
</template>

<template id="moldeNuevo">
    <div class="max-w-2xl mx-auto space-y-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center flex-shrink-0"><x-ui.icon name="plus" class="w-6 h-6 text-amber-600" /></div>
            <div>
                <p class="text-lg font-black text-slate-900">Código no registrado</p>
                <p class="text-xs text-slate-500">El código <span class="font-mono font-semibold text-slate-700" data-codigo></span> no pertenece a ningún artículo. Asígnalo a uno existente o crea el artículo.</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" data-crear class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold cursor-pointer"><x-ui.icon name="plus" class="w-4 h-4" /> Crear artículo nuevo</button>
        </div>
        <div class="border border-slate-200 rounded-2xl p-3 space-y-2">
            <label class="block"><span class="{{ $lbl }}">Asignar a un artículo existente sin código de barras</span>
                <input data-filtro placeholder="Busca por nombre o código del sistema" class="{{ $inp }}">
            </label>
            <ul data-candidatos class="divide-y divide-slate-100 max-h-72 overflow-y-auto"></ul>
        </div>
    </div>
</template>

<form id="formAsignar" method="POST" class="hidden" data-plantilla="{{ route('articulos.codigo-barras', '__ID__') }}">
    @csrf
    <input type="hidden" name="codigo_barras">
</form>

<x-ui.modal id="articuloNuevo" title="Nuevo artículo" subtitle="Con el código de barras leído. Se crea con existencia cero; entra al inventario con un ingreso." icon="plus" size="lg" :action="route('articulos.store')" sheet>
    @include('almacen.articulos._form', ['a' => null])
    <x-slot:footer><button type="button" data-modal-close>Cancelar</button><button type="submit">Guardar</button></x-slot:footer>
</x-ui.modal>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.querySelector('[data-escaneo]');
    const lectura = document.getElementById('lectura');
    const aviso = document.querySelector('[data-aviso-foco]');
    const resultado = document.querySelector('[data-resultado]');
    const historial = document.querySelector('[data-historial]');
    const urlBuscar = @json(route('articulos.captura.buscar'));
    const niveles = { emerald: 'bg-emerald-500', amber: 'bg-amber-500', rose: 'bg-rose-500', blue: 'bg-blue-500' };
    const modalAbierto = () => [...document.querySelectorAll('[data-modal]')].some(m => !m.classList.contains('hidden'));
    let ocupado = false;

    const estado = (color, texto) => {
        const s = document.createElement('span');
        s.className = 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-50 text-slate-700 border border-slate-200 whitespace-nowrap';
        const p = document.createElement('span');
        p.className = 'w-1.5 h-1.5 rounded-full ' + (niveles[color] || 'bg-slate-400');
        s.append(p, texto);
        return s;
    };

    const anotar = (codigo, articulo, color, texto) => {
        historial.querySelector('[data-vacio]')?.remove();
        const tr = document.createElement('tr');
        [new Date().toLocaleTimeString(), codigo, articulo].forEach((v, i) => {
            const td = document.createElement('td');
            td.className = 'px-4 py-2.5 text-sm text-slate-700' + (i === 1 ? ' font-mono text-xs' : '');
            td.textContent = v;
            tr.append(td);
        });
        const td = document.createElement('td');
        td.className = 'px-4 py-2.5';
        td.append(estado(color, texto));
        tr.append(td);
        historial.prepend(tr);
        while (historial.children.length > 50) historial.lastElementChild.remove();
    };

    const pintarEncontrado = (a) => {
        const n = document.getElementById('moldeEncontrado').content.cloneNode(true);
        n.querySelector('[data-nombre]').textContent = a.nombre;
        n.querySelector('[data-codigo]').textContent = a.codigo;
        n.querySelector('[data-barras]').textContent = a.codigo_barras || '—';
        n.querySelector('[data-especifico]').textContent = a.especifico;
        n.querySelector('[data-existencia]').textContent = a.existencia;
        n.querySelector('[data-unidad]').textContent = a.unidad_medida;
        n.querySelector('[data-nivel]').append(estado(a.nivel[0], a.nivel[1]));
        n.querySelector('[data-kardex]').href = a.url;
        if (!a.activo) n.querySelector('[data-inactivo]').classList.remove('hidden');
        if (!a.codigo_barras) n.querySelector('[data-sin-barras]').classList.remove('hidden');
        resultado.replaceChildren(n);
    };

    const pintarNuevo = (codigo) => {
        const n = document.getElementById('moldeNuevo').content.cloneNode(true);
        n.querySelector('[data-codigo]').textContent = codigo;
        n.querySelector('[data-crear]').addEventListener('click', () => {
            const modal = document.getElementById('articuloNuevo');
            modal.querySelector('input[name="codigo_barras"]').value = codigo;
            window.kitModal ? kitModal.open('articuloNuevo') : modal.classList.remove('hidden');
            setTimeout(() => modal.querySelector('input[name="codigo"]').focus(), 50);
        });
        const filtro = n.querySelector('[data-filtro]');
        const lista = n.querySelector('[data-candidatos]');
        let t;
        const cargar = async () => {
            const r = await fetch(urlBuscar + '?q=' + encodeURIComponent(filtro.value), { headers: { Accept: 'application/json' } });
            const { candidatos } = await r.json();
            lista.replaceChildren();
            if (!candidatos.length) {
                const li = document.createElement('li');
                li.className = 'py-3 text-center text-xs text-slate-500';
                li.textContent = 'No hay artículos sin código de barras con esa búsqueda.';
                lista.append(li);
            }
            candidatos.forEach(c => {
                const li = document.createElement('li');
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'w-full flex items-center justify-between gap-3 py-2 px-2 rounded-lg hover:bg-slate-50 text-left cursor-pointer';
                const izq = document.createElement('span');
                izq.className = 'text-sm text-slate-800';
                const cod = document.createElement('span');
                cod.className = 'font-mono text-xs text-slate-500 mr-2';
                cod.textContent = c.codigo;
                izq.append(cod, c.nombre);
                const der = document.createElement('span');
                der.className = 'text-xs font-semibold text-[#0F2744] whitespace-nowrap';
                der.textContent = 'Asignar';
                b.append(izq, der);
                b.addEventListener('click', () => {
                    if (!confirm(`¿Asignar el código ${codigo} a ${c.codigo} · ${c.nombre}?`)) return;
                    const f = document.getElementById('formAsignar');
                    f.action = f.dataset.plantilla.replace('__ID__', c.id);
                    f.querySelector('[name="codigo_barras"]').value = codigo;
                    f.submit();
                });
                li.append(b);
                lista.append(li);
            });
        };
        filtro.addEventListener('input', () => { clearTimeout(t); t = setTimeout(cargar, 250); });
        filtro.addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });
        resultado.replaceChildren(n);
        cargar();
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const codigo = lectura.value.replace(/[\x00-\x1F\x7F]/g, '').trim();
        lectura.value = '';
        if (!codigo || ocupado) return;
        ocupado = true;
        try {
            const r = await fetch(urlBuscar + '?codigo=' + encodeURIComponent(codigo), { headers: { Accept: 'application/json' } });
            const d = await r.json();
            resultado.classList.remove('hidden');
            if (!r.ok) {
                const p = document.createElement('p');
                p.className = 'max-w-2xl mx-auto text-sm text-rose-700';
                p.textContent = d.error || 'No se pudo consultar el código.';
                resultado.replaceChildren(p);
                anotar(codigo, '—', 'rose', 'Error');
            } else if (d.encontrado) {
                pintarEncontrado(d.articulo);
                anotar(d.codigo, d.articulo.codigo + ' · ' + d.articulo.nombre, 'emerald', 'Encontrado');
            } else {
                pintarNuevo(d.codigo);
                anotar(d.codigo, '—', 'amber', 'No registrado');
            }
        } catch {
            resultado.classList.remove('hidden');
            const p = document.createElement('p');
            p.className = 'max-w-2xl mx-auto text-sm text-rose-700';
            p.textContent = 'Sin conexión con el servidor. Vuelve a escanear.';
            resultado.replaceChildren(p);
        } finally {
            ocupado = false;
            lectura.focus();
        }
    });

    // Algunos lectores terminan con Tab en vez de Enter.
    lectura.addEventListener('keydown', e => { if (e.key === 'Tab' && lectura.value.trim()) { e.preventDefault(); form.requestSubmit(); } });

    // Si el foco se pierde, la siguiente lectura vuelve al campo en lugar de perderse.
    lectura.addEventListener('focus', () => aviso.classList.remove('text-amber-700'));
    lectura.addEventListener('blur', () => aviso.classList.add('text-amber-700'));
    document.addEventListener('keydown', e => {
        const t = e.target;
        if (modalAbierto() || t === lectura || t.closest('input, textarea, select, [contenteditable]')) return;
        if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
            e.preventDefault();
            lectura.focus();
            lectura.value += e.key;
        }
    });
})();
</script>
@endpush
