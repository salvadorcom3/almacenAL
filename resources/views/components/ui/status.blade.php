{{-- Etiqueta de estado (VisitasAL): fondo neutro y punto de color, sin píldoras. <x-ui.status color="emerald">Activo</x-ui.status> --}}
@props(['color' => 'slate'])
@php
    $punto = ['emerald' => 'bg-emerald-500', 'amber' => 'bg-amber-500', 'rose' => 'bg-rose-500', 'blue' => 'bg-blue-500', 'teal' => 'bg-teal-500', 'slate' => 'bg-slate-400'][$color] ?? 'bg-slate-400';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-50 text-slate-700 border border-slate-200 shadow-2xs whitespace-nowrap']) }}><span class="w-1.5 h-1.5 rounded-full {{ $punto }}"></span>{{ $slot }}</span>
