@props(['padding' => true])
<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200 shadow-sm ' . ($padding ? 'p-5 sm:p-6' : '')]) }}>{{ $slot }}</div>
