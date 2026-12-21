@props([
    'color' => 'navy',       // navy | glass | emerald | rose | sky | purple | amber | slate
    'size'  => 'md',         // xs (24px) | sm (32px) | md (40px) | lg (48px) | xl (56px)
    'shape' => 'squircle',   // squircle (rounded-xl/2xl) | circle | rounded
])

@php
    $sizeClasses = match($size) {
        'xs' => 'w-6 h-6 text-xs rounded-lg',
        'sm' => 'w-8 h-8 text-sm rounded-lg',
        'lg' => 'w-12 h-12 text-base rounded-2xl',
        'xl' => 'w-14 h-14 text-lg rounded-2xl',
        default => 'w-10 h-10 text-sm rounded-xl',
    };

    if ($shape === 'circle') {
        $sizeClasses = preg_replace('/rounded-(lg|xl|2xl)/', 'rounded-full', $sizeClasses);
    } elseif ($shape === 'rounded') {
        $sizeClasses = preg_replace('/rounded-(lg|xl|2xl)/', 'rounded-md', $sizeClasses);
    }

    $colorClasses = match($color) {
        // Modo oscuro institucional / Sidebar / Header
        'glass' => 'bg-white/10 backdrop-blur-md border border-white/15 text-white shadow-inner',
        // Azul Marino Institucional (#0F172A)
        'navy' => 'bg-[#0F172A] text-white shadow-sm border border-slate-800',
        // Azul institucional (alias heredado «gold»)
        'gold' => 'bg-[#111729] border border-[#1E3A5F] text-white shadow-2xs',
        // Éxito / Operación completada
        'emerald' => 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 shadow-2xs',
        // Peligro / Cancelación / PDF
        'rose' => 'bg-rose-500/10 border border-rose-500/30 text-rose-600 shadow-2xs',
        // Información / Trámites
        'sky' => 'bg-sky-500/10 border border-sky-500/30 text-sky-600 shadow-2xs',
        // Directorio Activo / Prórrogas
        'purple' => 'bg-purple-500/10 border border-purple-500/30 text-purple-600 shadow-2xs',
        // Alerta / Pendiente
        'amber' => 'bg-amber-500/15 border border-amber-500/30 text-amber-700 shadow-2xs',
        // Neutro / Deshabilitado
        default => 'bg-slate-100 border border-slate-200 text-slate-700 shadow-2xs',
    };
@endphp

<div {{ $attributes->merge(['class' => "$sizeClasses $colorClasses flex items-center justify-center flex-shrink-0 transition"]) }}>
    {{ $slot }}
</div>
