@extends('layouts.master')
@section('title')
    Analisis de precios
@endsection
@section('css')
    <style>
        .editable {
            padding: 2px 6px;
            border-radius: 4px;
            min-height: 1.5em;
            outline: none;
            transition: background-color .15s;
            cursor: text;
        }
        .editable:hover  { background: #f1f5f9; }
        .editable:focus  { background: #fff; box-shadow: 0 0 0 2px #0d6efd inset; }
        .editable.editando { background: #fff; box-shadow: 0 0 0 2px #0d6efd inset; }
        #tablaPrecios tbody tr:hover { background: #f8fafc; }
        #tablaPrecios .table-danger  { background: #f8d7da55 !important; }
        #tablaPrecios .table-warning { background: #fff3cd55 !important; }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-3">

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h4 class="mb-0">
                        <i class="fas fa-tags text-primary"></i>
                        Análisis y Ajuste de Precios
                    </h4>
                    <small class="text-muted">Busca, compara y ajusta precios de productos similares</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-secondary" id="totalResultados">0 productos</span>
                    <span class="badge bg-info text-dark" id="contadorAlertas" title="Productos con margen fuera de rango o sin costo">0 alertas</span>
                </div>
            </div>

            <div class="card-body">

                {{-- FILTROS --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input id="q" type="text" class="form-control"
                                   placeholder="Buscar codprod, descrip, refere, marca, descrip2, descrip3...">
                            <button class="btn btn-outline-secondary" type="button" id="btnLimpiar" title="Limpiar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="codinst" class="form-select">
                            <option value="">Todas las instancias</option>
                            @foreach($instancias as $i)
                                <option value="{{ $i->codinst }}">{!! $i->label !!}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="marca" class="form-select">
                            <option value="">Todas las marcas</option>
                            @foreach($marcas as $m)
                                <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <select id="activo" class="form-select" title="Estado">
                            <option value="">Todos</option>
                            <option value="1">Activos</option>
                            <option value="0">Inactivos</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="orden" class="form-select" title="Ordenar por">
                            <option value="updated_at">Últimos actualizados</option>
                            <option value="preciod">Precio (mayor)</option>
                            <option value="costod">Costo (mayor)</option>
                            <option value="descrip">Descripción A-Z</option>
                            <option value="codprod">Código A-Z</option>
                        </select>
                    </div>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-md-3">
                        <select id="filtro_alerta" class="form-select form-select-sm">
                            <option value="">Sin filtro de alerta</option>
                            <option value="margen_bajo">Solo margen bajo (&lt;5%)</option>
                            <option value="margen_alto">Solo margen alto (&gt;80%)</option>
                            <option value="sin_costo">Solo sin costo</option>
                            <option value="sin_precio">Solo sin precio de venta</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="limit" class="form-select form-select-sm">
                            <option value="25">25 resultados</option>
                            <option value="50" selected>50 resultados</option>
                            <option value="100">100 resultados</option>
                            <option value="200">200 resultados</option>
                        </select>
                    </div>
                </div>

                {{-- TABLA --}}
                <div class="table-responsive" style="max-height:65vh; overflow:auto;">
                    <table class="table table-sm table-hover align-middle mb-0" id="tablaPrecios">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 2;">
                        <tr>
                            <th style="width:110px;">Código</th>
                            <th style="min-width:260px;">Descripción</th>
                            <th style="width:110px;">Marca</th>
                            <th style="width:110px;" class="text-end" title="Costo actual (preciod)">Costo Act.</th>
                            <th style="width:110px;" class="text-end" title="Costo promedio (preciodpro)">Costo Prom.</th>
                            <th style="width:110px;" class="text-end" title="Precio venta 1 (costod)">Precio 1</th>
                            <th style="width:110px;" class="text-end" title="Precio venta 2 (costod2)">Precio 2</th>
                            <th style="width:110px;" class="text-end" title="Precio venta 3 (costod3)">Precio 3</th>
                            <th style="width:90px;"  class="text-end">Margen</th>
                            <th style="width:80px;"  class="text-end">Exist.</th>
                            <th style="width:110px;">Últ. venta</th>
                            <th style="width:100px;" class="text-end">Comprad.</th>
                            <th style="width:70px;"  class="text-center">Activo</th>
                            <th style="width:90px;"></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="13" class="text-center text-muted py-4">
                                Escribe o ajusta filtros para comenzar la búsqueda…
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL CONTEXTO PRODUCTO --}}
    <div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <div>
                        <h5 class="modal-title mb-0" id="modalTitulo">Producto</h5>
                        <small class="text-muted" id="modalSubtitulo"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <ul class="nav nav-tabs" id="tabsProducto" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-tab="existencias" type="button">
                                <i class="fas fa-warehouse"></i> Existencias
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-tab="ventas" type="button">
                                <i class="fas fa-receipt"></i> Últimas ventas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-tab="compradores" type="button">
                                <i class="fas fa-users"></i> Compradores
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content pt-3" id="tabsProductoContent">
                        <div class="text-center text-muted py-5">Cargando…</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TOAST DE FEEDBACK --}}
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
        <div id="toastFeedback" class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toastFeedbackMsg">Guardado</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            'use strict';

            // ============================================================
            // CONFIG
            // ============================================================
            const ROUTES = {
                buscar:       "{{ route('saprod.precios.buscar') }}",
                update:       "{{ route('saprod.precios.update') }}",
                toggleActivo: "{{ route('saprod.precios.toggle-activo') }}",
                base:         "{{ url('saprod/precios') }}",
            };
            const CSRF = "{{ csrf_token() }}";

            const el = {
                q:            document.getElementById('q'),
                codinst:      document.getElementById('codinst'),
                marca:        document.getElementById('marca'),
                activo:       document.getElementById('activo'),
                orden:        document.getElementById('orden'),
                limit:        document.getElementById('limit'),
                filtroAlerta: document.getElementById('filtro_alerta'),
                btnLimpiar:   document.getElementById('btnLimpiar'),
                tablaBody:    document.querySelector('#tablaPrecios tbody'),
                totalRes:     document.getElementById('totalResultados'),
                alertas:      document.getElementById('contadorAlertas'),
                modalEl:      document.getElementById('modalProducto'),
                modalTitulo:  document.getElementById('modalTitulo'),
                modalSub:     document.getElementById('modalSubtitulo'),
                tabsContent:  document.getElementById('tabsProductoContent'),
                toastEl:      document.getElementById('toastFeedback'),
                toastMsg:     document.getElementById('toastFeedbackMsg'),
            };

            // Estado
            let modal              = null;
            let toast              = null;
            let productosCache     = {};   // id -> producto (mutable para edición)
            let productosOriginales = [];  // array tal cual llegó del server (para filtros en cliente)
            let ultimoProducto     = null;
            let tabActiva          = 'existencias';
            let debounceTimer      = null;
            let abortBuscar        = null;
            let abortTab           = null;
            let ultimaBusquedaId   = 0;
            let guardando          = false;

            // ============================================================
            // UTILIDADES
            // ============================================================
            const fmtMoney = (v) => {
                const n = parseFloat(v ?? 0) || 0;
                return n.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            };
            const fmtDate = (s) => {
                if (!s) return '—';
                const d = new Date(String(s).replace(' ', 'T'));
                if (isNaN(d)) return s;
                return d.toLocaleDateString('es-VE');
            };
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
                '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
            }[c]));

            function showToast(msg, type = 'success') {
                if (!toast) toast = new bootstrap.Toast(el.toastEl, { delay: 1800 });
                el.toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning');
                el.toastEl.classList.add('text-bg-' + type);
                el.toastMsg.textContent = msg;
                toast.show();
            }

            function debounce(fn, ms) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fn, ms);
            }

            // ============================================================
            // BÚSQUEDA
            // ============================================================
            async function buscar() {
                if (abortBuscar) abortBuscar.abort();
                abortBuscar = new AbortController();
                const searchId = ++ultimaBusquedaId;

                el.totalRes.textContent = 'Buscando…';
                el.tablaBody.innerHTML = '<tr><td colspan="13" class="text-center py-4"><span class="spinner-border spinner-border-sm"></span> Buscando…</td></tr>';

                const params = new URLSearchParams({
                    q:       el.q.value.trim(),
                    codinst: el.codinst.value,
                    marca:   el.marca.value,
                    activo:  el.activo.value,
                    orden:   el.orden.value,
                    limit:   el.limit.value,
                });

                try {
                    const res  = await fetch(ROUTES.buscar, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                        body: params.toString(),
                        signal: abortBuscar.signal,
                    });

                    // 🔥 Descarta respuestas viejas (si llegó otra búsqueda más nueva)
                    if (searchId !== ultimaBusquedaId) return;

                    const data = await res.json();
                    productosOriginales = data.data || [];
                    renderTabla(productosOriginales);
                } catch (e) {
                    if (e.name === 'AbortError') return;
                    console.error(e);
                    el.tablaBody.innerHTML = '<tr><td colspan="13" class="text-center text-danger py-4">Error al buscar</td></tr>';
                    el.totalRes.textContent = 'Error';
                }
            }

            // ============================================================
            // RENDER TABLA
            // ============================================================
            function renderTabla(productos) {
                productosCache = {};
                const alertaFiltro = el.filtroAlerta.value;

                // Contar alertas sobre el array COMPLETO (no el filtrado)
                let alertas = 0;
                productos.forEach((p) => {
                    productosCache[p.id] = p;
                    if (p.alerta) alertas++;
                });

                el.alertas.textContent = alertas + ' alertas';

                // Filtrar en cliente por alerta
                const visibles = alertaFiltro
                    ? productos.filter((p) => p.alerta === alertaFiltro)
                    : productos;

                el.totalRes.textContent = alertaFiltro && visibles.length !== productos.length
                    ? `${visibles.length} de ${productos.length} productos`
                    : `${productos.length} productos`;

                if (!visibles.length) {
                    el.tablaBody.innerHTML = '<tr><td colspan="13" class="text-center text-muted py-4">Sin resultados</td></tr>';
                    return;
                }

                const rows = visibles.map((p) => {
                    const margenClass = p.margen === null ? 'text-muted'
                        : p.margen < 5  ? 'text-danger fw-bold'
                            : p.margen > 80 ? 'text-warning fw-bold'
                                : 'text-success';

                    const rowClass = p.alerta === 'sin_costo'   ? 'table-danger'
                        : p.alerta === 'margen_bajo' ? 'table-warning'
                            : '';
                    const rowClassActivo = p.activo == 0 ? 'opacity-50' : '';

                    return `
                        <tr data-id="${p.id}" class="${rowClass} ${rowClassActivo}">
                          <td><code>${esc(p.codprod)}</code></td>
                          <td>
                            <div contenteditable="true" class="editable" data-campo="descrip" data-id="${p.id}"
                                 data-original="${esc(p.descrip)}" title="Click para editar">${esc(p.descrip)}</div>
                          </td>
                          <td>
                            <div contenteditable="true" class="editable" data-campo="marca" data-id="${p.id}"
                                 data-original="${esc(p.marca)}" title="Click para editar">${esc(p.marca || '')}</div>
                          </td>
                          <td class="text-end">
                            <div contenteditable="true" class="editable text-end" data-campo="preciod" data-id="${p.id}"
                                 data-original="${p.preciod}" data-tipo="number">${fmtMoney(p.preciod)}</div>
                          </td>
                          <td class="text-end">
                            <div contenteditable="true" class="editable text-end" data-campo="costod" data-id="${p.id}"
                                 data-original="${p.costod}" data-tipo="number">${fmtMoney(p.costod)}</div>
                          </td>
                          <td class="text-end">
                            <div contenteditable="true" class="editable text-end" data-campo="costod2" data-id="${p.id}"
                                 data-original="${p.costod2}" data-tipo="number">${fmtMoney(p.costod2)}</div>
                          </td>
                          <td class="text-end">
                            <div contenteditable="true" class="editable text-end" data-campo="costod3" data-id="${p.id}"
                                 data-original="${p.costod3}" data-tipo="number">${fmtMoney(p.costod3)}</div>
                          </td>
                          <td class="text-end ${margenClass}" data-margen-id="${p.id}">${p.margen !== null ? p.margen + '%' : '—'}</td>
                          <td class="text-end">${fmtMoney(p.existencia_total)}</td>
                          <td>${p.ultima_venta ? fmtDate(p.ultima_venta) : '<span class="text-muted">Nunca</span>'}</td>
                          <td class="text-end">
                            <span class="badge bg-${p.compradores > 0 ? 'primary' : 'secondary'}">${p.compradores}</span>
                          </td>
                          <td class="text-center">
                            <div class="form-check form-switch d-inline-block">
                              <input class="form-check-input chk-activo" type="checkbox" data-id="${p.id}" ${p.activo == 1 ? 'checked' : ''}>
                            </div>
                          </td>
                          <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-ver" data-id="${p.id}" title="Ver detalle">
                              <i class="fas fa-eye"></i>
                            </button>
                          </td>
                        </tr>
                    `;
                });

                el.tablaBody.innerHTML = rows.join('');
                bindEditables();
                bindToggles();
                bindVer();
            }

            // ============================================================
            // EDICIÓN INLINE
            // ============================================================
            function bindEditables() {
                el.tablaBody.querySelectorAll('.editable').forEach((cell) => {
                    // Bloquear pegado de HTML
                    cell.addEventListener('paste', (e) => {
                        e.preventDefault();
                        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
                        document.execCommand('insertText', false, text);
                    });

                    cell.addEventListener('focus', () => {
                        if (cell.dataset.tipo === 'number') {
                            cell.textContent = cell.dataset.original;
                        }
                        document.execCommand('selectAll', false, null);
                        cell.classList.add('editando');
                    });

                    cell.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') { e.preventDefault(); cell.blur(); }
                        if (e.key === 'Escape') {
                            cell.textContent = cell.dataset.tipo === 'number'
                                ? fmtMoney(cell.dataset.original)
                                : cell.dataset.original;
                            cell.blur();
                        }
                    });

                    cell.addEventListener('blur', async () => {
                        cell.classList.remove('editando');
                        if (guardando) return;

                        const original = String(cell.dataset.original ?? '');
                        let nuevo      = (cell.textContent || '').trim();

                        if (cell.dataset.tipo === 'number') {
                            nuevo = nuevo.replace(/\s/g, '').replace(',', '.');
                            if (nuevo === '' || isNaN(parseFloat(nuevo))) {
                                cell.textContent = fmtMoney(original);
                                return;
                            }
                            if (parseFloat(nuevo) === parseFloat(original)) {
                                cell.textContent = fmtMoney(original);
                                return;
                            }
                        }

                        if (nuevo === original) {
                            // No cambió: re-formatear si es número
                            if (cell.dataset.tipo === 'number') cell.textContent = fmtMoney(original);
                            return;
                        }

                        await guardarCampo(cell.dataset.id, cell.dataset.campo, nuevo, cell);
                    });
                });
            }

            async function guardarCampo(id, campo, valor, cell) {
                guardando = true;
                if (cell) cell.style.pointerEvents = 'none';

                try {
                    const body = new URLSearchParams({ id, campo, valor });
                    const res  = await fetch(ROUTES.update, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                        body: body.toString(),
                    });
                    const data = await res.json();

                    if (!res.ok || data.error) {
                        showToast(data.error || 'Error al guardar', 'danger');
                        if (cell) {
                            cell.textContent = (campo === 'preciod' || campo.startsWith('costod'))
                                ? fmtMoney(cell.dataset.original)
                                : cell.dataset.original;
                        }
                        return;
                    }

                    if (cell) {
                        cell.dataset.original = data.valor;
                        cell.textContent = (campo === 'preciod' || campo.startsWith('costod'))
                            ? fmtMoney(data.valor)
                            : data.valor;
                    }

                    // 🔥 BUGFIX: sincronizar cache y array original
                    if (productosCache[id]) {
                        productosCache[id][campo] = data.valor;
                    }
                    const enOriginal = productosOriginales.find((x) => String(x.id) === String(id));
                    if (enOriginal) enOriginal[campo] = data.valor;

                    // Recalcular margen si cambió costo (preciod/preciodpro) o precio (costod)
                    if (['preciod','preciodpro','costod','costod2','costod3'].includes(campo)) {
                        if (productosCache[id]) productosCache[id][campo] = data.valor;
                        const enOriginal = productosOriginales.find(x => String(x.id) === String(id));
                        if (enOriginal) enOriginal[campo] = data.valor;

                        actualizarMargen(id);
                        recalcularAlertas();
                    }

                    // Re-render si cambia algo que afecta alerta (costo a 0, etc.)
                    if (campo === 'preciod' || campo === 'costod') {
                        recalcularAlertas();
                    }

                    showToast('Guardado ✓', 'success');
                } catch (e) {
                    console.error(e);
                    showToast('Error de red', 'danger');
                    if (cell) {
                        cell.textContent = (campo === 'preciod' || campo.startsWith('costod'))
                            ? fmtMoney(cell.dataset.original)
                            : cell.dataset.original;
                    }
                } finally {
                    guardando = false;
                    if (cell) cell.style.pointerEvents = '';
                }
            }

            function actualizarMargen(id) {
                const p = productosCache[id];
                if (!p) return;

                // preciod = costo actual | preciodpro = costo promedio
                // costod  = precio venta 1
                const costoActual   = parseFloat(p.preciod)    || 0;
                const costoPromedio = parseFloat(p.preciodpro) || 0;
                const costo         = costoPromedio > 0 ? costoPromedio : costoActual;
                const precio1       = parseFloat(p.costod)     || 0;

                p.margen = (costo > 0 && precio1 > 0)
                    ? Math.round(((precio1 - costo) / costo) * 100 * 100) / 100
                    : null;

                const td = el.tablaBody.querySelector(`[data-margen-id="${id}"]`);
                if (!td) return;
                td.textContent = p.margen !== null ? p.margen + '%' : '—';
                td.className = 'text-end ' + (p.margen === null ? 'text-muted'
                    : p.margen < 5  ? 'text-danger fw-bold'
                        : p.margen > 80 ? 'text-warning fw-bold'
                            : 'text-success');
            }

            // Recalcular alerta del producto afectado y actualizar contador
            function recalcularAlertas() {
                let alertas = 0;
                productosOriginales.forEach((p) => {
                    const costoActual   = parseFloat(p.preciod)    || 0;
                    const costoPromedio = parseFloat(p.preciodpro) || 0;
                    const costo         = costoPromedio > 0 ? costoPromedio : costoActual;
                    const precio1       = parseFloat(p.costod)     || 0;

                    p.margen = (costo > 0 && precio1 > 0)
                        ? Math.round(((precio1 - costo) / costo) * 100 * 100) / 100
                        : null;

                    let alerta = null;
                    if (p.margen !== null && (p.margen < 5 || p.margen > 80)) {
                        alerta = p.margen < 5 ? 'margen_bajo' : 'margen_alto';
                    }
                    if (costo <= 0 && (p.existencia_total || 0) > 0) {
                        alerta = alerta || 'sin_costo';
                    }
                    if (precio1 <= 0 && (p.existencia_total || 0) > 0 && alerta === null) {
                        alerta = 'sin_precio';
                    }
                    p.alerta = alerta;
                    if (alerta) alertas++;
                });
                el.alertas.textContent = alertas + ' alertas';
            }

            // ============================================================
            // TOGGLE ACTIVO
            // ============================================================
            function bindToggles() {
                el.tablaBody.querySelectorAll('.chk-activo').forEach((chk) => {
                    chk.addEventListener('change', async () => {
                        try {
                            const body = new URLSearchParams({ id: chk.dataset.id });
                            const res  = await fetch(ROUTES.toggleActivo, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                    'X-CSRF-TOKEN': CSRF,
                                    'Accept': 'application/json',
                                },
                                body: body.toString(),
                            });
                            const data = await res.json();
                            if (data.ok) {
                                const p = productosCache[chk.dataset.id];
                                if (p) p.activo = data.activo;
                                const enOriginal = productosOriginales.find((x) => String(x.id) === String(chk.dataset.id));
                                if (enOriginal) enOriginal.activo = data.activo;

                                chk.closest('tr').classList.toggle('opacity-50', data.activo == 0);
                                showToast(data.activo ? 'Producto activado' : 'Producto desactivado', 'success');
                            }
                        } catch (e) {
                            showToast('Error al cambiar estado', 'danger');
                            chk.checked = !chk.checked; // revertir UI
                        }
                    });
                });
            }

            // ============================================================
            // MODAL DETALLE
            // ============================================================
            function bindVer() {
                el.tablaBody.querySelectorAll('.btn-ver').forEach((btn) => {
                    btn.addEventListener('click', () => abrirModal(btn.dataset.id));
                });
            }

            function abrirModal(id) {
                const p = productosCache[id];
                if (!p) return;
                ultimoProducto = p;
                el.modalTitulo.textContent = p.codprod + ' — ' + p.descrip;
                el.modalSub.textContent    = 'Marca: ' + (p.marca || '—') + ' · Instancia: ' + (p.instancia?.descrip ?? '—');

                if (!modal) modal = new bootstrap.Modal(el.modalEl);
                tabActiva = 'existencias';
                document.querySelectorAll('#tabsProducto .nav-link').forEach((b) => {
                    b.classList.toggle('active', b.dataset.tab === 'existencias');
                });
                cargarTab('existencias');
                modal.show();
            }

            async function cargarTab(tab) {
                if (!ultimoProducto) return;
                if (abortTab) abortTab.abort();
                abortTab = new AbortController();

                el.tabsContent.innerHTML = '<div class="text-center text-muted py-5"><span class="spinner-border spinner-border-sm"></span> Cargando…</div>';
                const url = ROUTES.base + '/' + encodeURIComponent(ultimoProducto.codprod) + '/' + tab;

                try {
                    const res  = await fetch(url, {
                        headers: { 'Accept': 'text/html' },
                        signal: abortTab.signal,
                    });
                    const html = await res.text();
                    el.tabsContent.innerHTML = html;
                } catch (e) {
                    if (e.name === 'AbortError') return;
                    console.error(e);
                    el.tabsContent.innerHTML = '<div class="alert alert-danger">Error al cargar la pestaña</div>';
                }
            }

            document.querySelectorAll('#tabsProducto .nav-link').forEach((btn) => {
                btn.addEventListener('click', () => {
                    tabActiva = btn.dataset.tab;
                    document.querySelectorAll('#tabsProducto .nav-link').forEach((b) => b.classList.toggle('active', b === btn));
                    cargarTab(tabActiva);
                });
            });

            // ============================================================
            // EVENTOS DE FILTROS
            // ============================================================
            el.q.addEventListener('input', () => debounce(buscar, 300));

            [el.codinst, el.marca, el.activo, el.orden, el.limit].forEach((s) => {
                s.addEventListener('change', () => buscar());
            });

            el.filtroAlerta.addEventListener('change', () => {
                renderTabla(productosOriginales);
            });

            el.btnLimpiar.addEventListener('click', () => {
                el.q.value = '';
                el.codinst.value = '';
                el.marca.value = '';
                el.activo.value = '';
                el.orden.value = 'updated_at';
                el.limit.value = '50';
                el.filtroAlerta.value = '';
                buscar();
            });

            // Búsqueda inicial
            buscar();

        })();
    </script>
@endsection


