{{--
    Componente: Centro de Notificaciones Institucional en Tiempo Real
    Estándar unificado de BibliotecaAL:
    - Campana con pulso reactivo y badge animado.
    - Orden unificado: Notificaciones nuevas y activas SIEMPRE arriba.
    - Marcado inmediato en hover (mouseenter) con mutación DOM instantánea y fetch asíncrono.
    - Soporte completo para avisos de escritorio del navegador (Web Notifications API).
--}}
@php
    $currentUser = auth()->user();
    $rawNotifications = $currentUser 
        ? \App\Models\AppNotification::where('user_id', $currentUser->id)->latest()->take(15)->get()
        : collect();

    // Ordenar: No leídas primero, luego más recientes
    $notifications = $rawNotifications->sort(function ($a, $b) {
        $uA = is_null($a->read_at) ? 1 : 0;
        $uB = is_null($b->read_at) ? 1 : 0;
        if ($uA !== $uB) {
            return $uB <=> $uA;
        }
        $tA = $a->created_at ? $a->created_at->timestamp : 0;
        $tB = $b->created_at ? $b->created_at->timestamp : 0;
        return $tB <=> $tA;
    })->values();

    $unreadCount = $rawNotifications->whereNull('read_at')->count();
@endphp

<div class="relative" id="readerNotificationsContainer">
    <!-- Botón Campana con Ping Reactivo -->
    <button id="readerBellButton" 
            type="button" 
            onclick="toggleReaderDropdown()" 
            class="relative p-2 rounded-xl text-slate-300 hover:text-white bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 transition focus:outline-none flex items-center justify-center cursor-pointer shadow-sm" 
            title="Centro de Notificaciones y Avisos">
        <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
        </svg>

        <!-- Indicador Pulsante de No Leídas -->
        <span id="readerBellCounter" 
              class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute -top-1.5 -right-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-rose-600 text-white text-[10px] font-extrabold ring-2 ring-slate-900 shadow-md font-mono {{ $unreadCount > 0 ? 'animate-bounce' : '' }}">
            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
        </span>
    </button>

    <!-- Menú Desplegable del Centro de Notificaciones -->
    <div id="readerNotificationsDropdown" 
         class="hidden absolute right-0 top-full mt-2 w-80 sm:w-96 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200 p-3 z-50 animate-scale-up text-slate-800 max-h-[85vh] flex flex-col">
        
        <!-- Header del Dropdown -->
        <div class="flex items-center justify-between px-2 pb-2.5 border-b border-slate-100 mb-2 flex-shrink-0">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-xs uppercase text-slate-800 tracking-wider">Centro de Notificaciones</span>
                <span id="readerActiveNotifsBadge" class="inline-flex items-center justify-center px-2 py-0.5 rounded-lg text-[10px] font-bold {{ $unreadCount > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }} shadow-2xs font-mono">
                    {{ $unreadCount }} {{ $unreadCount === 1 ? 'activa' : 'activas' }}
                </span>
            </div>

            <div id="readerMarkAllReadContainer" class="{{ $unreadCount > 0 ? '' : 'hidden' }}">
                <button type="button" 
                        onclick="markAllNotificationsAsRead()" 
                        class="text-[10px] font-bold text-slate-500 hover:text-slate-800 underline transition cursor-pointer">
                    Marcar todas
                </button>
            </div>
        </div>

        <!-- Contenido Desplazable de Avisos (Orden unificado: no leídas arriba) -->
        <div id="readerNotificationsList" class="space-y-2 overflow-y-auto flex-1 pr-0.5 max-h-96 divide-y-0">
            @php $previousWasUnread = null; @endphp
            @forelse($notifications as $notif)
                @php $isUnread = is_null($notif->read_at); @endphp

                @if($previousWasUnread === true && !$isUnread)
                    <div class="flex items-center gap-2 py-1 px-1 my-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        <span class="h-px bg-slate-200 flex-1"></span>
                        <span>Historial Anterior</span>
                        <span class="h-px bg-slate-200 flex-1"></span>
                    </div>
                @endif
                @php $previousWasUnread = $isUnread; @endphp

                <div id="reader_item_notif_{{ $notif->id }}" 
                     class="reader-notif-item p-3 rounded-2xl border transition group relative {{ $isUnread ? 'bg-amber-50/90 border-amber-300 ring-1 ring-amber-300' : 'bg-white hover:bg-slate-50/80 border-slate-200' }}"
                     data-notif-kind="app_notification"
                     data-notif-id="{{ $notif->id }}"
                     data-unread="{{ $isUnread ? '1' : '0' }}"
                     onmouseenter="handleReaderNotifHover(this)">
                    
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="notif-dot w-2 h-2 rounded-full {{ $isUnread ? 'bg-amber-500 animate-ping' : 'bg-slate-400' }} flex-shrink-0"></span>
                            <h5 class="notif-title text-xs font-extrabold {{ $isUnread ? 'text-slate-900 font-bold' : 'text-slate-800' }} leading-snug line-clamp-1">
                                {{ $notif->title }}
                            </h5>
                        </div>

                        <div class="flex items-center gap-1 flex-shrink-0">
                            @if($isUnread)
                                <span class="notif-badge-nueva text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-amber-200 text-amber-900 border border-amber-300 shadow-2xs">
                                    Nueva
                                </span>
                            @endif
                            <span class="notif-status-badge text-[10px] font-extrabold px-2 py-0.5 rounded border {{ $isUnread ? ($notif->badge_class ?: 'bg-amber-100 text-amber-900 border-amber-300') : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $notif->badge ?: 'Aviso' }}
                            </span>
                        </div>
                    </div>

                    <p class="notif-msg text-[11px] mt-1 {{ $isUnread ? 'text-slate-800 font-medium' : 'text-slate-500' }} leading-relaxed">
                        {{ $notif->message }}
                    </p>

                    <div class="flex items-center justify-between text-[10px] text-slate-400 mt-2 pt-1.5 border-t border-slate-100 font-mono">
                        @if($notif->action_url && $notif->action_url !== '#')
                            <a href="{{ $notif->action_url }}" class="text-xs font-semibold text-[#0F2744] hover:underline flex items-center gap-1">
                                <span>Ver Detalle</span>
                                <span>&rarr;</span>
                            </a>
                        @else
                            <span class="text-slate-400 font-sans">Institucional</span>
                        @endif
                        <span>{{ $notif->created_at ? $notif->created_at->diffForHumans() : 'Reciente' }}</span>
                    </div>
                </div>
            @empty
                <div id="readerEmptyState" class="py-8 text-center text-slate-400">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2 font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-700">¡Todo al día!</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">No tienes avisos ni notificaciones pendientes.</p>
                </div>
            @endforelse
        </div>

        <!-- Footer del Dropdown con Interruptor de Avisos en Pantalla -->
        <div class="pt-2 border-t border-slate-100 mt-2 flex items-center justify-between flex-shrink-0">
            <button type="button" 
                    id="btnReaderDesktopNotif" 
                    onclick="toggleBrowserNotificationsPermission()" 
                    class="text-[9px] text-slate-600 hover:text-slate-900 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-2 py-1 rounded-lg flex items-center gap-1 font-semibold transition cursor-pointer shadow-2xs" 
                    title="Activar notificaciones de escritorio en tu navegador">
                <span id="readerDesktopNotifIcon" class="flex items-center justify-center">
                    <svg class="w-3 h-3 text-slate-700" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0.5">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2a1 1 0 011 1v.283c3.082.52 5.5 3.195 5.5 6.434v3.864l1.64 2.46A1 1 0 0119.308 17H4.692a1 1 0 01-.832-1.554l1.64-2.46V9.717C5.5 6.478 7.918 3.803 11 3.283V3a1 1 0 011-1zm-2 17a2 2 0 104 0h-4z"/>
                    </svg>
                </span>
                <span id="readerDesktopNotifLabel">Avisos en Pantalla</span>
            </button>

            <span class="text-[9px] text-slate-400 font-mono">Tiempo Real</span>
        </div>
    </div>
</div>
