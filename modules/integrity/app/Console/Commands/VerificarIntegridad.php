<?php

namespace App\Console\Commands;

use App\Support\IntegridadCodigo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class VerificarIntegridad extends Command
{
    protected $signature = 'integridad:verificar';

    protected $description = 'Compara el código instalado con el manifiesto bootstrap/integridad.json';

    public function handle(): int
    {
        $diff = IntegridadCodigo::comparar(base_path());
        if ($diff === null) {
            $this->warn('No hay manifiesto. Genéralo con: php bin/integridad-manifiesto.php');

            return self::SUCCESS;
        }
        [$modificados, $faltantes, $nuevos] = $diff;
        if (!$modificados && !$faltantes && !$nuevos) {
            $this->info('Código íntegro.');

            return self::SUCCESS;
        }
        foreach (['modificado' => $modificados, 'faltante' => $faltantes, 'nuevo' => $nuevos] as $tipo => $lista) {
            foreach ($lista as $f) {
                $this->error("{$tipo}: {$f}");
            }
        }
        Log::critical('[Integridad] El código no coincide con el manifiesto', compact('modificados', 'faltantes', 'nuevos'));

        return self::FAILURE;
    }
}
