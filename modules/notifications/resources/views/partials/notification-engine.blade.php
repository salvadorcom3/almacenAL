{{--
    Motor de Notificaciones en Vivo: Toasts flotantes, Sonido sintetizado, Avisos de escritorio y Polling
    Estándar idéntico a BibliotecaAL de la Asamblea Legislativa.
--}}
<style>
    #liveNotificationsToastContainer {
        position: fixed !important;
        top: 5.5rem !important;
        right: 1.5rem !important;
        left: auto !important;
        z-index: 9999999 !important;
        pointer-events: none !important;
    }
    #liveNotificationsToastContainer .toast-item {
        pointer-events: auto !important;
        cursor: default !important;
    }
    #liveNotificationsToastContainer .toast-item a,
    #liveNotificationsToastContainer .toast-item button {
        pointer-events: auto !important;
        cursor: pointer !important;
    }
</style>

<!-- Contenedor Flotante de Alertas en Vivo (Toasts) al lado derecho con máxima prioridad -->
<div id="liveNotificationsToastContainer" 
     class="fixed flex flex-col gap-2.5 max-w-sm w-full px-2 sm:px-0"></div>

<!-- Motor Reactivo JavaScript -->
<script>
(function() {
    let lastCheckTimestamp = {{ now()->timestamp }};
    const pollIntervalMs = {{ (int) config('institutional.notifications.poll_interval', 8) * 1000 }};
    let isPolling = false;
    let audioCtx = null;

    // Inicializador del AudioContext con desbloqueo en la primera interacción
    function initAudioContext() {
        if (!audioCtx) {
            const AudioClass = window.AudioContext || window.webkitAudioContext;
            if (AudioClass) {
                audioCtx = new AudioClass();
            }
        }
        if (audioCtx && audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    window.addEventListener('click', function unlockAudio() {
        initAudioContext();
        window.removeEventListener('click', unlockAudio);
    }, { once: true });

    // Tono institucional de campanada suave (Web Audio API: D5 587.33Hz + A5 880Hz)
    window.playChime = function() {
        try {
            const ctx = initAudioContext();
            if (!ctx) return;
            const now = ctx.currentTime;

            // Tono 1: D5 (587.33 Hz)
            const osc1 = ctx.createOscillator();
            const gain1 = ctx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(587.33, now);
            gain1.gain.setValueAtTime(0.10, now);
            gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.35);
            osc1.connect(gain1);
            gain1.connect(ctx.destination);
            osc1.start(now);
            osc1.stop(now + 0.35);

            // Tono 2: A5 (880 Hz)
            const osc2 = ctx.createOscillator();
            const gain2 = ctx.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(880, now + 0.12);
            gain2.gain.setValueAtTime(0.14, now + 0.12);
            gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.6);
            osc2.connect(gain2);
            gain2.connect(ctx.destination);
            osc2.start(now + 0.12);
            osc2.stop(now + 0.6);
        } catch (err) {}
    };

    // Notificación nativa de escritorio del Navegador
    function dispatchBrowserNotification(item) {
        if (!('Notification' in window)) return;
        if (Notification.permission === 'granted') {
            try {
                const notif = new Notification(item.title, {
                    body: item.body || item.message || '',
                    icon: '{{ asset(config('institutional.assets.favicon', 'favicon.svg')) }}',
                    tag: item.id || ('notif_' + Date.now())
                });
                notif.onclick = function() {
                    window.focus();
                    if (item.url && item.url !== '#') window.location.href = item.url;
                };
            } catch(e) {}
        }
    }

    // Alerta flotante en pantalla (Toast institucional con borde azul #1E3A5F)
    window.renderLiveToast = function(item) {
        const container = document.getElementById('liveNotificationsToastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = "toast-item bg-[#0F172A] text-white p-4 rounded-2xl shadow-2xl border-2 border-slate-600 flex items-start gap-3 transform transition-all duration-300 -translate-y-2 opacity-0";
        toast.style.cssText = "position: relative !important; z-index: 9999999 !important; pointer-events: auto !important; cursor: default !important;";
        
        const safeTitle = escapeHtml(item.title || 'Notificación');
        const safeBody = escapeHtml(item.body || item.message || '');
        const safeUrl = item.url ? escapeHtml(item.url) : '#';
        const safeTime = escapeHtml(item.time || 'Hace un momento');

        toast.innerHTML = `
            <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 text-white flex items-center justify-center flex-shrink-0 mt-0.5 shadow-inner" style="pointer-events: none;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0" style="pointer-events: auto;">
                <div class="flex items-center justify-between gap-1">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">${safeTitle}</h4>
                    <span class="text-[10px] font-mono text-slate-400">${safeTime}</span>
                </div>
                <p class="text-xs text-slate-200 mt-1 leading-snug">${safeBody}</p>
                <div class="mt-2.5 flex items-center gap-2" style="pointer-events: auto;">
                    <a href="${safeUrl}" style="pointer-events: auto !important; cursor: pointer !important; position: relative !important; z-index: 10 !important;" class="btn-action-toast px-3.5 py-1.5 bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-xs font-semibold rounded-lg shadow-xs transition inline-flex items-center gap-1.5">
                        <span>${escapeHtml(item.action_label || 'Ver Detalle')}</span>
                        <span>&rarr;</span>
                    </a>
                    <button type="button" style="pointer-events: auto !important; cursor: pointer !important; position: relative !important; z-index: 10 !important;" class="btn-dismiss-toast text-xs text-slate-400 hover:text-slate-200 px-2.5 py-1.5 transition">
                        Descartar
                    </button>
                </div>
            </div>
            <button type="button" style="pointer-events: auto !important; cursor: pointer !important; position: relative !important; z-index: 10 !important;" class="btn-dismiss-toast text-slate-400 hover:text-white text-lg leading-none p-1">
                &times;
            </button>
        `;

        toast.querySelectorAll('.btn-dismiss-toast').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                removeToast(toast);
            });
        });

        const actionBtn = toast.querySelector('.btn-action-toast');
        if (actionBtn && safeUrl !== '#') {
            actionBtn.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }

        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('-translate-y-2', 'opacity-0');
        });

        setTimeout(() => {
            removeToast(toast);
        }, 8000);
    };

    function removeToast(toast) {
        if (!toast || !toast.parentNode) return;
        toast.classList.add('opacity-0', '-translate-y-2');
        setTimeout(() => {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 300);
    }

    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // Marcar notificación individual como leída en hover (mouseenter) - Patrón exacto BibliotecaAL
    window.handleReaderNotifHover = function(el) {
        if (!el || el.getAttribute('data-unread') !== '1') return;

        // 1. Marcar localmente como leída para evitar re-ejecución
        el.setAttribute('data-unread', '0');

        const kind = el.getAttribute('data-notif-kind') || 'app_notification';
        const id = el.getAttribute('data-notif-id');

        // 2. Quitar fondos de colores destacados y aplicar fondo blanco sobrio
        el.classList.remove(
            'bg-amber-50/90', 'border-amber-300', 'ring-1', 'ring-amber-300',
            'bg-emerald-50/90', 'border-emerald-300', 'ring-emerald-300',
            'bg-rose-50/90', 'border-rose-300', 'ring-rose-300',
            'bg-blue-50/90', 'border-blue-300', 'ring-blue-300'
        );
        el.classList.add('bg-white', 'hover:bg-slate-50/80', 'border-slate-200');

        // 3. Remover badge de "Nueva"
        const nuevaBadge = el.querySelector('.notif-badge-nueva');
        if (nuevaBadge) nuevaBadge.remove();

        // 4. Quitar animación de pulso/ping al punto de color
        const dot = el.querySelector('.notif-dot');
        if (dot) {
            dot.classList.remove('animate-ping', 'animate-pulse', 'bg-amber-500');
            dot.classList.add('bg-slate-400');
        }

        // 5. Actualizar título, mensaje y badge a estilo leído sobrio
        const title = el.querySelector('.notif-title');
        if (title) {
            title.className = 'notif-title text-xs font-extrabold text-slate-800 leading-snug line-clamp-1';
        }

        const msg = el.querySelector('.notif-msg');
        if (msg) {
            msg.className = 'notif-msg text-[11px] text-slate-500 mt-1';
        }

        const statusBadge = el.querySelector('.notif-status-badge');
        if (statusBadge) {
            statusBadge.className = 'notif-status-badge text-[10px] font-extrabold px-2 py-0.5 rounded border bg-slate-100 text-slate-600 border-slate-200';
        }

        // 6. Decrementar contadores de la interfaz
        updateReaderNotifCounters(-1);

        // 7. Enviar petición asíncrona al backend
        if (id) {
            fetch('{{ route("notifications.mark-read") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ kind: kind, id: id })
            })
            .then(res => res.json())
            .then(data => {
                if (data && typeof data.remaining_count !== 'undefined') {
                    setReaderNotifCount(data.remaining_count);
                }
            })
            .catch(err => console.error('Error al marcar notificación:', err));
        }
    };

    function setReaderNotifCount(count) {
        const bellBadge = document.getElementById('readerBellCounter');
        const headerBadge = document.getElementById('readerActiveNotifsBadge');
        const markAllContainer = document.getElementById('readerMarkAllReadContainer');

        if (bellBadge) {
            if (count > 0) {
                bellBadge.textContent = count > 9 ? '9+' : count;
                bellBadge.classList.remove('hidden');
            } else {
                bellBadge.classList.add('hidden');
            }
        }

        if (headerBadge) {
            headerBadge.textContent = count + (count === 1 ? ' activa' : ' activas');
            if (count > 0) {
                headerBadge.className = 'inline-flex items-center justify-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs font-mono';
            } else {
                headerBadge.className = 'inline-flex items-center justify-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200 shadow-2xs font-mono';
            }
        }

        if (markAllContainer) {
            if (count > 0) {
                markAllContainer.classList.remove('hidden');
            } else {
                markAllContainer.classList.add('hidden');
            }
        }
    }

    function updateReaderNotifCounters(diff) {
        const bellBadge = document.getElementById('readerBellCounter');
        if (bellBadge) {
            let cur = parseInt(bellBadge.textContent) || 0;
            let next = Math.max(0, cur + diff);
            setReaderNotifCount(next);
        }
    }

    // Marcar todas como leídas
    window.markAllNotificationsAsRead = function() {
        fetch('{{ route("notifications.mark-all-read") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            setReaderNotifCount(0);
            document.querySelectorAll('#readerNotificationsList .reader-notif-item').forEach(el => {
                el.setAttribute('data-unread', '0');
                el.classList.remove('bg-amber-50/90', 'border-amber-300', 'ring-1', 'ring-amber-300');
                el.classList.add('bg-white', 'hover:bg-slate-50/80', 'border-slate-200');
                const badge = el.querySelector('.notif-badge-nueva');
                if (badge) badge.remove();
                const dot = el.querySelector('.notif-dot');
                if (dot) {
                    dot.classList.remove('animate-ping', 'animate-pulse', 'bg-amber-500');
                    dot.classList.add('bg-slate-400');
                }
            });
        })
        .catch(err => console.error('Error al marcar todas como leídas:', err));
    };

    // Alternar visibilidad del dropdown
    window.toggleReaderDropdown = function() {
        const dropdown = document.getElementById('readerNotificationsDropdown');
        if (!dropdown) return;
        dropdown.classList.toggle('hidden');
    };

    // Cerrar dropdown al hacer clic fuera
    document.addEventListener('click', function(e) {
        const container = document.getElementById('readerNotificationsContainer');
        const dropdown = document.getElementById('readerNotificationsDropdown');
        if (container && dropdown && !container.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // Avisos de escritorio y permisos
    const bellSvgFilled = `<svg class="w-3 h-3 text-slate-700" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0.5"><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2a1 1 0 011 1v.283c3.082.52 5.5 3.195 5.5 6.434v3.864l1.64 2.46A1 1 0 0119.308 17H4.692a1 1 0 01-.832-1.554l1.64-2.46V9.717C5.5 6.478 7.918 3.803 11 3.283V3a1 1 0 011-1zm-2 17a2 2 0 104 0h-4z"/></svg>`;
    const checkSvgFilled = `<svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`;

    function updatePermissionButtonLabels(permission) {
        const readerLabel = document.getElementById('readerDesktopNotifLabel');
        const readerIcon = document.getElementById('readerDesktopNotifIcon');
        if (readerLabel) {
            if (permission === 'granted') {
                readerLabel.textContent = 'Avisos Activos';
                if (readerIcon) readerIcon.innerHTML = checkSvgFilled;
            } else {
                readerLabel.textContent = 'Avisos en Pantalla';
                if (readerIcon) readerIcon.innerHTML = bellSvgFilled;
            }
        }
    }

    if ('Notification' in window) {
        updatePermissionButtonLabels(Notification.permission);
    }

    window.toggleBrowserNotificationsPermission = function() {
        if (!('Notification' in window)) {
            alert('Tu navegador no soporta notificaciones de escritorio nativas. Las alertas flotantes en pantalla seguirán funcionando normalmente.');
            return;
        }
        if (Notification.permission === 'granted') {
            new Notification('Notificaciones Activas', {
                body: 'Las alertas de escritorio están habilitadas para el sistema institucional.',
                icon: '{{ asset(config('institutional.assets.favicon', 'favicon.svg')) }}'
            });
            updatePermissionButtonLabels('granted');
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission().then(permission => {
                updatePermissionButtonLabels(permission);
                if (permission === 'granted') {
                    playChime();
                    new Notification('¡Notificaciones Activadas!', {
                        body: 'Recibirás avisos instantáneos de alertas institucionales.',
                        icon: '{{ asset(config('institutional.assets.favicon', 'favicon.svg')) }}'
                    });
                }
            });
        } else {
            alert('Las notificaciones de escritorio están bloqueadas en tu navegador para este sitio. Puedes habilitarlas haciendo clic en el icono del candado en la barra de direcciones.');
        }
    };

    // Polling en tiempo real (cada 8 segundos)
    const seenNotificationIds = new Set();
    document.querySelectorAll('#readerNotificationsList [id^="reader_item_"]').forEach(el => {
        seenNotificationIds.add(el.id);
    });

    async function pollServer() {
        if (isPolling) return;
        isPolling = true;

        try {
            const response = await fetch('{{ route('notifications.poll') }}?since=' + lastCheckTimestamp, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                isPolling = false;
                return;
            }

            const data = await response.json();
            if (!data.success) {
                isPolling = false;
                return;
            }

            if (data.timestamp) {
                lastCheckTimestamp = data.timestamp;
            }

            // Actualizar conteos
            setReaderNotifCount(data.count || 0);

            // Disparar nuevos toasts y sonido si hay elementos nuevos
            if (data.new_items && data.new_items.length > 0) {
                let hasUnseen = false;
                data.new_items.forEach(item => {
                    const domId = 'reader_item_' + item.id;
                    if (!seenNotificationIds.has(domId)) {
                        seenNotificationIds.add(domId);
                        renderLiveToast(item);
                        dispatchBrowserNotification(item);
                        hasUnseen = true;
                    }
                });

                if (hasUnseen) {
                    playChime();
                }
            }
        } catch (err) {
            // Silencioso en caso de pérdida de red transitoria
        } finally {
            isPolling = false;
        }
    }

    // Iniciar bucle de sondeo periódico
    setInterval(pollServer, pollIntervalMs);
})();
</script>
