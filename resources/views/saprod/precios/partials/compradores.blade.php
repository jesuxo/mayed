<thead class="table-light">
<tr>
    <th>Código</th>
    <th>Cliente</th>
    <th class="text-end">Facturas</th>
    <th class="text-end">Unidades</th>
    <th class="text-end" title="Precio de venta 1 promedio que pagó este cliente">Precio prom.</th>
    <th class="text-end" title="Costo promedio histórico de las líneas que compró">Costo prom.</th>
    <th>Última compra</th>
</tr>
</thead>
<tbody>
@foreach($compradores as $c)
    <tr>
        <td><code>{{ $c->codclie }}</code></td>
        <td>{{ $c->cliente }}</td>
        <td class="text-end">{{ (int) $c->num_facturas }}</td>
        <td class="text-end">{{ number_format((float) $c->unidades, 2, ',', '.') }}</td>
        <td class="text-end">{{ number_format((float) $c->precio_promedio_cobrado, 2, ',', '.') }}</td>
        <td class="text-end text-muted">{{ number_format((float) $c->costo_promedio_venta, 2, ',', '.') }}</td>
        <td>{{ $c->ultima_compra ? \Carbon\Carbon::parse($c->ultima_compra)->format('d/m/Y') : '—' }}</td>
    </tr>
@endforeach
</tbody>
