{{-- <x-ui.alert type="success|error|warning|info">Mensaje</x-ui.alert> --}}
@props(['type' => 'info'])
@php
    $map = [
        'success' => ['bg-emerald-50 border-emerald-200 text-emerald-800', 'text-emerald-600', 'check'],
        'error' => ['bg-rose-50 border-rose-200 text-rose-800', 'text-rose-600', 'warning'],
        'warning' => ['bg-amber-50 border-amber-200 text-amber-900', 'text-amber-600', 'warning'],
        'info' => ['bg-blue-50 border-blue-200 text-blue-900', 'text-blue-600', 'bell'],
    ];
    [$box, $iconColor, $icon] = $map[$type] ?? $map['info'];
@endphp
<div {{ $attributes->merge(['class' => "p-4 rounded-xl border flex items-start justify-between gap-3 shadow-xs animate-scale-up $box"]) }} data-alert>
    <div class="flex items-start gap-3">
        <x-ui.icon :name="$icon" class="w-5 h-5 flex-shrink-0 mt-0.5 {{ $iconColor }}" />
        <div class="text-sm font-medium">{{ $slot }}</div>
    </div>
    <button type="button" onclick="this.closest('[data-alert]').remove()" class="opacity-60 hover:opacity-100 transition p-1" aria-label="Cerrar">&times;</button>
</div>
