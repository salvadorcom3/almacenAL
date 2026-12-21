{{-- <x-ui.badge color="emerald|amber|rose|blue|slate">Activo</x-ui.badge> --}}
@props(['color' => 'slate'])
@php
    $map = [
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'amber' => 'bg-amber-50 text-amber-800 border-amber-200',
        'rose' => 'bg-rose-50 text-rose-700 border-rose-200',
        'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
        'slate' => 'bg-slate-50 text-slate-700 border-slate-200',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border ' . ($map[$color] ?? $map['slate'])]) }}>{{ $slot }}</span>
