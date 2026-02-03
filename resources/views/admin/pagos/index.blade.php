@extends('adminlte::page')

@section('title', 'Gestión de Pagos')

@section('content_header')
    <div class="row">
        <div class="col-md-6">
            <h4><i class="fas fa-money-check-alt"></i> Gestión de Pagos</h4>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.prestamos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Préstamos
            </a>
        </div>
    </div>
@stop

@section('content')

{{-- Mensajes --}}
<div id="alert-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
</div>

{{-- Tarjetas de Resumen --}}
<div class="row" id="stats-cards">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3 id="stat-pendientes">{{ $estadisticas['pendientes'] ?? 0 }}</h3>
                <p>Pagos Pendientes</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3 id="stat-pagados">{{ $estadisticas['pagados'] ?? 0 }}</h3>
                <p>Pagos Realizados</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3 id="stat-vencidos">{{ $estadisticas['vencidos'] ?? 0 }}</h3>
                <p>Pagos Vencidos</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3 id="stat-total">S/ {{ number_format($estadisticas['total_cobrado'] ?? 0, 2) }}</h3>
                <p>Total Cobrado</p>
            </div>
            <div class="icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>
    </div>
</div>

{{-- Filtros --}}
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filtros de Búsqueda</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <form id="filtros-form">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="filtro_prestamo">Préstamo</label>
                        <select name="prestamo_id" id="filtro_prestamo" class="form-control select2">
                            <option value="">Todos los préstamos</option>
                            @foreach($prestamos as $prestamo)
                                <option value="{{ $prestamo->id }}">
                                    #{{ $prestamo->id }} - {{ $prestamo->cliente->nombre }} {{ $prestamo->cliente->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filtro_estado">Estado</label>
                        <select name="estado" id="filtro_estado" class="form-control">
                            <option value="">Todos</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="pagado">Pagado</option>
                            <option value="exonerado">Exonerado</option>
                            <option value="anulado">Anulado</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filtro_cliente">Cliente</label>
                        <input type="text" 
                               name="cliente" 
                               id="filtro_cliente" 
                               class="form-control" 
                               placeholder="Buscar por nombre...">
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filtro_fecha_desde">Desde</label>
                        <input type="date" name="fecha_desde" id="filtro_fecha_desde" class="form-control">
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="filtro_fecha_hasta">Hasta</label>
                        <input type="date" name="fecha_hasta" id="filtro_fecha_hasta" class="form-control">
                    </div>
                </div>

                <div class="col-md-1">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" 
                                   class="custom-control-input" 
                                   id="filtro_vencidos" 
                                   name="vencidos" 
                                   value="true">
                            <label class="custom-control-label" for="filtro_vencidos">
                                Solo Vencidos
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-right">
                    <button type="button" id="btn-buscar" class="btn btn-primary">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <button type="button" id="btn-limpiar" class="btn btn-secondary">
                        <i class="fas fa-eraser"></i> Limpiar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Loading Overlay --}}
<div id="loading-overlay" style="display: none;">
    <div class="overlay-content">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Cargando...</span>
        </div>
        <p class="mt-2">Cargando pagos...</p>
    </div>
</div>

{{-- Tabla de Pagos --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list"></i> Lista de Pagos 
            <span id="total-registros" class="badge badge-primary">{{ $pagos->total() }}</span>
        </h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tabla-pagos">
                <thead class="thead-dark">
                    <tr>
                        <th width="80">ID</th>
                        <th>Préstamo</th>
                        <th>Cliente</th>
                        <th class="text-center">Cuota</th>
                        <th class="text-right">Programado</th>
                        <th class="text-right">Pagado</th>
                        <th class="text-right">Pendiente</th>
                        <th>Fecha Prog.</th>
                        <th>Fecha Pago</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody-pagos">
                     @include('admin.pagos.parciales.tabla_rows', ['pagos' => $pagos])  
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer">
        <div class="row">
            <div class="col-md-6">
                <p class="text-muted mb-0" id="info-paginacion">
                    Mostrando {{ $pagos->firstItem() ?? 0 }} a {{ $pagos->lastItem() ?? 0 }} 
                    de {{ $pagos->total() }} registros
                </p>
            </div>
            <div class="col-md-6" id="pagination-container">
                {{ $pagos->links() }}
            </div>
        </div>
    </div>

</div>

@stop


@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Loading Overlay */
    #loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .overlay-content {
        background: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
    }

    .spinner-border {
        width: 3rem;
        height: 3rem;
    }

    /* Select2 */
    .select2-container .select2-selection--single {
        height: 38px !important;
    }

    .select2-selection__rendered {
        line-height: 38px !important;
    }

    /* Small boxes */
    .small-box {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* Tabla */
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    .badge {
        font-size: 0.9rem;
        padding: 5px 10px;
    }

    /* ⭐ ESTILOS DE PAGINACIÓN ⭐ */
    .pagination {
        margin-bottom: 0;
    }

    .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        cursor: not-allowed;
        background-color: #fff;
        border-color: #dee2e6;
    }

    .page-item.active .page-link {
        z-index: 3;
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    .page-link {
        position: relative;
        display: block;
        padding: 0.5rem 0.75rem;
        margin-left: -1px;
        line-height: 1.25;
        color: #007bff;
        background-color: #fff;
        border: 1px solid #dee2e6;
        cursor: pointer;
    }

    .page-link:hover {
        z-index: 2;
        color: #0056b3;
        text-decoration: none;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }

    .page-link:focus {
        z-index: 3;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Animaciones */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .fade-in {
        animation: fadeIn 0.3s ease-in;
    }
</style>
@stop


@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// ============================================
// MÓDULO: UI CONTROLS
// ============================================
const UIModule = {
    showLoading() {
        $('#loading-overlay').fadeIn(200);
    },

    hideLoading() {
        $('#loading-overlay').fadeOut(200);
    },

    showAlert(message, type = 'success') {
        const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show">
                <i class="fas ${iconClass}"></i> ${message}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        `;
        
        $('#alert-container').html(alertHtml);
        
        setTimeout(() => {
            $('#alert-container .alert').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    },

    updateStats(stats) {
        $('#stat-pendientes').text(stats.pendientes || 0);
        $('#stat-pagados').text(stats.pagados || 0);
        $('#stat-vencidos').text(stats.vencidos || 0);
        $('#stat-total').text('S/ ' + this.formatNumber(stats.total_cobrado || 0));
    },

    formatNumber(num) {
        return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
};

// ============================================
// MÓDULO: FILTROS AJAX
// ============================================
const FiltrosModule = {
    currentPage: 1,
    currentFilters: {},

    init() {
        this.bindEvents();
        this.initSelect2();
    },

    bindEvents() {
        $('#btn-buscar').on('click', () => this.aplicarFiltros());
        $('#btn-limpiar').on('click', () => this.limpiarFiltros());

        $('#filtros-form input').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                this.aplicarFiltros();
            }
        });

        $('#filtro_estado, #filtro_prestamo').on('change', () => {
            this.aplicarFiltros();
        });

        $(document).on('click', '#pagination-container .page-link', (e) => {
            e.preventDefault();
            const url = $(e.currentTarget).attr('href');
            if (url && url !== '#') {
                this.cargarPagina(url);
            }
        });
    },

    initSelect2() {
        $('#filtro_prestamo').select2({
            placeholder: "Seleccione un préstamo...",
            allowClear: true,
            width: '100%'
        });
    },

    getFilters() {
        return {
            prestamo_id: $('#filtro_prestamo').val(),
            estado: $('#filtro_estado').val(),
            cliente: $('#filtro_cliente').val(),
            fecha_desde: $('#filtro_fecha_desde').val(),
            fecha_hasta: $('#filtro_fecha_hasta').val(),
            vencidos: $('#filtro_vencidos').is(':checked') ? 'true' : '',
        };
    },

    aplicarFiltros() {
        this.currentFilters = this.getFilters();
        this.currentPage = 1;
        this.cargarPagos();
    },

    limpiarFiltros() {
        $('#filtros-form')[0].reset();
        $('#filtro_prestamo').val(null).trigger('change');
        this.currentFilters = {};
        this.currentPage = 1;
        this.cargarPagos();
    },

    cargarPagos() {
        UIModule.showLoading();

        const params = {
            ...this.currentFilters,
            page: this.currentPage,
        };

        $.ajax({
            url: '{{ route("admin.pagos.index") }}',
            type: 'GET',
            data: params,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: (response) => this.onSuccess(response),
            error: (xhr, status, error) => this.onError(xhr, status, error),
            complete: () => UIModule.hideLoading()
        });
    },

    cargarPagina(url) {
        UIModule.showLoading();

        $.ajax({
            url: url,
            type: 'GET',
            data: this.currentFilters,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: (response) => this.onSuccess(response),
            error: (xhr, status, error) => this.onError(xhr, status, error),
            complete: () => UIModule.hideLoading()
        });
    },

    onSuccess(response) {
        console.log('✓ Datos recibidos:', response);

        if (response.success) {
            this.renderTabla(response.data);
            this.renderPaginacion(response.pagination, response.links);

            $('#total-registros').text(response.pagination.total);

            $('#info-paginacion').html(
                `Mostrando ${response.pagination.from || 0} a ${response.pagination.to || 0} 
                de ${response.pagination.total} registros`
            );

            $('html, body').animate({
                scrollTop: $("#tabla-pagos").offset().top - 100
            }, 500);
        } else {
            UIModule.showAlert('Error al cargar los datos', 'danger');
        }
    },

    onError(xhr, status, error) {
        console.error('Error AJAX:', {xhr, status, error});
        
        let errorMsg = 'Error al cargar los pagos';
        
        if (xhr.responseJSON && xhr.responseJSON.error) {
            errorMsg = xhr.responseJSON.error;
        } else if (xhr.status === 500) {
            errorMsg = 'Error del servidor. Por favor, intente nuevamente.';
        } else if (xhr.status === 0) {
            errorMsg = 'Sin conexión al servidor.';
        }

        UIModule.showAlert(errorMsg, 'danger');
    },

    renderTabla(pagos) {
        const tbody = $('#tbody-pagos');
        tbody.empty();

        if (pagos.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>No hay pagos que coincidan con los filtros</p>
                    </td>
                </tr>
            `);
            return;
        }

        pagos.forEach(pago => {
            const row = this.createRow(pago);
            tbody.append(row);
        });

        tbody.addClass('fade-in');
    },

    createRow(pago) {
        const cliente = pago.prestamo?.cliente || {};
        const isVencido = pago.esta_vencido;
        const rowClass = isVencido ? 'table-danger' : '';

        return `
            <tr class="${rowClass}">
                <td><strong>#${pago.id}</strong></td>
                <td>
                    <a href="/admin/prestamos/${pago.prestamo_id}" class="text-primary">
                        Préstamo #${pago.prestamo_id}
                    </a>
                </td>
                <td>${cliente.nombre || 'N/A'} ${cliente.apellido || ''}</td>
                <td class="text-center">
                    <span class="badge badge-info">${pago.nro_cuota}</span>
                </td>
                <td class="text-right">S/ ${UIModule.formatNumber(pago.monto_programado)}</td>
                <td class="text-right">
                    ${pago.monto_pagado > 0 
                        ? '<span class="text-success"><strong>S/ ' + UIModule.formatNumber(pago.monto_pagado) + '</strong></span>'
                        : '<span class="text-muted">S/ 0.00</span>'}
                </td>
                <td class="text-right">
                    ${pago.monto_pendiente > 0 
                        ? '<span class="text-danger"><strong>S/ ' + UIModule.formatNumber(pago.monto_pendiente) + '</strong></span>'
                        : '<span class="text-muted">S/ 0.00</span>'}
                </td>
                <td>${this.formatDate(pago.fecha_programada)}</td>
                <td>${pago.fecha_pagada ? this.formatDate(pago.fecha_pagada) : '<span class="text-muted">-</span>'}</td>
                <td class="text-center">
                    <span class="badge badge-${pago.estado_badge}">${pago.estado_formateado}</span>
                    ${isVencido ? '<br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Vencido</small>' : ''}
                </td>
                <td class="text-center">
                    ${this.createActions(pago)}
                </td>
            </tr>
        `;
    },

    createActions(pago) {
        let html = '<div class="btn-group">';

        html += `
            <a href="/admin/pagos/${pago.id}" 
               class="btn btn-sm btn-info" 
               title="Ver detalle">
                <i class="fas fa-eye"></i> Ver
            </a>
        `;

        if (['pendiente'].includes(pago.estado)) {
            html += `
                <a href="/admin/prestamos/${pago.prestamo_id}/pagos/${pago.id}/create" 
                   class="btn btn-sm btn-success" 
                   title="Registrar pago">
                    <i class="fas fa-dollar-sign"></i> Pagar
                </a>
            `;
        }

        if (pago.estado === 'pagado') {
            html += `
                <a href="/admin/pagos/${pago.id}/comprobante" 
                   class="btn btn-sm btn-primary" 
                   style="min-width: 60px"
                   title="Ver comprobante"
                   target="_blank">
                    <i class="fas fa-file-invoice"></i>
                </a>
            `;
        }

        html += '</div>';
        return html;
    },

    formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    },

    // ⭐⭐⭐ FUNCIÓN ACTUALIZADA ⭐⭐⭐
    renderPaginacion(pagination, links) {
        const container = $('#pagination-container');
        container.empty();

        if (pagination.last_page <= 1) {
            return;
        }

        let html = '<nav aria-label="Page navigation"><ul class="pagination pagination-sm m-0 float-right">';

        // Botón Anterior
        if (links.prev) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="${links.prev}" aria-label="Anterior">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            `;
        } else {
            html += `
                <li class="page-item disabled">
                    <span class="page-link" aria-label="Anterior">
                        <span aria-hidden="true">&laquo;</span>
                    </span>
                </li>
            `;
        }

        // Páginas numeradas
        const currentPage = pagination.current_page;
        const lastPage = pagination.last_page;
        const maxPages = 5;

        let startPage = Math.max(1, currentPage - Math.floor(maxPages / 2));
        let endPage = Math.min(lastPage, startPage + maxPages - 1);

        if (endPage - startPage + 1 < maxPages) {
            startPage = Math.max(1, endPage - maxPages + 1);
        }

        // Primera página
        if (startPage > 1) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="?page=1">1</a>
                </li>
            `;
            if (startPage > 2) {
                html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
        }

        // Páginas del rango
        for (let i = startPage; i <= endPage; i++) {
            const active = i === currentPage ? 'active' : '';
            html += `
                <li class="page-item ${active}">
                    <a class="page-link" href="?page=${i}">${i}</a>
                </li>
            `;
        }

        // Última página
        if (endPage < lastPage) {
            if (endPage < lastPage - 1) {
                html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
            html += `
                <li class="page-item">
                    <a class="page-link" href="?page=${lastPage}">${lastPage}</a>
                </li>
            `;
        }

        // Botón Siguiente
        if (links.next) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="${links.next}" aria-label="Siguiente">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            `;
        } else {
            html += `
                <li class="page-item disabled">
                    <span class="page-link" aria-label="Siguiente">
                        <span aria-hidden="true">&raquo;</span>
                    </span>
                </li>
            `;
        }

        html += '</ul></nav>';
        container.html(html);
    }
};

// ============================================
// INICIALIZACIÓN
// ============================================
$(document).ready(function() {
    console.log('Inicializando módulo de pagos...');
    FiltrosModule.init();
    console.log('✓ Módulo de pagos inicializado');
});
</script>
@stop