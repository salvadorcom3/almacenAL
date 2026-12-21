{{-- <x-ui.button variant="primary|secondary|danger|glass" size="md|sm" href="..." icon="check">Guardar</x-ui.button> --}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null, 'type' => 'submit'])
@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-xl font-semibold transition-all duration-200 cursor-pointer disabled:opacity-60 disabled:pointer-events-none';
    $variants = [
        'primary' => 'bg-[#0F2744] hover:bg-[#1E3A5F] text-white shadow-md',
        'secondary' => 'bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 shadow-sm',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white shadow-md',
        'glass' => 'bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold shadow-sm',
    ];
    $sizes = ['md' => 'px-5 py-2.5 text-sm', 'sm' => 'px-3 py-1.5 text-xs'];
    $classes = "$base {$variants[$variant]} {$sizes[$size]}";
    $iconClass = $size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4';
@endphp
@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<x-ui.icon :name="$icon" :class="$iconClass" />@endif<span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<x-ui.icon :name="$icon" :class="$iconClass" />@endif<span>{{ $slot }}</span>
    </button>
@endif
