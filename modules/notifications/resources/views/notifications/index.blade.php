@extends('layouts.app')

@section('title', 'Sistema de Notificaciones')
@section('header_title', 'Notificaciones')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <x-ribbon-panel title="Sistema de Notificaciones" subtitle="Patrón BibliotecaAL: campana, toasts, sonido, avisos de escritorio, lectura al pasar el cursor y correo opcional." />
        <div class="p-5 flex flex-wrap gap-2">
            @foreach(['info' => 'Informativo', 'success' => 'Completado', 'warning' => 'Aviso', 'urgent' => 'Urgente'] as $tipo => $nombre)
                <button type="button" data-simular="{{ $tipo }}" class="min-h-[44px] px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-xs font-bold cursor-pointer">Simular «{{ $nombre }}»</button>
            @endforeach
        </div>
    </div>

    <form action="{{ route('notifications.settings.update') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-2" data-preloader="true">
        @csrf
        <h3 class="text-sm font-bold text-slate-900">Avisos por correo</h3>
        <div class="divide-y divide-slate-100">
            @foreach($events as $key => $label)
                <x-ui.switch name="events[{{ $key }}]" :label="$label" :checked="$prefs[$key]" />
            @endforeach
        </div>
        @auth<x-ui.button icon="check">Guardar preferencias</x-ui.button>
        @else<p class="text-[11px] text-slate-500">Inicia sesión como administrador para guardar cambios.</p>@endauth
    </form>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-simular]').forEach(b => b.addEventListener('click', () => {
    const tipo = b.dataset.simular;
    const clases = { info: 'bg-blue-100 text-blue-800 border-blue-300', success: 'bg-emerald-100 text-emerald-800 border-emerald-300', warning: 'bg-amber-100 text-amber-800 border-amber-300', urgent: 'bg-rose-100 text-rose-800 border-rose-300' };
    fetch("{{ route('notifications.simulate') }}", { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ title: 'Aviso de demostración', message: 'Evento «' + tipo + '» generado desde el micro-sistema.', badge: b.textContent.replace(/Simular|[«»]/g, '').trim(), badge_class: clases[tipo] }) });
}));
</script>
@endpush
