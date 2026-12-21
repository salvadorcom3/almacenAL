<?php

return [
    // Apagado por defecto: actívalo con LDAP_ENABLED=true cuando el proyecto use Directorio Activo.
    'enabled' => env('LDAP_ENABLED', false),

    'host' => env('LDAP_HOST'),               // ej. dc.midominio.gob
    'port' => (int) env('LDAP_PORT', 389),
    'timeout' => (int) env('LDAP_TIMEOUT', 3),

    'domain' => env('LDAP_DOMAIN'),           // NetBIOS: MIDOMINIO  (login MIDOMINIO\usuario)
    'base_dn' => env('LDAP_BASE_DN'),         // OU=Empleados,DC=midominio,DC=gob
    'email_domain' => env('LDAP_EMAIL_DOMAIN'), // midominio.gob  (usuario@dominio)

    // Cuenta de servicio opcional (solo para buscar usuarios). NUNCA la dejes por defecto en el repositorio.
    'service_user' => env('LDAP_SERVICE_USER'),
    'service_password' => env('LDAP_SERVICE_PASSWORD'),

    // Guardar el hash de la última contraseña válida para poder entrar si el servidor LDAP cae (como ParqueoAL).
    // Con false, los usuarios LDAP SOLO entran con el directorio.
    'cache_password' => env('LDAP_CACHE_PASSWORD', true),

    // ¿Crear automáticamente el usuario local si valida en LDAP pero no existe? (por defecto no: autorización explícita)
    'auto_provision' => env('LDAP_AUTO_PROVISION', false),
    'default_role' => env('LDAP_DEFAULT_ROLE', 'staff'),
];
