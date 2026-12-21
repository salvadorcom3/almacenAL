@extends('layouts.app')

@section('title', 'Integridad')
@section('header_title', 'Integridad')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <x-ribbon-panel title="Integridad del sistema" subtitle="Huella SHA-256 del código y sello encadenado (HMAC) de cada registro de la bitácora." />
    <div class="p-5 space-y-4">
        <form action="{{ route('integrity.verify') }}" method="POST" data-preloader-title="Verificando...">
            @csrf <x-ui.button icon="shield-check">Verificar ahora</x-ui.button>
        </form>
        @foreach($checks ?? [] as $c)
            <div class="rounded-xl border border-slate-200 p-4 space-y-2">
                <div class="flex items-center justify-between gap-3"><span class="text-sm font-bold text-slate-900">{{ $c['label'] }}</span><x-ui.status :color="$c['ok'] ? 'emerald' : 'rose'">{{ $c['ok'] ? 'Correcto' : 'Con diferencias' }}</x-ui.status></div>
                <pre class="text-[11px] bg-slate-50 rounded-lg p-3 overflow-x-auto max-h-56">{{ $c['output'] }}</pre>
            </div>
        @endforeach
    </div>
</div>
@endsection
