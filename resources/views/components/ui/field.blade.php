{{-- <x-ui.field name="email" label="Correo" type="email" :value="old('email')" /> --}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null])
<div>
    @if($label)<label for="{{ $name }}" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">{{ $label }}</label>@endif
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" @if($type !== 'password') value="{{ $value }}" @endif
        {{ $attributes->merge(['class' => 'w-full px-4 py-3 bg-slate-50 focus:bg-white border border-slate-300 focus:border-[#0F172A] focus:ring-2 focus:ring-[#0F172A]/20 rounded-2xl text-sm text-slate-900 font-medium transition outline-none']) }}>
    @if($hint)<p class="text-[11px] text-slate-400 mt-1">{{ $hint }}</p>@endif
    @error($name)<p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>@enderror
</div>
