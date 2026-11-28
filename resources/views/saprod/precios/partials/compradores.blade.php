@if($compradores->isEmpty())
    <div class="alert alert-info mb-0">
        <i class="fas fa-info-circle"></i> Sin compradores registrados para este producto.
    </div>
@else
    <div class="table-responsive" style="max-height:55vh; overflow:auto;">
        <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light" style="position: sticky; top:0; z-index:2;">
            <tr>
                <th style="width:130px;">Código</th>
                <th>Cliente</th>
                <th class="text-end" style="width:90px;"  title="Cantidad de facturas distintas">Facturas</th>
                <th class="text-end" style="width:110px;" title="Unidades totales compradas">Unidades</th>
                <th class="text-end" style="width:130px;" title="Precio de venta 1 promedio que pagó este cliente (saitemfac.Costod)">Precio prom.</th>
                <th class="text-end" style="width:130px;" title="Costo promedio histórico de las líneas que compró (saitemfac.Preciod)">Costo prom.</th>
                <th style="width:120px;">Última compra</th>
            </tr>
            </thead>
            <tbody>
            @foreach($compradores as $c)
                @php
                    $precio = (float) ($c->precio_promedio_cobrado ?? 0);
                    $costo  = (float) ($c->costo_promedio_venta ?? 0);
                    $margen = ($costo > 0 && $precio > 0)
                        ? round((($precio - $costo) / $costo) * 100, 2)
                        : null;
                @endphp
                <tr>
                    <td><code>{{ $c->codclie }}</code></td>
                    <td>{{ $c->cliente }}</td>
                    <td class="text-end">{{ (int) $c->num_facturas }}</td>
                    <td class="text-end">{{ number_format((float) $c->unidades, 2, ',', '.') }}</td>
                    <td class="text-end fw-semibold">{{ number_format($precio, 2, ',', '.') }}</td>
                    <td class="text-end text-muted">{{ number_format($costo, 2, ',', '.') }}</td>
                    <td>
                        {{ $c->ultima_compra
                            ? \Carbon\Carbon::parse($c->ultima_compra)->format('d/m/Y')
                            : '—' }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    {{-- Resumen al pie --}}
    @php
        $totalClientes = $compradores->count();
        $totalUnidades = $compradores->sum('unidades');
        $totalFacturas = $compradores->sum('num_facturas');
    @endphp
    <div class="d-flex justify-content-end gap-3 mt-2 small text-muted">
        <span><strong>{{ $totalClientes }}</strong> clientes</span>
        <span><strong>{{ number_format((float) $totalFacturas, 0, ',', '.') }}</strong> facturas</span>
        <span><strong>{{ number_format((float) $totalUnidades, 2, ',', '.') }}</strong> unidades</span>
    </div>
@endif
