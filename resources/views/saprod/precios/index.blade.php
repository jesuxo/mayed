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

        body.modo-cliente #tablaPrecios .col-full {
            display: none !important;
        }
        /* Resaltar la columna de precio cliente */
        #tablaPrecios td.col-precio-cliente {
            background-color: #fff8e1;   /* ámbar suave */
        }
        #tablaPrecios th.col-precio-cliente {
            background-color: #ffe082;   /* ámbar más fuerte para el header */
        }
        body.modo-cliente #tablaPrecios td.col-precio-cliente:focus-within {
            background-color: #fff3c4;
        }

        /* Columna Precio cliente resaltada */
        #tablaPrecios td.col-precio-cliente {
            background-color: #fff8e1;
            border-left: 2px solid #ffd54f;
            border-right: 2px solid #ffd54f;
        }
        #tablaPrecios th.col-precio-cliente {
            background-color: #ffe082 !important;
            border-left: 2px solid #ffb300;
            border-right: 2px solid #ffb300;
            color: #6d4c00;
            font-weight: 600;
        }
        #tablaPrecios tr:hover td.col-precio-cliente {
            background-color: #fff3c4;
        }
        #tablaPrecios td.col-precio-cliente .editable {
            background-color: transparent;
        }
        #tablaPrecios td.col-precio-cliente .editable:hover {
            background-color: #ffffffaa;
        }
        #tablaPrecios td.col-precio-cliente .editable:focus,
        #tablaPrecios td.col-precio-cliente .editable.editando {
            background-color: #fff;
            box-shadow: 0 0 0 2px #ffb300 inset;
        }

        body.modo-cliente #tablaPrecios .col-full {
            display: none !important;
        }
        #tablaPrecios th.col-precio-cliente,
        #tablaPrecios td.col-precio-cliente {
            background-color: #fff8e1;
            border-left: 2px solid #ffd54f;
            border-right: 2px solid #ffd54f;
        }
        #tablaPrecios th.col-precio-cliente {
            background-color: #ffe082 !important;
            border-left: 2px solid #ffb300;
            border-right: 2px solid #ffb300;
            color: #6d4c00;
            font-weight: 600;
        }
        #tablaPrecios tr:hover td.col-precio-cliente {
            background-color: #fff3c4;
        }
        #tablaPrecios td.col-precio-cliente .editable {
            background-color: transparent;
        }
        #tablaPrecios td.col-precio-cliente .editable:focus,
        #tablaPrecios td.col-precio-cliente .editable.editando {
            background-color: #fff;
            box-shadow: 0 0 0 2px #ffb300 inset;
        }

        /* Columna precio calculado */
        #tablaPrecios th.col-precio-calc,
        #tablaPrecios td.col-precio-calc {
            background-color: #e8f5e9;
            border-left: 1px solid #a5d6a7;
            border-right: 1px solid #a5d6a7;
            color: #1b5e20;
            font-weight: 600;
        }
        #tablaPrecios th.col-precio-calc {
            background-color: #c8e6c9 !important;
            color: #1b5e20;
        }

        /* Alertas cuando faltan tasas */
        .tasa-faltante {
            background-color: #fff3cd !important;
            border-color: #ffc107 !important;
        }
    </style>
@endsection
@section('content')
    @if(Auth::user() and auth()->user()->can('menu_productos_modificar_precios'))
    <div class="container-fluid py-3">

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h4 class="mb-0">
                        <i class="bi bi-tags  text-primary"></i>
                        Análisis y Ajuste de Precios
                    </h4>
                    <small class="text-muted">Busca, compara y ajusta precios de productos similares</small>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    {{-- 🔥 Tasas --}}
                    <div class="input-group input-group-sm" style="width:170px;" title="Tasa oficial BCV">
                        <span class="input-group-text">BCV</span>
                        <input type="number" step="0.01" min="0" id="tasaBcv" class="form-control"
                               placeholder="0.00" value="0">
                    </div>
                    <div class="input-group input-group-sm" style="width:170px;" title="Tasa alta local">
                        <span class="input-group-text">Empresa</span>
                        <input type="number" step="0.01" min="0" id="tasaAlta" class="form-control"
                               placeholder="0.00" value="0">
                    </div>

                    <span class="badge bg-secondary" id="totalResultados">0 productos</span>
                    <span class="badge bg-info text-dark" id="contadorAlertas" title="Productos con margen fuera de rango o sin costo">0 alertas</span>

                    {{-- Cliente opcional --}}
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btnElegirCliente">
                        <i class="bi bi-people"></i> Elegir cliente
                    </button>
                    <div id="chipCliente" class="d-none align-items-center gap-2">
                        <span class="badge bg-primary" id="chipClienteNombre"></span>
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btnQuitarCliente" title="Quitar cliente">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body">

                {{-- FILTROS --}}
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search "></i></span>
                            <input id="q" type="text" class="form-control"
                                   placeholder="Buscar codprod, descrip, refere, marca, descrip2, descrip3...">
                            <button class="btn btn-outline-secondary" type="button" id="btnLimpiar" title="Limpiar">
                                <i class="bi bi-search me-2"></i>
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
                            <option value="preciodpro">Costo promedio (mayor)</option>
                            <option value="preciod">Costo actual (mayor)</option>
                            <option value="costod">Precio 1 (mayor)</option>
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
                            <th style="width:80px;"  class="text-end">Exist.</th>

                            {{-- Solo en modo NO cliente --}}
                            <th style="width:110px;" class="col-full">Marca</th>
                            <th style="width:110px;" class="text-end col-full" title="Costo actual (preciod)">Costo Act.</th>
                            <th style="width:110px;" class="text-end col-full" title="Costo promedio (preciodpro)">Costo Prom.</th>
                            <th style="width:110px;" class="text-end col-full" title="Precio venta 1 (costod)">Precio 1</th>
                            <th style="width:110px;" class="text-end col-full" title="Precio venta 2 (costod2)">Precio 2</th>

                            {{-- Siempre visible (modo cliente también) --}}
                            <th style="width:110px;" class="text-end" title="Precio venta 3 (costod3)">Precio 3</th>

                            {{-- 🔥 NUEVA: precio calculado, solo modo cliente --}}
                            <th style="width:140px;" class="text-end d-none col-precio-calc" id="thPrecioCalc"
                                title="Precio 3 × (1 + % incremento cliente) × (1 / ((tasa alta − tasa bcv) / 100))">
                                Precio Calc.
                            </th>

                            {{-- Precio cliente (editable) --}}
                            <th style="width:130px;" class="text-end d-none col-precio-cliente" id="thPrecioCliente"
                                title="Precio especial para el cliente seleccionado">
                                Precio cliente
                            </th>

                            {{-- Solo en modo NO cliente --}}
                            <th style="width:90px;"  class="text-end col-full">Margen</th>

                            <th style="width:110px;" class="col-full">Últ. venta</th>
                            <th style="width:100px;" class="text-end col-full">Comprad.</th>
                            <th style="width:70px;"  class="text-center col-full">Activo</th>
                            <th style="width:90px;"  class=""></th>
                        </tr>
                        </thead>
                        <tbody data-codclie="">
                        <tr>
                            <td colspan="15" class="text-center text-muted py-4">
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
                                <i class="  ri-stack-line me-2"></i> Existencias
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-tab="ventas" type="button">
                                <i class="bi bi-receipt me-2"></i> Últimas ventas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-tab="compradores" type="button">
                                <i class="bi bi-people"></i> Compradores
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

    {{-- MODAL BUSCAR CLIENTE --}}
    <div class="modal fade" id="modalBuscarCliente" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title"><i class="bi bi-people"></i> Buscar cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="bi bi-search me-2"></i></span>
                        <input type="text" id="qCliente" class="form-control" placeholder="Buscar por código, nombre o RIF...">
                    </div>
                    <div class="table-responsive" style="max-height:55vh; overflow:auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top:0; z-index:2;">
                            <tr>
                                <th style="width:140px;">Código</th>
                                <th>Nombre</th>
                                <th style="width:80px;"></th>
                            </tr>
                            </thead>
                            <tbody id="tbodyClientes">
                            <tr><td colspan="3" class="text-center text-muted py-3">Escribe para buscar…</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

@section('scripts')
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    @if(Auth::user() and auth()->user()->can('menu_productos_modificar_precios'))
    <script>
        (function () {
            'use strict';


            // ============================================================
            // CONFIG
            // ============================================================
            const ROUTES = {
                buscar:             "{{ route('saprod.precios.buscar') }}",
                update:             "{{ route('saprod.precios.update') }}",
                toggleActivo:       "{{ route('saprod.precios.toggle-activo') }}",
                base:               "{{ url('saprod/precios') }}",
                clienteBuscar:      "{{ route('saprod.precios.cliente.buscar') }}",
                clienteDetalle:     "{{ route('saprod.precios.cliente.detalle', ['codclie' => '__COD__']) }}",
                clienteBuscarProd:  "{{ route('saprod.precios.cliente.buscar-productos') }}",
                clienteGuardar:     "{{ route('saprod.precios.cliente.precio.guardar') }}",
                clienteEliminar:    "{{ route('saprod.precios.cliente.precio.eliminar') }}",
            };
            const CSRF = "{{ csrf_token() }}";

            const el = {
                tasaBcv:               document.getElementById('tasaBcv'),
                tasaAlta:              document.getElementById('tasaAlta'),
                thPrecioCalc:          document.getElementById('thPrecioCalc'),
                q:                     document.getElementById('q'),
                codinst:               document.getElementById('codinst'),
                marca:                 document.getElementById('marca'),
                activo:                document.getElementById('activo'),
                orden:                 document.getElementById('orden'),
                limit:                 document.getElementById('limit'),
                filtroAlerta:          document.getElementById('filtro_alerta'),
                btnLimpiar:            document.getElementById('btnLimpiar'),
                tablaBody:             document.querySelector('#tablaPrecios tbody'),
                totalRes:              document.getElementById('totalResultados'),
                alertas:               document.getElementById('contadorAlertas'),
                modalEl:               document.getElementById('modalProducto'),
                modalTitulo:           document.getElementById('modalTitulo'),
                modalSub:              document.getElementById('modalSubtitulo'),
                tabsContent:           document.getElementById('tabsProductoContent'),
                toastEl:               document.getElementById('toastFeedback'),
                toastMsg:              document.getElementById('toastFeedbackMsg'),
                btnElegirCliente:      document.getElementById('btnElegirCliente'),
                chipCliente:           document.getElementById('chipCliente'),
                chipClienteNombre:     document.getElementById('chipClienteNombre'),
                btnQuitarCliente:      document.getElementById('btnQuitarCliente'),
                modalBuscarClienteEl:  document.getElementById('modalBuscarCliente'),
                qCliente:              document.getElementById('qCliente'),
                tbodyClientes:         document.getElementById('tbodyClientes'),
                thPrecioCliente:       document.getElementById('thPrecioCliente'),
            };

            let tasas = {
                bcv:  parseFloat(localStorage.getItem('precios_tasa_bcv'))  || 0,
                alta: parseFloat(localStorage.getItem('precios_tasa_alta')) || 0,
            };


            // Inicializar inputs con lo guardado
            if (el.tasaBcv)  el.tasaBcv.value  = tasas.bcv  > 0 ? tasas.bcv  : '';
            if (el.tasaAlta) el.tasaAlta.value = tasas.alta > 0 ? tasas.alta : '';

            // Estado
            let modal              = null;
            let toast              = null;
            let productosCache     = {};   // id -> producto (mutable para edición)
            let productosOriginales= [];  // array tal cual llegó del server (para filtros en cliente)
            let ultimoProducto     = null;
            let tabActiva          = 'existencias';
            let debounceTimer      = null;
            let abortBuscar        = null;
            let abortTab           = null;
            let ultimaBusquedaId   = 0;
            let guardando          = false;
            let modalBuscarCliente = null;
            let clienteSeleccionado= null; // { codclie, descrip }
            let debounceCliente    = null;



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

            /**
             * Fórmula del usuario:
             *   precio3 * (1 + porcentaje/100) * (1 / ((tasa_alta - tasa_bcv) / 100))
             *
             * Equivalente a:
             *            precio3 * (1 + porcentaje/100) * (100 / (tasa_alta - tasa_bcv))
             *  calculo = precio3 * porcentaje de incremento *(1/ ((tasa alta-tasa baja)/100))
             * Si falta algún dato (tasas en 0, diferencia 0, precio3 en 0, sin porcentaje)
             * se devuelve null y en la tabla se muestra "—".
             */
            function calcularPrecioSugerido(precio3, porcentaje, tasaBcv, tasaAlta) {
                if (!precio3 || precio3 <= 0) return null;
                if (!tasaBcv || !tasaAlta)   return null;

                const dif = tasaAlta - tasaBcv;
                if (dif <= 0) return null;

                const factorIncremento = 1 + ((porcentaje || 0) / 100);
                const factorTasas      = 1 + (dif / tasaBcv);
                console.log(tasaBcv, tasaAlta, porcentaje, precio3, dif, factorIncremento, factorTasas);
                return precio3 * factorIncremento * factorTasas;
            }

            function leerTasas() {
                tasas.bcv  = parseFloat(el.tasaBcv?.value)  || 0;
                tasas.alta = parseFloat(el.tasaAlta?.value) || 0;
                localStorage.setItem('precios_tasa_bcv',  tasas.bcv);
                localStorage.setItem('precios_tasa_alta', tasas.alta);
                return tasas;
            }

            function debounce(fn, ms) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fn, ms);
            }

            async function buscar() {
                if (abortBuscar) abortBuscar.abort();
                abortBuscar = new AbortController();
                const searchId = ++ultimaBusquedaId;

                el.totalRes.textContent = 'Buscando…';
                el.tablaBody.innerHTML = '<tr><td colspan="15" class="text-center py-4"><span class="spinner-border spinner-border-sm"></span> Buscando…</td></tr>';

                const params = new URLSearchParams({
                    q:       el.q.value.trim(),
                    codinst: el.codinst.value,
                    marca:   el.marca.value,
                    activo:  el.activo.value,
                    orden:   el.orden.value,
                    limit:   el.limit.value,
                });

                const url = clienteSeleccionado
                    ? ROUTES.clienteBuscarProd + '?codclie=' + encodeURIComponent(clienteSeleccionado.codclie)
                    : ROUTES.buscar;

                if (clienteSeleccionado) {
                    params.append('codclie', clienteSeleccionado.codclie);
                }

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                        body: params.toString(),
                        signal: abortBuscar.signal,
                    });

                    if (searchId !== ultimaBusquedaId) return;

                    const data = await res.json();

                    productosOriginales = data.data || [];

                    if (data.porc_incrementa !== undefined) {
                        // Se aplica a todos los productos
                        productosOriginales.forEach(p => {
                            p.porc_incrementa = parseFloat(data.porc_incrementa) || 0;
                        });
                    }
                    renderTabla(productosOriginales);

                } catch (e) {
                    if (e.name === 'AbortError') return;
                    console.error(e);
                    el.tablaBody.innerHTML = '<tr><td colspan="15" class="text-center text-danger py-4">Error al buscar</td></tr>';
                    el.totalRes.textContent = 'Error';
                }
            }

            function renderTabla(productos) {
                productosCache = {};
                const alertaFiltro = el.filtroAlerta.value;

                let alertas = 0;
                productos.forEach((p) => {
                    productosCache[p.id] = p;
                    if (p.alerta) alertas++;
                });
                el.alertas.textContent = alertas + ' alertas';

                const visibles = alertaFiltro
                    ? productos.filter((p) => p.alerta === alertaFiltro)
                    : productos;

                el.totalRes.textContent = alertaFiltro && visibles.length !== productos.length
                    ? `${visibles.length} de ${productos.length} productos`
                    : `${productos.length} productos`;

                if (!visibles.length) {
                    el.tablaBody.innerHTML = '<tr><td colspan="14" class="text-center text-muted py-4">Sin resultados</td></tr>';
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

                    // 🔥 Columna Precio cliente (solo si hay cliente seleccionado)
                    const tdPrecioCliente = clienteSeleccionado ? `
                        <td class="text-end col-precio-cliente">
                            <div contenteditable="true" class="editable text-end" data-campo="precio_cliente" data-id="${p.id}"
                                 data-codprod="${p.codprod}"
                                 data-original="${p.precio_cliente ?? ''}"
                                 data-tipo="number"
                                 title="${p.precio_cliente_fecha ? 'Actualizado: ' + p.precio_cliente_fecha : 'Click para asignar precio'}">
                                ${p.precio_cliente !== null && p.precio_cliente !== undefined ? fmtMoney(p.precio_cliente) : '<span class="text-muted">—</span>'}
                            </div>
                        </td>
                    ` : '';

                    const COLSPAN = clienteSeleccionado ? 15 : 14;

                    const tdPrecioCalc = clienteSeleccionado ? (() => {
                        const precio3     = parseFloat(p.costod3) || 0;
                        const porcentaje  = parseFloat(p.porc_incrementa) || 0;
                        const sugerido    = calcularPrecioSugerido(precio3, porcentaje, tasas.bcv, tasas.alta);

                        return `
                                <td class="text-end col-precio-calc" data-precio-calc-id="${p.id}">
                                    ${sugerido !== null ? fmtMoney(sugerido) : '<span class="text-muted">—</span>'}
                                </td>
                            `;
                    })() : '';

                    return `
                    <tr data-id="${p.id}" class="${rowClass} ${rowClassActivo}">
                      <td><code>${esc(p.codprod)}</code></td>
                      <td>
                        <div contenteditable="true" class="editable" data-campo="descrip" data-id="${p.id}"
                             data-original="${esc(p.descrip)}" title="Click para editar">${esc(p.descrip)}</div>
                      </td>

                      <td class="text-end">${
                        (p.existencia_total ?? p.existen) !== undefined && (p.existencia_total ?? p.existen) !== null
                            ?  (p.existencia_total ?? p.existen)
                            : '<span class="text-muted">—</span>'
                    }</td>
                      <td class="col-full">
                        <div contenteditable="true" class="editable" data-campo="marca" data-id="${p.id}"
                             data-original="${esc(p.marca)}" title="Click para editar">${esc(p.marca || '')}</div>
                      </td>

                      {{-- Costo actual (preciod) --}}
                                    <td class="text-end col-full">
                                      <div contenteditable="true" class="editable text-end" data-campo="preciod" data-id="${p.id}"
                             data-original="${p.preciod}" data-tipo="number">${fmtMoney(p.preciod)}</div>
                      </td>

                      {{-- Costo promedio (preciodpro) --}}
                                    <td class="text-end col-full">
                                      <div contenteditable="true" class="editable text-end" data-campo="preciodpro" data-id="${p.id}"
                             data-original="${p.preciodpro}" data-tipo="number">${fmtMoney(p.preciodpro)}</div>
                      </td>

                      {{-- Precio venta 1 (costod) --}}
                                    <td class="text-end col-full">
                                      <div contenteditable="true" class="editable text-end" data-campo="costod" data-id="${p.id}"
                             data-original="${p.costod}" data-tipo="number">${fmtMoney(p.costod)}</div>
                      </td>

                      {{-- Precio venta 2 (costod2) --}}
                                    <td class="text-end col-full">
                                      <div contenteditable="true" class="editable text-end" data-campo="costod2" data-id="${p.id}"
                             data-original="${p.costod2}" data-tipo="number">${fmtMoney(p.costod2)}</div>
                      </td>

                      {{-- Precio venta 3 (costod3) --}}
                                    <td class="text-end">
                                      <div contenteditable="true" class="editable text-end" data-campo="costod3" data-id="${p.id}"
                             data-original="${p.costod3}" data-tipo="number">${fmtMoney(p.costod3)}</div>
                      </td>

                        ${tdPrecioCalc}
                        ${tdPrecioCliente}

                      <td class="text-end ${margenClass} col-full" data-margen-id="${p.id}">${p.margen !== null ? p.margen + '%' : '—'}</td>

                      <td class="col-full">${p.ultima_venta ? fmtDate(p.ultima_venta) : '<span class="text-muted">Nunca</span>'}</td>
                      <td class="text-end col-full">
                        <span class="badge bg-${p.compradores > 0 ? 'primary' : 'secondary'}">${p.compradores}</span>
                      </td>
                      <td class="text-center col-full">
                        <div class="form-check form-switch d-inline-block">
                          <input class="form-check-input chk-activo" type="checkbox" data-id="${p.id}" ${p.activo == 1 ? 'checked' : ''}>
                        </div>
                      </td>
                      <td class="text-end  ">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-ver" data-id="${p.id}" title="Ver detalle">
                          <i class="bi bi-eye"></i>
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

                    // ------------------------------------------------------------
                    // 1) Bloquear pegado de HTML (solo permitir texto plano)
                    // ------------------------------------------------------------
                    cell.addEventListener('paste', (e) => {
                        e.preventDefault();
                        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
                        document.execCommand('insertText', false, text);
                    });

                    // ------------------------------------------------------------
                    // 2) Al enfocar la celda
                    //    - Si es numérica, mostramos el valor crudo (sin formateo)
                    //    - Seleccionamos todo para que el usuario escriba encima
                    //    - Marcamos visualmente la celda como "editando"
                    // ------------------------------------------------------------
                    cell.addEventListener('focus', () => {
                        if (cell.dataset.tipo === 'number') {
                            // El original puede venir vacío (precio_cliente sin asignar)
                            cell.textContent = cell.dataset.original ?? '';
                        }
                        document.execCommand('selectAll', false, null);
                        cell.classList.add('editando');
                    });

                    // ------------------------------------------------------------
                    // 3) Teclado
                    //    - Enter → confirma (blur)
                    //    - Escape → descarta cambios y sale
                    // ------------------------------------------------------------
                    cell.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            const campoActual = cell.dataset.campo;

                            // Encontrar la siguiente fila (siguiente producto) en la misma columna
                            const filaActual = cell.closest('tr');
                            const filaSig = filaActual ? filaActual.nextElementSibling : null;

                            // 1) Disparamos blur para guardar
                            cell.blur();

                            // 2) Después de guardar (darle un tick al blur async) movemos el foco
                            //    Usamos setTimeout para que el blur termine su ciclo de guardado.
                            if (filaSig) {
                                setTimeout(() => {
                                    const siguienteCell = filaSig.querySelector(`.editable[data-campo="${campoActual}"]`);
                                    if (siguienteCell) {
                                        siguienteCell.focus();
                                        // seleccionar todo para escribir encima
                                        document.execCommand('selectAll', false, null);
                                    }
                                }, 50);
                            }
                            return;
                        }

                        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                            e.preventDefault();
                            const campoActual = cell.dataset.campo;
                            const filaActual  = cell.closest('tr');
                            const filaDestino = e.key === 'ArrowDown'
                                ? filaActual?.nextElementSibling
                                : filaActual?.previousElementSibling;

                            if (filaDestino) {
                                const celdaDestino = filaDestino.querySelector(`.editable[data-campo="${campoActual}"]`);
                                if (celdaDestino) {
                                    cell.blur();  // guarda el actual
                                    setTimeout(() => {
                                        celdaDestino.focus();
                                        document.execCommand('selectAll', false, null);
                                    }, 50);
                                }
                            }
                            return;
                        }

                        if (e.key === 'Escape') {
                            // Restaurar visualmente el valor original
                            if (cell.dataset.campo === 'precio_cliente') {
                                const orig = cell.dataset.original;
                                cell.innerHTML = (orig === '' || orig === 'null' || orig === undefined)
                                    ? '<span class="text-muted">—</span>'
                                    : fmtMoney(orig);
                            } else if (cell.dataset.tipo === 'number') {
                                cell.textContent = fmtMoney(cell.dataset.original);
                            } else {
                                cell.textContent = cell.dataset.original;
                            }
                            cell.blur();
                        }
                    });

                    // ------------------------------------------------------------
                    // 4) Al salir de la celda (blur) → decidir qué hacer
                    // ------------------------------------------------------------
                    cell.addEventListener('blur', async () => {
                        cell.classList.remove('editando');
                        if (guardando) return;

                        // ============================================================
                        // CASO ESPECIAL: precio_cliente
                        // ============================================================
                        if (cell.dataset.campo === 'precio_cliente') {
                            // Sin cliente seleccionado no debería existir esta celda,
                            // pero por seguridad abortamos.
                            if (!clienteSeleccionado) {
                                cell.innerHTML = '<span class="text-muted">—</span>';
                                return;
                            }

                            // Valor crudo escrito por el usuario
                            let nuevo = (cell.textContent || '').trim();

                            // Limpieza: quitar espacios, cambiar coma decimal por punto
                            nuevo = nuevo.replace(/\s/g, '').replace(',', '.');

                            // Si el usuario dejó la celda vacía → eliminar el precio especial
                            if (nuevo === '') {
                                const original = String(cell.dataset.original ?? '');
                                // Solo llamamos a eliminar si antes HABÍA un precio
                                if (original !== '' && original !== 'null' && original !== 'undefined') {
                                    await eliminarPrecioCliente(cell.dataset.codprod, cell);
                                } else {
                                    // No había precio antes y sigue vacío → no hacer nada
                                    cell.innerHTML = '<span class="text-muted">—</span>';
                                }
                                return;
                            }

                            // Validar número
                            if (isNaN(parseFloat(nuevo)) || parseFloat(nuevo) < 0) {
                                // Valor inválido → restaurar visualmente
                                const original = cell.dataset.original;
                                cell.innerHTML = (original === '' || original === 'null')
                                    ? '<span class="text-muted">—</span>'
                                    : fmtMoney(original);
                                showToast('Precio inválido', 'danger');
                                return;
                            }

                            // Si el número no cambió respecto al original → no llamar al server
                            const original = String(cell.dataset.original ?? '');
                            if (original !== '' && parseFloat(original) === parseFloat(nuevo)) {
                                cell.textContent = fmtMoney(original);
                                return;
                            }

                            // Guardar en server
                            await guardarPrecioCliente(cell.dataset.codprod, nuevo, cell);
                            return;
                        }

                        // ============================================================
                        // CASO NORMAL: campos de saprod
                        // ============================================================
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

            async function guardarPrecioCliente(codprod, valor, cell) {
                if (!clienteSeleccionado) return;

                guardando = true;
                if (cell) cell.style.pointerEvents = 'none';

                try {
                    const body = new URLSearchParams({
                        codclie: clienteSeleccionado.codclie,
                        codprod: codprod,
                        precio:  valor,
                    });
                    const res = await fetch(ROUTES.clienteGuardar, {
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
                        showToast(data.error || 'Error al guardar precio', 'danger');
                        if (cell) cell.innerHTML = '<span class="text-muted">—</span>';
                        return;
                    }

                    // Actualizar cache local
                    const id = Object.keys(productosCache).find(k => productosCache[k].codprod === codprod);
                    if (id) {
                        productosCache[id].precio_cliente = data.precio;
                        productosCache[id].precio_cliente_id = data.id;
                        productosCache[id].precio_cliente_fecha = data.updated;
                        const enOriginal = productosOriginales.find(x => String(x.codprod) === String(codprod));
                        if (enOriginal) {
                            enOriginal.precio_cliente = data.precio;
                            enOriginal.precio_cliente_id = data.id;
                            enOriginal.precio_cliente_fecha = data.updated;
                        }
                    }

                    if (cell) {
                        cell.dataset.original = data.precio;
                        cell.textContent = fmtMoney(data.precio);
                        cell.title = 'Actualizado: ' + data.updated;
                    }

                    showToast('Precio del cliente guardado ✓', 'success');
                } catch (e) {
                    console.error(e);
                    showToast('Error de red', 'danger');
                } finally {
                    guardando = false;
                    if (cell) cell.style.pointerEvents = '';
                }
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

            // Abrir modal
            el.btnElegirCliente.addEventListener('click', () => {
                if (!modalBuscarCliente) modalBuscarCliente = new bootstrap.Modal(el.modalBuscarClienteEl);
                el.qCliente.value = '';
                el.tbodyClientes.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Escribe para buscar…</td></tr>';
                modalBuscarCliente.show();
                setTimeout(() => el.qCliente.focus(), 300);
            });

// Buscar clientes
            el.qCliente.addEventListener('input', () => {
                clearTimeout(debounceCliente);
                debounceCliente = setTimeout(buscarClientes, 300);
            });

            async function buscarClientes() {
                const q = el.qCliente.value.trim();
                el.tbodyClientes.innerHTML = '<tr><td colspan="3" class="text-center py-3"><span class="spinner-border spinner-border-sm"></span> Buscando…</td></tr>';

                try {
                    const res = await fetch(ROUTES.clienteBuscar, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                        body: new URLSearchParams({ q }).toString(),
                    });
                    const data = await res.json();
                    renderClientes(data.data || []);
                } catch (e) {
                    el.tbodyClientes.innerHTML = '<tr><td colspan="3" class="text-center text-danger py-3">Error al buscar</td></tr>';
                }
            }

            function renderClientes(clientes) {
                if (!clientes.length) {
                    el.tbodyClientes.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Sin resultados</td></tr>';
                    return;
                }
                el.tbodyClientes.innerHTML = clientes.map(c => `
        <tr>
            <td><code>${esc(c.codclie)}</code></td>
            <td>${esc(c.descrip)}</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-primary btn-pick-cliente"
                        data-codclie="${esc(c.codclie)}" data-descrip="${esc(c.descrip)}">
                    <i class="bi bi-check-lg "></i> Elegir
                </button>
            </td>
        </tr>
    `).join('');

                el.tbodyClientes.querySelectorAll('.btn-pick-cliente').forEach(btn => {
                    btn.addEventListener('click', () => {
                        seleccionarCliente(btn.dataset.codclie, btn.dataset.descrip);
                        modalBuscarCliente.hide();
                    });
                });
            }

            function seleccionarCliente(codclie, descrip) {
                clienteSeleccionado = { codclie, descrip };
                el.chipClienteNombre.textContent = descrip + ' (' + codclie + ')';
                el.chipCliente.classList.remove('d-none');
                el.chipCliente.classList.add('d-inline-flex');
                el.thPrecioCliente.classList.remove('d-none');
                el.thPrecioCalc.classList.remove('d-none');   // 🔥 NUEVO
                el.tablaBody.dataset.codclie = codclie;
                document.body.classList.add('modo-cliente');
                buscar();
            }

            el.btnQuitarCliente.addEventListener('click', () => {
                clienteSeleccionado = null;
                el.chipCliente.classList.add('d-none');
                el.chipCliente.classList.remove('d-inline-flex');
                el.thPrecioCliente.classList.add('d-none');
                el.thPrecioCalc.classList.add('d-none');      // 🔥 NUEVO
                el.tablaBody.dataset.codclie = '';
                document.body.classList.remove('modo-cliente');
                buscar();
            });

            el.q.addEventListener('input', () => debounce(buscar, 300));

            [el.codinst, el.marca, el.activo, el.orden, el.limit].forEach((s) => {
                s.addEventListener('change', () => buscar());
            });

            [el.tasaBcv, el.tasaAlta].forEach(inp => {
                inp?.addEventListener('input', () => {
                    leerTasas();
                    // Marcar visualmente si falta alguna
                    el.tasaBcv.classList.toggle('tasa-faltante',  !tasas.bcv  && clienteSeleccionado);
                    el.tasaAlta.classList.toggle('tasa-faltante', !tasas.alta && clienteSeleccionado);

                    if (clienteSeleccionado) {
                        actualizarColumnaPrecioCalc();
                    }
                });
            });

            /**
             * Recalcula in-place la columna "Precio Calc." sin re-render completo.
             */
            function actualizarColumnaPrecioCalc() {
                if (!clienteSeleccionado) return;

                productosOriginales.forEach(p => {
                    const td = el.tablaBody.querySelector(`[data-precio-calc-id="${p.id}"]`);
                    if (!td) return;

                    const precio3    = parseFloat(p.costod3) || 0;
                    const porcentaje = parseFloat(p.porc_incrementa) || 0;
                    const sugerido   = calcularPrecioSugerido(precio3, porcentaje, tasas.bcv, tasas.alta);

                    td.innerHTML = sugerido !== null
                        ? fmtMoney(sugerido)
                        : '<span class="text-muted">—</span>';
                });
            }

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
    @endif
@endsection


