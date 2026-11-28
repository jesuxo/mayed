@if($ventas->isEmpty())
    <div class="alert alert-info mb-0">
        <i class="fas fa-info-circle"></i> Sin ventas registradas en los últimos 12 meses.
    </div>
@else
    <div class="table-responsive">
        <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
            <tr>
                <th>Fecha</th>
                <th>Documento</th>
                <th>Cliente</th>
                <th class="text-end">Cantidad</th>
                <th class="text-end">Precio</th>
                <th class="text-end">Costo</th>
                <th class="text-end">Margen</th>
            </tr>
            </thead>
            <tbody>
            @foreach($ventas as $v)
                @php
                    $cant    = (float) $v->cantidad;
                    $precio  = (float) $v->precio;
                    $costo   = (float) $v->costo;
                    $margen  = $costo > 0 ? round((($precio - $costo) / $costo) * 100, 2) : null;
                @endphp
                <tr>
                    <td>{{ \Carbon\Carbon::parse($v->FechaE)->format('d/m/Y') }}</td>
                    <td><code>{{ $v->TipoFac }}-{{ $v->NumeroD }}</code></td>
                    <td>
                        <span class="text-muted small">{{ $v->codclie }}</span><br>
                        {{ $v->cliente }}
                    </td>
                    <td class="text-end">{{ number_format($cant, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($precio, 2, ',', '.') }}</td>
                    <td class="text-end">{{ number_format($costo, 2, ',', '.') }}</td>
                    <td class="text-end {{ $margen !== null && $margen < 5 ? 'text-danger fw-bold' : '' }}">
                        {{ $margen !== null ? $margen . '%' : '—' }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
