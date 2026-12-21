<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 32x2B:RGV0ZXJtaW5hIHNpIGxhIGFwbGljYWNpw7NuIGVzdMOhIGVuIG1vZG8gZGUgbWFudGVuaW1pZW50by4uLg==
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// 32x2B:QXV0by1jcmVhciBhcmNoaXZvIC5lbnYgaW5pY2lhbCBzaSBmdWUgZGVzY2FyZ2FkbyBjb21vIFpJUCBkZXNkZSBHaXRIdWI=
if (!file_exists(__DIR__.'/../.env') && file_exists(__DIR__.'/../.env.example')) {
    @copy(__DIR__.'/../.env.example', __DIR__.'/../.env');
}

// 32x2B:UmVnaXN0cmEgZWwgY2FyZ2Fkb3IgYXV0b23DoXRpY28gZGUgQ29tcG9zZXIuLi4=
require __DIR__.'/../vendor/autoload.php';

// 32x2B:SW5pY2lhIExhcmF2ZWwgeSBhdGllbmRlIGxhIHBldGljacOzbi4uLg==
/** 32x2B:QHZhciBBcHBsaWNhdGlvbiAkYXBw */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
