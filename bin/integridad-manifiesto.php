<?php
// Regenera bootstrap/integridad.json sin arrancar Laravel. Ejecutar antes de cada commit que toque código.
require __DIR__ . '/../modules/integrity/app/Support/IntegridadCodigo.php';
$h = App\Support\IntegridadCodigo::generar(dirname(__DIR__));
echo 'Manifiesto de integridad: ' . count($h) . " archivos\n";
