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
                <th class="text-end" title="Costo promedio del producto al momento de la venta (saitemfac.Preciod)">Costo prom.</th>
                <th class="text-end" title="Precio que se cobró en esta línea (saitemfac.Costod)">Precio cobrado</th>
                <th class="text-end" title="Margen real de esta venta">Margen</th>
                <th class="text-end" title="Utilidad bruta de esta línea = cantidad × (precio cobrado − costo)">Utilidad</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ventas as $v)
                @php
                    $cant     = (float) $v->cantidad;
                    $costo    = (float) $v->costo_promedio_venta;   // saitemfac.Preciod
                    $precio   = (float) $v->precio_cobrado;          // saitemfac.Costod
                    $precio2  = (float) $v->precio2;
                    $precio3  = (float) $v->precio3;

                    $margen   = ($costo > 0 && $precio > 0)
                        ? round((($precio - $costo) / $costo) * 100, 2)
                        : null;

                    $utilidad = ($precio > 0 && $costo > 0)
                        ? round($cant * ($precio - $costo), 2)
                        : null;

                    $margenClass = $margen === null
                        ? 'text-muted'
                        : ($margen < 5   ? 'text-danger fw-bold'
                        : ($margen > 80  ? 'text-warning fw-bold'
                        : 'text-success'));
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
                    <td class="text-end fw-semibold">{{ number_format($precio, 2, ',', '.') }}</td>
                    <td class="text-end {{ $margenClass }}">
                        {{ $margen !== null ? $margen . '%' : '—' }}
                    </td>
                    <td class="text-end {{ $utilidad !== null && $utilidad < 0 ? 'text-danger fw-bold' : '' }}">
                        {{ $utilidad !== null ? number_format($utilidad, 2, ',', '.') : '—' }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
