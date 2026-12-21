{{-- Pestaña «Imagen institucional» del Panel de control (almacenAL). Variables: $imagenes --}}
@php $slots = \App\Services\ImagenInstitucional::SLOTS; @endphp
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    @foreach($slots as $slot => $s)
        @php
            $personalizada = $imagenes[$slot] ?? null;
            $vigente = $slot === 'logo' ? config('institutional.assets.logo') : config('institutional.assets.login_hero');
            $existe = $vigente && file_exists(public_path($vigente));
        @endphp
        <x-ui.card>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">{{ $s['titulo'] }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $personalizada ? 'Imagen personalizada' : 'Imagen predeterminada del sistema' }}</p>
                </div>
                <x-ui.status :color="$personalizada ? 'emerald' : 'slate'">{{ $personalizada ? 'Personalizada' : 'Predeterminada' }}</x-ui.status>
            </div>

            {{-- Vista previa en su contexto real --}}
            @if($slot === 'logo')
                <div class="mt-4 rounded-2xl bg-[#0F172A] p-5 flex items-center justify-center min-h-[130px]">
                    @if($existe)
                        <img src="{{ asset($vigente) }}?v={{ @filemtime(public_path($vigente)) }}" alt="Vista previa del ícono" data-preview="{{ $slot }}" class="h-16 lg:h-20 w-auto max-w-[185px] object-contain">
                    @else
                        <span class="text-4xl" data-preview="{{ $slot }}">{{ config('institutional.logo_emoji') }}</span>
                    @endif
                </div>
            @else
                <div class="mt-4 relative rounded-2xl overflow-hidden bg-[#0F172A] h-[220px]">
                    @if($existe)
                        <img src="{{ asset($vigente) }}?v={{ @filemtime(public_path($vigente)) }}" alt="Vista previa del hero" data-preview="{{ $slot }}" class="absolute inset-0 w-full h-full object-cover object-center">
                    @else
                        <img alt="" data-preview="{{ $slot }}" class="absolute inset-0 w-full h-full object-cover object-center hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#1E293B] via-[#0F172A] to-[#0A0F1D]"></div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/50 to-black/30"></div>
                    <div class="absolute bottom-4 left-5 text-white"><p class="text-lg font-extrabold">{{ config('institutional.name') }}</p><p class="text-xs text-slate-300">{{ config('institutional.subtitle') }}</p></div>
                </div>
            @endif

            {{-- Dimensiones requeridas --}}
            <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><dt class="font-bold uppercase tracking-wider text-[10px] text-slate-500">Tamaño recomendado</dt><dd class="font-bold text-slate-900 mt-0.5">{{ $s['recomendado'] }}</dd></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><dt class="font-bold uppercase tracking-wider text-[10px] text-slate-500">Mínimo aceptado</dt><dd class="font-bold text-slate-900 mt-0.5">{{ $s['minimo'][0] }} × {{ $s['minimo'][1] }} px <span class="font-normal text-slate-500">(SVG: proporción {{ $s['proporcion'][0] }}–{{ $s['proporcion'][1] }} : 1)</span></dd></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><dt class="font-bold uppercase tracking-wider text-[10px] text-slate-500">Formato</dt><dd class="font-bold text-slate-900 mt-0.5">{{ $s['formatos'] }}</dd></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><dt class="font-bold uppercase tracking-wider text-[10px] text-slate-500">Peso máximo</dt><dd class="font-bold text-slate-900 mt-0.5">{{ round($s['max_kb'] / 1024, 1) }} MB</dd></div>
            </dl>
            <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">{{ $s['notas'] }}</p>

            <form action="{{ route('settings.imagenes.update', $slot) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3" data-preloader="true" data-preloader-title="Subiendo imagen..." data-preloader-msg="Validando dimensiones">
                @csrf
                <input type="file" name="imagen" required accept="{{ collect(explode(',', $s['mimes']))->map(fn ($m) => '.' . $m)->implode(',') }}" data-archivo="{{ $slot }}"
                       class="block w-full text-xs text-slate-600 file:mr-3 file:px-4 file:py-2.5 file:rounded-xl file:border-0 file:bg-slate-100 file:text-slate-800 file:font-bold hover:file:bg-slate-200 file:cursor-pointer">
                <p class="text-[11px] font-semibold" data-medidas="{{ $slot }}"></p>
                <div class="flex flex-wrap gap-2">
                    <x-ui.button icon="upload">Subir y aplicar</x-ui.button>
                </div>
            </form>
            @if($personalizada)
                <form action="{{ route('settings.imagenes.destroy', $slot) }}" method="POST" class="mt-2" onsubmit="return confirm('¿Volver a la imagen predeterminada?')">
                    @csrf @method('DELETE')
                    <x-ui.button variant="secondary" size="sm" icon="refresh">Restaurar predeterminada</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    @endforeach
</div>

@push('scripts')
<script>
// Vista previa y aviso de medidas antes de subir (el servidor vuelve a validar)
document.querySelectorAll('[data-archivo]').forEach(input => {
    const slot = input.dataset.archivo;
    const minimos = @json(collect($slots)->map(fn ($s) => $s['minimo']));
    input.addEventListener('change', () => {
        const file = input.files[0];
        const aviso = document.querySelector(`[data-medidas="${slot}"]`);
        if (!file) return;
        const url = URL.createObjectURL(file);
        if (/\.svg$/i.test(file.name)) {
            aviso.textContent = 'SVG vectorial: se adapta a cualquier tamaño; se limpiará de scripts al subirlo.';
            aviso.className = 'text-[11px] font-semibold text-emerald-700';
            const prev = document.querySelector(`img[data-preview="${slot}"]`);
            if (prev) { prev.src = url; prev.classList.remove('hidden'); }
            return;
        }
        const img = new Image();
        img.onload = () => {
            const [w, h] = minimos[slot];
            const ok = img.naturalWidth >= w && img.naturalHeight >= h;
            aviso.textContent = `Imagen de ${img.naturalWidth} × ${img.naturalHeight} px` + (ok ? ' · cumple el mínimo' : ` · no cumple el mínimo de ${w} × ${h} px`);
            aviso.className = 'text-[11px] font-semibold ' + (ok ? 'text-emerald-700' : 'text-rose-600');
            const prev = document.querySelector(`img[data-preview="${slot}"]`);
            if (prev) { prev.src = url; prev.classList.remove('hidden'); }
        };
        img.src = url;
    });
});
</script>
@endpush
