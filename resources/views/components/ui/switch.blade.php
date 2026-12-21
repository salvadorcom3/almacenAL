{{-- Interruptor táctil. <x-ui.switch name="correo" label="Enviar correo" :checked="true" /> --}}
@props(['name', 'label', 'checked' => false, 'hint' => null])
<label class="flex items-center justify-between gap-4 min-h-[44px] cursor-pointer">
    <span class="min-w-0"><span class="block text-xs font-bold text-slate-800">{{ $label }}</span>@if($hint)<span class="block text-[11px] text-slate-500">{{ $hint }}</span>@endif</span>
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked($checked) {{ $attributes->merge(['class' => 'peer sr-only']) }}>
    <span class="relative w-11 h-6 flex-shrink-0 rounded-full bg-slate-300 peer-checked:bg-[#0F2744] peer-focus-visible:ring-2 peer-focus-visible:ring-slate-500 transition after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:after:translate-x-5"></span>
</label>
