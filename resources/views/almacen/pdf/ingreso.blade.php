@extends('almacen.pdf._base')
@section('titulo', 'Acta de recepción de bienes')
@section('documento')<b>{{ $ingreso->correlativo }}</b>{{ $ingreso->fecha->format('d/m/Y') }} · {{ $ingreso->tipo_label }}@endsection
@section('contenido')
<table class="meta">
    <tr><td class="k">Proveedor</td><td><b>{{ $ingreso->proveedor?->nombre ?? '—' }}</b>@if($ingreso->proveedor?->nit) · NIT {{ $ingreso->proveedor->nit }}@endif</td><td class="k">Orden de compra</td><td class="mono">{{ $ingreso->orden_compra ?? '—' }}</td></tr>
    <tr><td class="k">Factura / CCF</td><td class="mono">{{ $ingreso->factura ?? '—' }}</td><td class="k">N.º de acta</td><td class="mono">{{ $ingreso->acta_recepcion ?? '—' }}</td></tr>
    @if($ingreso->observaciones)<tr><td class="k">Observaciones</td><td colspan="3">{{ $ingreso->observaciones }}</td></tr>@endif
</table>
<p style="margin-top:10px">Se hace constar que en esta fecha se recibieron en el almacén institucional los bienes detallados a continuación, en las cantidades y condiciones indicadas:</p>
<table>
    <thead><tr><th>Código</th><th>Artículo</th><th>Específico</th><th>U. medida</th><th class="r">Cantidad</th><th class="r">Costo unitario</th><th class="r">Subtotal</th></tr></thead>
    <tbody>
        @foreach($ingreso->detalles as $d)
            <tr><td class="mono">{{ $d->articulo->codigo }}</td><td>{{ $d->articulo->nombre }}</td><td class="mono">{{ $d->articulo->especifico->codigo }}</td><td>{{ $d->articulo->unidad_medida }}</td>
                <td class="r">{{ number_format((float) $d->cantidad, 2) }}</td><td class="r">${{ number_format((float) $d->costo_unitario, 4) }}</td><td class="r">${{ number_format((float) $d->subtotal, 2) }}</td></tr>
        @endforeach
        <tr class="tot"><td colspan="6" class="r">Total recibido</td><td class="r">${{ number_format((float) $ingreso->total, 2) }}</td></tr>
    </tbody>
</table>
<table class="firmas"><tr>
    <td><div class="linea">Entrega (proveedor)<br><b>{{ $ingreso->proveedor?->contacto ?? ' ' }}</b></div></td>
    <td><div class="linea">Recibe (guardalmacén)<br><b>{{ $ingreso->usuario->name }}</b></div></td>
    <td><div class="linea">Administrador de contrato / orden de compra<br><b> </b></div></td>
</tr></table>
@endsection
