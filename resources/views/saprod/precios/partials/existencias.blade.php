@if($existencias->isEmpty())
    <div class="alert alert-info mb-0">
        <i class="fas fa-info-circle"></i> No hay existencias registradas para este producto en el comercial actual.
    </div>
@else
    <div class="table-responsive">
        <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
            <tr>
                <th>Sucursal</th>
                <th>Depósito</th>
                <th class="text-end">Existencia</th>
                <th class="text-end">Costo</th>
                <th class="text-end">Precio</th>
                <th class="text-end">Valor inventario</th>
            </tr>
            </thead>
            <tbody>
            @php $totalExis = 0; $totalVal = 0; @endphp
            @foreach($existencias as $e)
                @php
                    $precio    = (float) ($producto->preciodpro ?? 0);
                    $costo     = (float) ($producto->costod  ?? 0);
                    $cantidad  = (float) $e->existen;
                    $valor     = $cantidad * a$precio;
                    $totalExis += $cantidad;
                    $totalVal  += $valor;
                @endphp
                <tr>
                    <td>{{ optional($e->sucursal)->descrip ?? $e->fk_sucursal }}</td>
                    <td>{{ optional($e->deposito)->descrip ?? $e->codubic }}</td>
                    <td class="text-end">{{ number_format($cantidad, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($precio, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($costo, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($valor, 2, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
            <tr>
                <td colspan="2" class="text-end">Totales</td>
                <td class="text-end">{{ number_format($totalExis, 2, ',', '.') }}</td>
                <td></td>
                <td></td>
                <td class="text-end">{{ number_format($totalVal, 2, ',', '.') }}</td>
            </tr>
            </tfoot>
        </table>
    </div>
@endif
