{{-- Preloader central y ventana de confirmación con cuenta regresiva (VisitasAL). Desarrollado por: Mauricio Cardoza --}}
<!-- Overlay Preloader Central (Estilo Institucional VisitasAL) -->
<div id="appPreloaderOverlay" 
     style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); z-index: 999998; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.25s ease;"
     class="flex items-center justify-center p-4">
    <div style="background: white; border-radius: 1.25rem; padding: 1.75rem 2.25rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); border: 1px solid #e2e8f0; display: flex; flex-direction: column; align-items: center; gap: 1rem; max-width: 360px; width: 100%; text-align: center;">
        <div style="position: relative; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center;">
            <svg class="animate-spin" style="width: 56px; height: 56px;" fill="none" viewBox="0 0 24 24">
                <circle style="opacity: 0.15; color: #0F172A;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path style="color: #111729;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;">
                <span style="display: block; width: 8px; height: 8px; border-radius: 9999px; background-color: #111729;" class="animate-ping"></span>
            </div>
        </div>
        <div>
            <h4 id="appPreloaderTitle" style="font-size: 1rem; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.25;">Procesando...</h4>
            <p id="appPreloaderMsg" style="font-size: 0.75rem; font-weight: 500; color: #64748B; margin-top: 0.375rem; margin-bottom: 0;">Por favor espere un momento...</p>
        </div>
    </div>
</div>

<!-- Modal: Registro enviado (Estilo Institucional VisitasAL) -->
<div id="appSuccessModal" 
     style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px); z-index: 999999; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.25s ease;" 
     class="flex items-center justify-center p-4">
    <div style="background: white; border-radius: 1.25rem; border: 1px solid #e2e8f0; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); max-width: 420px; width: 100%; overflow: hidden; text-align: center; padding: 2rem 1.75rem;">
        <!-- Ícono de Éxito Circular con Acento Dorado -->
        <div style="width: 68px; height: 68px; border-radius: 1.25rem; background: #111729; border: 1px solid #111729; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem auto;">
            <svg style="width: 36px; height: 36px; color: #FFFFFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h3 id="appSuccessTitle" style="font-size: 1.35rem; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.025em;">
            Registro enviado
        </h3>

        <p id="appSuccessDesc" style="font-size: 0.8125rem; color: #475569; margin-top: 0.5rem; margin-bottom: 1.5rem; line-height: 1.5;">
            La operación se completó correctamente.
        </p>

        <!-- Botón para volver al Panel Principal -->
        <button type="button" 
                id="btnSuccessContinue"
                onclick="window.closeSuccessModal()" 
                style="width: 100%; padding: 0.75rem 1rem; background-color: #0F172A; color: white; font-weight: 700; font-size: 0.875rem; border-radius: 0.75rem; border: none; display: flex; align-items: center; justify-content: center; gap: 0.5rem; cursor: pointer; transition: all 0.15s ease; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            <span id="appSuccessBtnText">Continuar</span>
            <span id="countdownText" style="font-size: 0.75rem; color: #94A3B8; font-family: monospace; font-weight: 400;">(3s)</span>
            <svg style="width: 16px; height: 16px; color: #CBD5E1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>
    </div>
</div>
<script>
(function () {
    // Se apoya en la barra superior (components/preloader): aquí solo se agrega la tarjeta central y la confirmación
    const overlay = document.getElementById('appPreloaderOverlay');
    const modal = document.getElementById('appSuccessModal');
    const barraMostrar = window.showAppPreloader, barraOcultar = window.hideAppPreloader;
    let espera = null, cuenta = null, destino = @json(url('/'));

    window.showAppPreloader = function (title, message, options = {}) {
        barraMostrar?.(title, message, options);
        if (!title && !options.overlay) return;
        clearTimeout(espera);
        espera = setTimeout(() => {
            if (title) document.getElementById('appPreloaderTitle').textContent = title;
            if (message) document.getElementById('appPreloaderMsg').textContent = message;
            overlay.style.display = 'flex'; void overlay.offsetHeight; overlay.style.opacity = '1';
        }, options.delay || 0);
    };
    window.hideAppPreloader = function () {
        clearTimeout(espera);
        barraOcultar?.();
        overlay.style.opacity = '0';
        setTimeout(() => { if (overlay.style.opacity === '0') overlay.style.display = 'none'; }, 250);
    };

    // showSuccessModal(mensaje, url|null, { title, button, seconds }). Sin url solo se cierra.
    window.showSuccessModal = function (message, url, options = {}) {
        window.hideAppPreloader();
        destino = url || null;
        document.getElementById('appSuccessDesc').textContent = message || 'La operación se completó correctamente.';
        document.getElementById('appSuccessTitle').textContent = options.title || 'Registro enviado';
        document.getElementById('appSuccessBtnText').textContent = options.button || (url ? 'Continuar' : 'Cerrar');
        modal.style.display = 'flex'; modal.style.opacity = '1';
        modal.firstElementChild.classList.add('animate-scale-up');
        let s = options.seconds || 3;
        const n = document.getElementById('countdownText');
        n.textContent = '(' + s + 's)';
        clearInterval(cuenta);
        cuenta = setInterval(() => { n.textContent = '(' + (--s) + 's)'; if (s <= 0) window.closeSuccessModal(); }, 1000);
    };
    window.closeSuccessModal = function () {
        clearInterval(cuenta);
        if (destino) { window.location.href = destino; return; }
        modal.style.display = 'none';
    };
    window.addEventListener('pageshow', () => window.hideAppPreloader());

    // Formularios con data-preloader-title muestran la tarjeta central
    document.addEventListener('submit', (e) => {
        const f = e.target;
        if (!e.defaultPrevented && f?.dataset?.preloaderTitle) window.showAppPreloader(f.dataset.preloaderTitle, f.dataset.preloaderMsg);
    });
})();
</script>
