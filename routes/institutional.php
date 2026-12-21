<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatabaseRescueController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas del Núcleo del Kit (web-institucional-UI-KIT)
|--------------------------------------------------------------------------
| El instalador las registra en routes/web.php con require base_path('routes/institutional.php').
| Cada bloque solo se activa si su módulo está instalado (class_exists), así
| se puede instalar el núcleo por partes. Los micro-sistemas de modules/ traen
| su propio archivo en routes/modules/.
*/

// 0. Catálogo visual del kit (disponible en routes/web.php)


// 1. Autenticación institucional y control de sesión
if (class_exists(AuthController::class)) {
    Route::middleware(['guest'])->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    });
    // Solo en la máquina del desarrollador (APP_ENV=local, petición desde la propia máquina y dominio .test/localhost)
    Route::post('/demo-login', [AuthController::class, 'demoLogin'])->middleware(['guest', 'throttle:10,1'])->name('demo.login');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
}

// 2. Asistente de base de datos (apagado por defecto: ENABLE_DATABASE_RESCUE; ver el controlador)
if (class_exists(DatabaseRescueController::class)) {
    Route::get('/setup-database', [DatabaseRescueController::class, 'show'])->name('database.rescue.show');
    Route::post('/setup-database', [DatabaseRescueController::class, 'configure'])->middleware('throttle:5,1')->name('database.rescue.configure');
}

// 3. Rutas protegidas
Route::middleware(['auth'])->group(function () {
    // Administración (staff y admin)
    Route::middleware(['role:admin'])->group(function () {
        if (class_exists(UserController::class)) {
            Route::resource('users', UserController::class);
        }
        if (class_exists(AuditLogController::class)) {
            Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
            Route::get('/audit-logs/export', [AuditLogController::class, 'export'])->name('audit-logs.export');
        }
    });
});
