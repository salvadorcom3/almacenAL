<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class IntegrityController extends Controller
{
    public function index()
    {
        return view('integrity.index', ['checks' => null]);
    }

    public function verify()
    {
        $checks = [];
        foreach (['integridad:verificar' => 'Código del sistema', 'bitacora:verificar' => 'Cadena de la bitácora'] as $command => $label) {
            $ok = Artisan::call($command) === 0;
            $checks[] = ['label' => $label, 'ok' => $ok, 'output' => trim(Artisan::output())];
        }

        return view('integrity.index', compact('checks'));
    }
}
