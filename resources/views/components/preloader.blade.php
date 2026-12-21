<!-- Barra Láser Superior Ultra-Minimalista Secundaria (1px) con Spinner en Botón Principal -->
<div id="appLaserBarContainer" 
     class="pointer-events-none" 
     style="display: none; position: fixed; top: 0; left: 0; right: 0; height: 1px; z-index: 999999; overflow: visible; opacity: 0; transition: opacity 0.2s ease;" 
     role="progressbar" 
     aria-hidden="true">
    <div id="appLaserBar" 
         style="height: 100%; width: 0%; max-width: 100%; background: #3B82F6; box-shadow: 0 0 4px rgba(59, 130, 246, 0.6); transition: width 0.3s ease-out;">
    </div>
</div>

<script>
(function() {
    var container = document.getElementById('appLaserBarContainer');
    var bar = document.getElementById('appLaserBar');
    var activeButton = null;
    var progressInterval = null;
    var debounceTimer = null;
    var currentProgress = 0;

    window.showAppPreloader = function(title, message, options) {
        options = options || {};
        var delay = (typeof options.delay === 'number') ? options.delay : 0;

        if (debounceTimer) clearTimeout(debounceTimer);

        var startProgress = function() {
            if (!container || !bar) return;

            if (progressInterval) clearInterval(progressInterval);
            currentProgress = 22;

            container.style.display = 'block';
            void container.offsetHeight;
            container.style.opacity = '1';
            bar.style.width = currentProgress + '%';

            progressInterval = setInterval(function() {
                if (currentProgress < 60) {
                    currentProgress += Math.random() * 12 + 5;
                } else if (currentProgress < 85) {
                    currentProgress += Math.random() * 4 + 1;
                } else if (currentProgress < 92) {
                    currentProgress += 0.5;
                }
                if (currentProgress > 92) currentProgress = 92;
                bar.style.width = currentProgress + '%';
            }, 300);
        };

        if (delay > 0) {
            debounceTimer = setTimeout(startProgress, delay);
        } else {
            startProgress();
        }
    };

    window.hideAppPreloader = function() {
        if (debounceTimer) {
            clearTimeout(debounceTimer);
            debounceTimer = null;
        }
        if (progressInterval) {
            clearInterval(progressInterval);
            progressInterval = null;
        }

        if (activeButton) {
            var origHtml = activeButton.getAttribute('data-preloader-orig-html');
            if (origHtml !== null) {
                activeButton.innerHTML = origHtml;
                activeButton.removeAttribute('data-preloader-orig-html');
            }
            activeButton.classList.remove('pointer-events-none', 'opacity-80');
            activeButton = null;
        }

        if (!container || !bar) return;

        bar.style.width = '100%';
        setTimeout(function() {
            container.style.opacity = '0';
            setTimeout(function() {
                container.style.display = 'none';
                bar.style.width = '0%';
                currentProgress = 0;
            }, 250);
        }, 300);
    };

    window.addEventListener('pageshow', function() {
        window.hideAppPreloader();
    });

    function setButtonLoading(btn, loadingText) {
        if (!btn) return;
        activeButton = btn;

        if (!btn.hasAttribute('data-preloader-orig-html')) {
            btn.setAttribute('data-preloader-orig-html', btn.innerHTML);
        }
        btn.classList.add('pointer-events-none', 'opacity-80');

        btn.innerHTML = '<svg class="w-3.5 h-3.5 text-current animate-spin flex-shrink-0 inline-block mr-1.5" fill="none" viewBox="0 0 24 24">' +
            '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>' +
            '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>' +
        '</svg><span>' + (loadingText || 'Generando...') + '</span>';
    }

    async function handleDownload(target, loadingText) {
        var href = target.getAttribute('href');
        if (!href) return;

        window.showAppPreloader(null, null, { delay: 0 });
        setButtonLoading(target, loadingText || 'Generando...');

        try {
            var response = await fetch(href, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Error en el servidor al generar el archivo');
            }

            var disposition = response.headers.get('Content-Disposition');
            var filename = 'Reporte_Institucional.xlsx';
            if (disposition && disposition.indexOf('filename=') !== -1) {
                var matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
                if (matches != null && matches[1]) {
                    filename = matches[1].replace(/['"]/g, '');
                }
            }

            var blob = await response.blob();
            var downloadUrl = window.URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.style.display = 'none';
            a.href = downloadUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();

            setTimeout(function() {
                a.remove();
                window.URL.revokeObjectURL(downloadUrl);
            }, 200);

            window.hideAppPreloader();
        } catch (err) {
            console.error('Error en descarga:', err);
            window.hideAppPreloader();
            alert('No se pudo completar la descarga. Por favor intenta de nuevo.');
        }
    }

    document.addEventListener('click', function(e) {
        var target = e.target.closest('a');
        if (!target) return;

        var href = target.getAttribute('href') || '';
        if (!href || href === '#' || href.indexOf('javascript:') === 0) return;
        if (target.getAttribute('target') === '_blank') return;

        var isExplicit = target.getAttribute('data-preloader') === 'true';
        var isCatalogExcel = href.indexOf('/reports/catalog-excel') !== -1 || href.indexOf('catalog-excel') !== -1;
        var isAdminLogsExcel = href.indexOf('exportLogsExcel') !== -1 || href.indexOf('logs-excel') !== -1;

        if (isExplicit || isCatalogExcel || isAdminLogsExcel) {
            e.preventDefault();
            e.stopPropagation();

            var loadingText = target.getAttribute('data-preloader-text') || 'Generando Excel...';
            handleDownload(target, loadingText);
        }
    });

    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form) return;

        var isHeavyFilter = form.id === 'catalogFilterForm' || form.getAttribute('data-preloader') === 'true';
        if (isHeavyFilter) {
            window.showAppPreloader(null, null, { delay: 300 });

            var submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                setTimeout(function() {
                    setButtonLoading(submitBtn, 'Buscando...');
                }, 300);
            }
        }
    });
})();
</script>
