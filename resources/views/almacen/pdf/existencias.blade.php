@extends('almacen.pdf._base')
@section('titulo', 'Existencias valoradas')
@section('documento')<b>Al {{ now()->format('d/m/Y') }}</b>Costo promedio ponderado@endsection
@section('contenido')
<table>
    <thead><tr><th>Código</th><th>Artículo</th><th>U. medida</th><th>Ubicación</th><th class="r">Existencia</th><th class="r">Costo prom.</th><th class="r">Valor</th></tr></thead>
    <tbody>
        @foreach($grupos as $especifico => $articulos)
            <tr class="grupo"><td colspan="6">{{ $especifico }}</td><td class="r">${{ number_format($articulos->sum('valor'), 2) }}</td></tr>
            @foreach($articulos as $a)
                <tr><td class="mono">{{ $a->codigo }}</td><td>{{ $a->nombre }}</td><td>{{ $a->unidad_medida }}</td><td>{{ $a->ubicacion }}</td>
                    <td class="r">{{ number_format((float) $a->existencia, 2) }}</td><td class="r">${{ number_format((float) $a->costo_promedio, 4) }}</td><td class="r">${{ number_format($a->valor, 2) }}</td></tr>
            @endforeach
        @endforeach
        <tr class="tot"><td colspan="6" class="r">Total del inventario</td><td class="r">${{ number_format($grupos->flatten()->sum('valor'), 2) }}</td></tr>
    </tbody>
</table>
<table class="firmas"><tr>
    <td><div class="linea">Elaborado por (guardalmacén)</div></td>
    <td><div class="linea">Revisado por (jefatura administrativa)</div></td>
    <td><div class="linea">Recibido por (contabilidad institucional)</div></td>
</tr></table>
@endsection
