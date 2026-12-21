<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationSettingController;
use Illuminate\Support\Facades\Route;

// Centro de notificaciones (BibliotecaAL). En almacenAL siempre exige sesión y token CSRF.
Route::middleware('auth')->group(function () {
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->middleware('throttle:60,1')->name('notifications.poll');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/mark-read/{id?}', [NotificationController::class, 'markSingleAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/simulate', [NotificationController::class, 'simulate'])->middleware(['role:admin', 'throttle:20,1'])->name('notifications.simulate');

    Route::get('/modules/notifications', [NotificationSettingController::class, 'index'])->middleware('role:admin')->name('notifications.index');
    Route::post('/modules/notifications', [NotificationSettingController::class, 'update'])->middleware('role:admin')->name('notifications.settings.update');
});
