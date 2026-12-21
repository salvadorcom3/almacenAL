<?php

use App\Http\Controllers\IntegrityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->prefix('modules/integrity')->group(function () {
    Route::get('/', [IntegrityController::class, 'index'])->name('integrity.index');
    Route::post('/verify', [IntegrityController::class, 'verify'])->middleware('throttle:6,1')->name('integrity.verify');
});
