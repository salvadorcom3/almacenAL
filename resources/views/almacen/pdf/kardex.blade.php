@extends('almacen.pdf._base')
@section('titulo', 'Tarjeta de kardex')
@section('documento')<b>{{ $articulo->codigo }}</b>{{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}@endsection
@section('contenido')
<table class="meta">
    <tr><td class="k">Artículo</td><td><b>{{ $articulo->nombre }}</b></td><td class="k">Unidad de medida</td><td>{{ $articulo->unidad_medida }}</td></tr>
    <tr><td class="k">Específico</td><td>{{ $articulo->especifico->etiqueta }}</td><td class="k">Método de valuación</td><td>Costo promedio ponderado</td></tr>
</table>
<table>
    <thead><tr><th>Fecha</th><th>Documento</th><th>Unidad / origen</th><th class="r">Entrada</th><th class="r">Salida</th><th class="r">Costo unit.</th><th class="r">Total</th><th class="r">Saldo</th><th class="r">Costo prom.</th><th class="r">Saldo valor</th></tr></thead>
    <tbody>
        @forelse($movimientos as $m)
            <tr><td>{{ $m->fecha->format('d/m/Y') }}</td><td class="mono">{{ $m->documento }}</td><td>{{ $m->unidad?->nombre ?? ucfirst($m->origen) }}</td>
                <td class="r">{{ $m->tipo === 'entrada' ? number_format((float) $m->cantidad, 2) : '' }}</td><td class="r">{{ $m->tipo === 'salida' ? number_format((float) $m->cantidad, 2) : '' }}</td>
                <td class="r">${{ number_format((float) $m->costo_unitario, 4) }}</td><td class="r">${{ number_format((float) $m->total, 2) }}</td>
                <td class="r"><b>{{ number_format((float) $m->saldo_cantidad, 2) }}</b></td><td class="r">${{ number_format((float) $m->saldo_costo, 4) }}</td><td class="r"><b>${{ number_format((float) $m->saldo_valor, 2) }}</b></td></tr>
        @empty
            <tr><td colspan="10" class="c">Sin movimientos en el período.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
