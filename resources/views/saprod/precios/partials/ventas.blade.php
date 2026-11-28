@if($ventas->isEmpty())
    <div class="alert alert-info mb-0">
        <i class="fas fa-info-circle"></i> Sin ventas registradas para este producto.
    </div>
@else
    <div class="table-responsive" style="max-height:55vh; overflow:auto;">
        <table class="table table-sm table-striped align-middle mb-0">
            <thead class="table-light" style="position: sticky; top:0; z-index:2;">
            <tr>
                <th>Fecha</th>
                <th>Documento</th>
                <th>Cliente</th>
                <th class="text-end">Cant.</th>
                <th class="text-end" title="Costo actual de la línea">Costo</th>
                <th class="text-end" title="Precio de venta 1">Precio 1</th>
                <th class="text-end" title="Precio de venta 2">Precio 2</th>
                <th class="text-end" title="Precio de venta 3">Precio 3</th>
                <th class="text-end" title="Margen sobre Precio 1">Margen</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ventas as $v)
                @php
                    $cant     = (float) $v->cantidad;
                    $costo    = (float) $v->costo_actual;
                    $precio1  = (float) $v->precio1;
                    $precio2  = (float) $v->precio2;
                    $precio3  = (float) $v->precio3;
                    $margen   = ($costo > 0 && $precio1 > 0)
                        ? round((($precio1 - $costo) / $costo) * 100, 2)
                        : null;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($v->FechaE)->format('d/m/Y') }}</td>
                    <td><code>{{ $v->TipoFac }}-{{ $v->NumeroD }}</code></td>
                    <td>
                        <span class="text-muted small">{{ $v->codclie }}</span><br>
                        {{ $v->cliente }}
                    </td>
                    <td class="text-end">{{ number_format($cant, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($costo, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($precio1, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($precio2, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($precio3, 2, ',', '.') }}</td>
                    <td class="text-end {{ $margen !== null && $margen < 5 ? 'text-danger fw-bold' : ($margen !== null && $margen > 80 ? 'text-warning fw-bold' : '') }}">
                        {{ $margen !== null ? $margen . '%' : '—' }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
