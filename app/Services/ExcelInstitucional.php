<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Hoja Excel con el estilo del kit: cabecera Deep Slate #0F172A, línea azul de acento y auto-ancho.
 * $columnas = ['Título' => 'texto|numero|moneda'].
 */
class ExcelInstitucional
{
    public static function descargar(string $titulo, string $subtitulo, array $columnas, iterable $filas, string $archivo, array $totales = []): StreamedResponse
    {
        $libro = new Spreadsheet();
        $hoja = $libro->getActiveSheet();
        $hoja->setTitle(mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '', $titulo), 0, 31));
        $n = count($columnas);
        $ultima = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($n);

        $hoja->setCellValue('A1', config('institutional.organization') . ' — ' . config('institutional.name'));
        $hoja->setCellValue('A2', $titulo);
        $hoja->setCellValue('A3', $subtitulo . ' · Generado el ' . now()->format('d/m/Y H:i') . ' por ' . (auth()->user()->name ?? 'Sistema'));
        foreach ([1, 2, 3] as $f) {
            $hoja->mergeCells("A{$f}:{$ultima}{$f}");
        }
        $hoja->getStyle('A1:' . $ultima . '3')->applyFromArray([
            'font' => ['color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F172A']],
        ]);
        $hoja->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $hoja->getStyle("A3:{$ultima}3")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THICK)->getColor()->setRGB('1E3A5F');

        $i = 1;
        foreach (array_keys($columnas) as $col) {
            $hoja->setCellValue([$i++, 5], $col);
        }
        $hoja->getStyle("A5:{$ultima}5")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F2744']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $fila = 6;
        foreach ($filas as $datos) {
            $i = 1;
            foreach (array_values($datos) as $valor) {
                $hoja->setCellValue([$i++, $fila], $valor);
            }
            $fila++;
        }
        if ($totales) {
            $i = 1;
            foreach (array_values($totales) as $valor) {
                $hoja->setCellValue([$i++, $fila], $valor);
            }
            $hoja->getStyle("A{$fila}:{$ultima}{$fila}")->getFont()->setBold(true);
            $hoja->getStyle("A{$fila}:{$ultima}{$fila}")->getBorders()->getTop()->setBorderStyle(Border::BORDER_MEDIUM);
            $fila++;
        }

        $i = 1;
        foreach ($columnas as $tipo) {
            $letra = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i++);
            $formato = ['numero' => '#,##0.00', 'moneda' => '"$"#,##0.00', 'costo' => '"$"#,##0.0000'][$tipo] ?? null;
            if ($formato && $fila > 6) {
                $hoja->getStyle("{$letra}6:{$letra}" . ($fila - 1))->getNumberFormat()->setFormatCode($formato);
            }
            $hoja->getColumnDimension($letra)->setAutoSize(true);
        }
        $hoja->freezePane('A6');

        return response()->streamDownload(function () use ($libro) {
            (new Xlsx($libro))->save('php://output');
        }, $archivo . '_' . now()->format('Ymd_His') . '.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }
}
