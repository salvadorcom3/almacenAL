@props([
    'name' => 'home',
    'class' => 'w-5 h-5',
    'strokeWidth' => '2',
])

@php
    /**
     * Catálogo Oficial de Iconos Institucionales (Heroicons Outline 24x24)
     * Estándar unificado para BibliotecaAL, ParqueoAL, VisitasAL y Folio Maestro.
     */
    $paths = [
        // Navegación & Base
        'home' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        'menu' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M4 6h16M4 12h16M4 18h16"/>',
        'x' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M6 18L18 6M6 6l12 12"/>',
        'check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M5 13l4 4L19 7"/>',
        'plus' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M12 4v16m8-8H4"/>',
        'minus' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M20 12H4"/>',
        'search' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
        'funnel' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>',
        'refresh' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
        'arrow-path' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>',
        'arrow-right' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M14 5l7 7m0 0l-7 7m7-7H3"/>',
        'arrow-left' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>',
        'arrow-up' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M5 10l7-7m0 0l7 7m-7-7v18"/>',
        'arrow-down' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>',
        'chevron-down' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M19 9l-7 7-7-7"/>',
        'chevron-up' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M5 15l7-7 7 7"/>',
        'chevron-right' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 5l7 7-7 7"/>',
        'chevron-left' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M15 19l-7-7 7-7"/>',

        // Usuarios, Padrón y Roles
        'users' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>',
        'user' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
        'user-plus' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>',
        'user-check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7zM20 9l-3 3-1.5-1.5"/>',
        'badge-check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>',
        'id-card' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>',

        // Biblioteca & Libros
        'book-open' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
        'bookmark' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>',
        'library' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>',

        // Parqueo, Vehículos & Visitas
        'car' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M8 17a2 2 0 100-4 2 2 0 000 4zm8 0a2 2 0 100-4 2 2 0 000 4zm-9-5h10l1.5-4.5A2 2 0 0016.6 6H7.4a2 2 0 00-1.9 1.5L4 12v6a1 1 0 001 1h1m12 0h1a1 1 0 001-1v-6l-1.5-4.5"/>',
        'parking' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 14h3a3 3 0 000-6H9v12m0-6V8"/>',
        'building' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',

        // Códigos, Escaneo y Etiquetas
        'barcode' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M3 4v16M7 4v16M9 4v16M13 4v16M15 4v16M19 4v16M21 4v16"/>',
        'qr' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M3 7V5a2 2 0 012-2h2m10 0h2a2 2 0 012 2v2m0 10v2a2 2 0 01-2 2h-2m-10 0H5a2 2 0 01-2-2v-2m4-8h6m-6 4h6m-6 4h6"/>',
        'camera' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>',

        // Documentos, Reportes & Exportaciones
        'clipboard' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'document-text' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'file-pdf' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 13h2a1 1 0 001-1v-1a1 1 0 00-1-1H9v6m6-3h-2m2 3h-2"/>',
        'file-excel' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 17v-6l3 3m0 0l3-3v6m-9 4h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
        'printer' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>',
        'download' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>',
        'upload' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>',

        // Seguridad & Llaves
        'shield-check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'lock-closed' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>',
        'lock-open' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>',
        'key' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>',
        'fingerprint' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 004 11m0 0a8.003 8.003 0 0115.357-2"/>',

        // Notificaciones & Alertas
        'bell' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
        'bell-slash' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M5.586 15H4a1 1 0 01-1-1v-1a1 1 0 011-1h1.586l4.707-4.707C10.923 6.663 12 7.109 12 8v8c0 .891-1.077 1.337-1.707.707L5.586 15zM17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/>',
        'speakerphone' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>',
        'mail' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
        'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',

        // Sistema & Configuración
        'cog' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'database' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>',
        'server' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>',
        'eye' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>',
        'eye-slash' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>',
        'pencil' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
        'trash' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>',
        'logout' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="'.$strokeWidth.'" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>',
    ];

    $svgContent = $paths[$name] ?? $paths['home'];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
    {!! $svgContent !!}
</svg>
