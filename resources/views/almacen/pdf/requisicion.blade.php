@extends('almacen.pdf._base')
@section('titulo', 'Requisición de materiales')
@section('documento')<b>{{ $r->correlativo }}</b>{{ $r->fecha->format('d/m/Y') }} · {{ \App\Models\Requisicion::ESTADOS[$r->estado][1] ?? $r->estado }}@endsection
@section('contenido')
<table class="meta">
    <tr><td class="k">Unidad solicitante</td><td><b>{{ $r->unidad->codigo }} · {{ $r->unidad->nombre }}</b></td><td class="k">Solicitante</td><td>{{ $r->solicitante->name }}</td></tr>
    <tr><td class="k">Justificación</td><td colspan="3">{{ $r->justificacion }}</td></tr>
    @if($r->motivo_rechazo)<tr><td class="k">Motivo de rechazo</td><td colspan="3">{{ $r->motivo_rechazo }}</td></tr>@endif
</table>
<table>
    <thead><tr><th>Código</th><th>Artículo</th><th>U. medida</th><th class="r">Solicitada</th><th class="r">Aprobada</th><th class="r">Despachada</th><th class="r">Costo unit.</th><th class="r">Subtotal</th></tr></thead>
    <tbody>
        @foreach($r->detalles as $d)
            <tr>
                <td class="mono">{{ $d->articulo->codigo }}</td><td>{{ $d->articulo->nombre }}</td><td>{{ $d->articulo->unidad_medida }}</td>
                <td class="r">{{ number_format((float) $d->cantidad_solicitada, 2) }}</td>
                <td class="r">{{ $d->cantidad_aprobada !== null ? number_format((float) $d->cantidad_aprobada, 2) : '' }}</td>
                <td class="r">{{ $d->cantidad_despachada !== null ? number_format((float) $d->cantidad_despachada, 2) : '' }}</td>
                <td class="r">{{ $d->costo_unitario !== null ? '$' . number_format((float) $d->costo_unitario, 4) : '' }}</td>
                <td class="r">{{ $d->subtotal !== null ? '$' . number_format((float) $d->subtotal, 2) : '' }}</td>
            </tr>
        @endforeach
        <tr class="tot"><td colspan="7" class="r">Total despachado</td><td class="r">${{ number_format((float) $r->total, 2) }}</td></tr>
    </tbody>
</table>
<table class="firmas"><tr>
    <td><div class="linea">Solicitado por<br><b>{{ $r->solicitante->name }}</b></div></td>
    <td><div class="linea">Autorizado por (jefatura)<br><b>{{ $r->aprobador?->name ?? ' ' }}</b>@if($r->aprobado_at)<br>{{ $r->aprobado_at->format('d/m/Y H:i') }}@endif</div></td>
    <td><div class="linea">Despachado por (guardalmacén)<br><b>{{ $r->despachador?->name ?? ' ' }}</b>@if($r->despachado_at)<br>{{ $r->despachado_at->format('d/m/Y H:i') }}@endif</div></td>
    <td><div class="linea">Recibido por<br><b>{{ $r->recibido_por ?? ' ' }}</b></div></td>
</tr></table>
@endsection
