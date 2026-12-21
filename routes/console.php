<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Muestra una frase inspiradora');

// Integridad (modules/integrity)
\Illuminate\Support\Facades\Schedule::command('integridad:verificar')->hourly();
\Illuminate\Support\Facades\Schedule::command('bitacora:verificar --silencioso')->dailyAt('02:30');
\Illuminate\Support\Facades\Schedule::command('bitacora:depurar --meses=12')->monthlyOn(1, '03:00');

// Respaldo diario (modules/db-backup)
\Illuminate\Support\Facades\Schedule::command('bd:respaldar')->dailyAt('01:30');
