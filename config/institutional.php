<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identidad Visual y Parámetros Institucionales
    |--------------------------------------------------------------------------
    | Todo lo visible del kit (layout, login, correos, footer) sale de aquí.
    | Cada proyecto nuevo solo debe ajustar este archivo y/o el .env.
    */
    'name' => env('INSTITUTION_NAME', config('app.name', 'Sistema Institucional')),
    'subtitle' => env('INSTITUTION_SUBTITLE', 'Almacén institucional de bienes de uso y consumo'),
    'acronym' => env('INSTITUTION_ACRONYM', 'SI'),
    'organization' => env('INSTITUTION_ORGANIZATION', 'Asamblea Legislativa de El Salvador'),
    'logo_emoji' => env('INSTITUTION_LOGO_EMOJI', '🏛️'),

    // Archivos dentro de public/. Si no existen, el kit usa un respaldo (emoji / degradado).
    'assets' => [
        'logo' => env('INSTITUTION_LOGO', 'images/logo.svg'),              // Sidebar
        'logo_login' => env('INSTITUTION_LOGO_LOGIN', 'images/logo_login.png'), // Cabecera del login
        'login_hero' => env('INSTITUTION_LOGIN_HERO', 'images/login-hero.jpg'), // Foto del split-card
        'avatar' => env('INSTITUTION_AVATAR', 'images/default-avatar.svg'),
        'favicon' => 'favicon.svg',
    ],

    // Paleta oficial (referencia; las clases Tailwind del kit usan estos mismos valores)
    'colors' => [
        'primary' => env('INSTITUTION_PRIMARY_COLOR', '#0F172A'), // Deep Slate
        'button' => '#0F2744',                                    // Botón primario
        'button_hover' => '#1E3A5F',
        'accent' => env('INSTITUTION_ACCENT_COLOR', '#1E3A5F'),   // Azul de acento
        'background' => '#F8FAFC',                                // slate-50
    ],

    // Autor y desarrollador (no eliminar de las vistas)
    'developer' => env('DEVELOPER_NAME', 'Mauricio Cardoza'),

    /*
    |--------------------------------------------------------------------------
    | Navegación del sidebar
    |--------------------------------------------------------------------------
    | Cada módulo del hub agrega aquí su entrada (el instalador te dice cuál).
    | Campos: label, route, icon (clave de resources/views/components/ui/icon),
    | active (patrón routeIs, opcional), roles (opcional), section (separador previo).
    */
    'nav' => [
        ['label' => 'Panel', 'route' => 'dashboard', 'icon' => 'home', 'active' => 'dashboard'],
        ['label' => 'Requisiciones', 'route' => 'requisiciones.index', 'icon' => 'clipboard', 'active' => 'requisiciones.*'],
        ['label' => 'Catálogo de artículos', 'route' => 'articulos.index', 'icon' => 'barcode', 'active' => 'articulos.*'],
        ['label' => 'Ingresos', 'route' => 'ingresos.index', 'icon' => 'download', 'active' => 'ingresos.*', 'roles' => ['admin', 'staff'], 'section' => true],
        ['label' => 'Ajustes y toma física', 'route' => 'ajustes.index', 'icon' => 'refresh', 'active' => 'ajustes.*', 'roles' => ['admin', 'staff']],
        ['label' => 'Reportes', 'route' => 'reportes.index', 'icon' => 'file-excel', 'active' => 'reportes.*', 'roles' => ['admin', 'staff']],
        ['label' => 'Configuración del almacén', 'route' => 'catalogo.index', 'params' => ['tipo' => 'proveedores'], 'icon' => 'building', 'active' => 'catalogo.*', 'roles' => ['admin', 'staff'], 'section' => true],
        ['label' => 'Padrón de usuarios', 'route' => 'users.index', 'icon' => 'users', 'active' => 'users.*', 'roles' => ['admin']],
        ['label' => 'Bitácora de auditoría', 'route' => 'audit-logs.index', 'icon' => 'shield-check', 'active' => 'audit-logs.*', 'roles' => ['admin']],
        ['label' => 'Integridad', 'route' => 'integrity.index', 'icon' => 'lock-closed', 'active' => 'integrity.*', 'roles' => ['admin']],
        ['label' => 'Avisos por correo', 'route' => 'notifications.index', 'icon' => 'bell', 'active' => 'notifications.*', 'roles' => ['admin']],
        ['label' => 'Panel de control', 'route' => 'settings.index', 'icon' => 'cog', 'active' => 'settings.*', 'roles' => ['admin']],
    ],

    // Buscador global del topbar (activar con 'route' => nombre de la ruta JSON del módulo)
    'search' => [
        'route' => env('INSTITUTION_SEARCH_ROUTE', 'search.live'), // devuelve {total, query, groups:[...]}
        'placeholder' => 'Buscar artículo, requisición u orden de compra...',
    ],

    // Notificaciones en vivo (campana + toasts + sonido + avisos de escritorio)
    'notifications' => [
        'poll_interval' => env('NOTIFICATIONS_POLL_SECONDS', 20),
        // Clases invocables extra (reciben User + Carbon $since y devuelven array de items).
        // Patrón tomado del polling de BibliotecaAL: reservas / prórrogas pendientes, etc.
        // Eventos con aviso por correo configurable (modules/notifications)
        'events' => [
            'requisicion_enviada' => 'Requisición enviada a aprobación',
            'requisicion_aprobada' => 'Requisición aprobada',
            'requisicion_rechazada' => 'Requisición rechazada',
            'requisicion_despachada' => 'Requisición despachada',
            'stock_minimo' => 'Artículos en existencia mínima',
        ],
        'pollers' => [
            // \App\Notifications\Pollers\PendingReservations::class,
        ],
    ],

    // Menú «Opciones» de la barra superior (accesos rápidos)
    'quick_actions' => [
        ['label' => 'Nueva requisición', 'hint' => 'Solicitar materiales al almacén', 'route' => 'requisiciones.create', 'icon' => 'plus'],
        ['label' => 'Registrar ingreso', 'hint' => 'Compra, donación o devolución', 'route' => 'ingresos.create', 'icon' => 'download', 'roles' => ['admin', 'staff']],
        ['label' => 'Toma física', 'hint' => 'Ajustar existencias', 'route' => 'ajustes.create', 'icon' => 'refresh', 'roles' => ['admin', 'staff']],
        ['label' => 'Existencias valoradas', 'hint' => 'Excel para contabilidad', 'route' => 'reportes.index', 'icon' => 'file-excel', 'roles' => ['admin', 'staff']],
    ],

    // Migrar solo al cambiar config('app.version'). Apagado por defecto (modules/auto-migrate)
    'auto_migrate' => env('AUTO_MIGRATE', false),

    // Roles admitidos por defecto (users.role)
    'roles' => [
        'admin' => 'Administración',
        'staff' => 'Guardalmacén',
        'operator' => 'Jefe de unidad',
        'user' => 'Solicitante',
    ],

    // Bitácora: etiquetas legibles por módulo y acción (se amplían por proyecto)
    'audit' => [
        'modules' => [
            'seguridad' => 'Autenticación y Seguridad',
            'usuarios' => 'Padrón de Usuarios',
            'comunicacion' => 'Comunicados y Correo',
            'configuracion' => 'Configuración',
            'almacen' => 'Almacén',
            'sistema' => 'Sistema',
        ],
        'actions' => [
            'login' => 'Inicio de Sesión',
            'logout' => 'Cierre de Sesión',
            'create' => 'Registro',
            'update' => 'Modificación',
            'delete' => 'Eliminación',
            'consulta_acceso' => 'Consulta QR',
            'general_announcement' => 'Comunicado Emitido',
            'update_mail_settings' => 'Configuración de Correo',
            'test_mail_success' => 'Prueba SMTP Exitosa',
            'test_mail_failed' => 'Prueba SMTP Fallida',
            'clear_cache' => 'Limpieza de Caché',
            'export' => 'Exportación',
        ],
    ],

    // Correo seguro (SafeMail)
    'mail' => [
        'socket_timeout' => env('SAFE_MAIL_TIMEOUT', 0.4),
        'flash_on_failure' => env('SAFE_MAIL_FALLBACK_ALERT', true),
    ],

    // Asistente /setup-database: reescribe el .env, por eso viene APAGADO. Actívalo solo al instalar
    // (ENABLE_DATABASE_RESCUE=true) y apágalo después. Con el sistema ya operativo, solo admins.
    'allow_database_rescue' => env('ENABLE_DATABASE_RESCUE', false),

    // Seguridad y control de sesión única
    'single_session_per_user' => env('INSTITUTIONAL_SINGLE_SESSION', true),
    'root_username' => env('INSTITUTIONAL_ROOT_USER', 'root'),
];
