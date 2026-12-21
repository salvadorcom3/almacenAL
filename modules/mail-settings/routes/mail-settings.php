<?php

use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('index');
    Route::put('/mail', [SettingController::class, 'updateMail'])->name('mail.update');
    Route::post('/mail/test', [SettingController::class, 'testMail'])->name('mail.test');
    Route::post('/clear-cache', [SettingController::class, 'clearCache'])->name('clear-cache');
});
