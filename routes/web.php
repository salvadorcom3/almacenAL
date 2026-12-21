<?php

use Illuminate\Support\Facades\Route;

/**
 * almacenAL — Sistema de Almacén Institucional (bienes de uso y consumo)
 * Construido sobre web-institucional-UI-KIT.
 */

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

// Núcleo del kit: login, usuarios, bitácora, asistente de base de datos
require __DIR__ . '/institutional.php';

// Sistema de almacén
require __DIR__ . '/almacen.php';

// Micro-sistemas del kit que usa este sistema
foreach (['notifications', 'mail-settings', 'ldap-auth', 'integrity'] as $module) {
    if (file_exists($file = __DIR__ . "/../modules/{$module}/routes/{$module}.php")) {
        require $file;
    }
}
