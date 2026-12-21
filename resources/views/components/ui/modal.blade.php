{{--
    Modal institucional (patrón VisitasAL). En celular con :sheet="true" ocupa toda la pantalla.
    <x-ui.modal id="alta" title="Nuevo registro" subtitle="..." icon="check" size="md" sheet>
        ...contenido...
        <x-slot:footer><button type="button" data-modal-close>Cancelar</button><button type="submit">Guardar</button></x-slot:footer>
    </x-ui.modal>
    Abrir: data-modal-open="alta" o kitModal.open('alta'). Con action="..." el cuerpo y el pie van dentro de un <form>.
--}}
@props(['id', 'title', 'subtitle' => null, 'icon' => null, 'size' => 'md', 'sheet' => false, 'action' => null, 'method' => 'POST'])
@php $ancho = ['sm' => 'max-w-sm', 'md' => 'max-w-md', 'lg' => 'max-w-lg', 'xl' => 'max-w-2xl'][$size] ?? 'max-w-md'; @endphp
<div id="{{ $id }}" data-modal @if($sheet) data-sheet @endif role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-titulo"
     {{ $attributes->merge(['class' => 'fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4']) }}>
    <div class="modal-pad bg-white rounded-2xl shadow-2xl border border-slate-200 w-full {{ $ancho }} p-5 text-left">
        <div class="modal-head flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                @if($icon)<div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"><x-ui.icon :name="$icon" class="w-4 h-4" /></div>@endif
                <div class="min-w-0">
                    <h3 id="{{ $id }}-titulo" class="text-sm font-extrabold">{{ $title }}</h3>
                    @if($subtitle)<p class="text-[11px]">{{ $subtitle }}</p>@endif
                </div>
            </div>
            <button type="button" data-modal-close class="p-2 rounded-lg hover:bg-slate-200/60 cursor-pointer" aria-label="Cerrar"><x-ui.icon name="x" class="w-4 h-4" /></button>
        </div>
        @if($action)
            <form action="{{ $action }}" method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}">
                @if(strtoupper($method) !== 'GET') @csrf @endif
                @if(!in_array(strtoupper($method), ['GET', 'POST'])) @method($method) @endif
                <div class="space-y-3">{{ $slot }}</div>
                @isset($footer)<div class="modal-foot">{{ $footer }}</div>@endisset
            </form>
        @else
            <div class="space-y-3">{{ $slot }}</div>
            @isset($footer)<div class="modal-foot">{{ $footer }}</div>@endisset
        @endif
    </div>
</div>
