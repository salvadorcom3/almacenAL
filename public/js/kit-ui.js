/*
 * Comportamientos institucionales (portados de VisitasAL): efectos de modales, cierre con Esc
 * y calendario dd/mm/aaaa en español. Desarrollado por: Mauricio Cardoza
 */
// Efecto único de abrir/cerrar para todos los modales (fondo que se desvanece y recuadro con el efecto del menú Opciones). Se detecta por la clase hidden. Al abrir, la clase modal-fx-in se queda hasta cerrar, para que la animación propia del recuadro no vuelva a arrancar. Al cerrar no se toca hidden: modal-fx-out mantiene visible el modal 150 ms, así reabrirlo durante la salida funciona. En celular los modales data-sheet (pantalla completa) no se animan.
(function () {
    const pc = () => window.matchMedia('(min-width: 640px)').matches;
    const sel = '.fixed.inset-0.bg-slate-900\\/60, .fixed.inset-0.bg-slate-950\\/70, .fixed.inset-0[role="dialog"]';
    const visible = new WeakMap();
    const timers = new WeakMap();
    function abrir(m) {
        clearTimeout(timers.get(m));
        m.classList.remove('modal-fx-out', 'modal-fx-in');
        void m.offsetWidth;
        m.classList.add('modal-fx-in', 'modal-fx-anim');
        setTimeout(() => m.classList.remove('modal-fx-anim'), 160);
    }
    function cerrar(m) {
        clearTimeout(timers.get(m));
        m.classList.remove('modal-fx-in');
        void m.offsetWidth;
        m.classList.add('modal-fx-out');
        timers.set(m, setTimeout(() => m.classList.remove('modal-fx-out'), 150));
    }
    function iniciar() {
        const obs = new MutationObserver(cambios => cambios.forEach(c => {
            const m = c.target;
            const ahora = !m.classList.contains('hidden');
            if (visible.get(m) === ahora) return;
            visible.set(m, ahora);
            if (m.hasAttribute('data-sheet') && !pc()) { m.classList.remove('modal-fx-in', 'modal-fx-out'); return; }
            if (ahora) abrir(m); else cerrar(m);
        }));
        document.querySelectorAll(sel).forEach(m => {
            if (m.id === 'mobileSidebarBackdrop' || m.id === 'topbarSearchBackdrop') return;
            if (m.parentElement && m.parentElement.closest('.fixed.inset-0')) return;
            const panel = m.querySelector('[data-fx-panel]') || m.querySelector('.shadow-2xl') || m.firstElementChild;
            if (!panel) return;
            panel.setAttribute('data-fx-panel', '');
            visible.set(m, !m.classList.contains('hidden'));
            obs.observe(m, { attributes: true, attributeFilter: ['class'] });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar); else iniciar();
})();

window.initAppDatePicker = function(target, options = {}) {
            if (typeof flatpickr === 'undefined') return;
            const elements = (typeof target === 'string') 
                ? document.querySelectorAll(target) 
                : (target instanceof NodeList || Array.isArray(target) ? target : [target]);

            elements.forEach(function(el) {
                if (!el || el._flatpickr) return;

                // Si el input era type="date", convertir a text para evitar colisiones nativas del navegador
                if (el.type === 'date') {
                    try {
                        el.type = 'text';
                    } catch (e) {}
                }

                const currentVal = el.value || '';
                const baseClass = el.getAttribute('class') || '';
                const minVal = el.getAttribute('min') || undefined;
                const maxVal = el.getAttribute('max') || undefined;

                flatpickr(el, {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "d/m/Y",
                    altInputClass: baseClass + ' cursor-pointer',
                    locale: "es",
                    allowInput: true,
                    disableMobile: true,
                    minDate: minVal,
                    maxDate: maxVal,
                    defaultDate: currentVal || undefined,
                    onChange: function(selectedDates, dateStr, instance) {
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        if (typeof options.onChange === 'function') {
                            options.onChange(selectedDates, dateStr, instance);
                        }
                    },
                    ...options
                });
            });
        };

        document.addEventListener('DOMContentLoaded', function() {
            window.initAppDatePicker('input[type="date"], .flatpickr-date, [data-flatpickr]');
        });

// Abre y cierra cualquier modal del kit por su id
window.kitModal = {
    open(id) { const m = document.getElementById(id); if (m) { m.classList.remove('hidden'); document.body.classList.add('overflow-hidden'); } },
    close(id) { const m = typeof id === 'string' ? document.getElementById(id) : id; if (m) { m.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); } },
};
document.addEventListener('click', (e) => {
    const abrir = e.target.closest('[data-modal-open]');
    if (abrir) { e.preventDefault(); window.kitModal.open(abrir.dataset.modalOpen); return; }
    const cerrar = e.target.closest('[data-modal-close]');
    if (cerrar) { e.preventDefault(); window.kitModal.close(cerrar.closest('[data-modal]')); return; }
    if (e.target.matches('[data-modal]')) window.kitModal.close(e.target);
});
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const abiertos = document.querySelectorAll('[data-modal]:not(.hidden)');
    if (abiertos.length) window.kitModal.close(abiertos[abiertos.length - 1]);
});
