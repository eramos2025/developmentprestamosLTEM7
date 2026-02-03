@extends('adminlte::page')

@section('title', 'Detalle del Pago')

@section('content_header')
    <div class="row">
        <div class="col-md-6">
            <h4><i class="fas fa-receipt"></i> Detalle del Pago - Cuota #{{ $pago->nro_cuota }}</h4>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.prestamos.show', $pago->prestamo_id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Préstamo
            </a>
            <a href="{{ route('admin.pagos.index') }}" class="btn btn-info">
                <i class="fas fa-list"></i> Lista de Pagos
            </a>
        </div>
    </div>
@stop

@section('content')

{{-- Mensajes --}}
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

{{-- Estado del Pago --}}
<div class="row">
    <div class="col-md-12">
        <div class="alert alert-{{ $pago->estado_badge }} alert-dismissible">
            <h5>
                <i class="icon fas fa-info-circle"></i> 
                Estado: {{ $pago->estado_formateado }}
            </h5>
            @if($pago->esta_vencido && $pago->estado === 'pendiente')
                <p class="mb-0">
                    <strong>Atención:</strong> Este pago tiene {{ $pago->dias_atraso_calculados }} día(s) de mora.
                    Mora acumulada: S/ {{ number_format($pago->total_mora, 2) }}
                </p>
            @endif
            
            @if($pago->estado === 'pagado')
                <p class="mb-0">
                    <i class="fas fa-check"></i> Pago realizado el {{ $pago->fecha_pagada ? $pago->fecha_pagada->format('d/m/Y') : '-' }}
                    por {{ $pago->usuarioModifico->name ?? 'N/A' }}
                </p>
            @endif

            @if($pago->estado === 'anulado')
                <p class="mb-0">
                    <i class="fas fa-ban"></i> Pago anulado
                    @if($pago->observaciones)
                        <br><small>{{ $pago->observaciones }}</small>
                    @endif
                </p>
            @endif
        </div>
    </div>
</div>

<div class="row">
    {{-- Información del Préstamo --}}
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-contract"></i> Información del Préstamo</h3>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="150">Préstamo:</th>
                        <td>
                            <a href="{{ route('admin.prestamos.show', $pago->prestamo->id) }}" class="text-primary">
                                #{{ $pago->prestamo->id }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Cliente:</th>
                        <td>
                            <strong>
                                {{ $pago->prestamo->cliente->nombre }} 
                                {{ $pago->prestamo->cliente->apellido }}
                            </strong>
                            <br>
                            <small class="text-muted">
                                {{ $pago->prestamo->cliente->tipo_documento }}: 
                                {{ $pago->prestamo->cliente->nro_documento }}
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <th>Inversionista:</th>
                        <td>
                            {{ $pago->prestamo->inversionista->nombre }} 
                            {{ $pago->prestamo->inversionista->apellido }}
                        </td>
                    </tr>
                    <tr>
                        <th>Monto Préstamo:</th>
                        <td><strong>S/ {{ number_format($pago->prestamo->monto_prestamo, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Total Cuotas:</th>
                        <td>{{ $pago->prestamo->nro_total_cuotas }} cuotas</td>
                    </tr>
                    <tr>
                        <th>Frecuencia:</th>
                        <td>{{ ucfirst($pago->prestamo->frecuencia_pago) }}</td>
                    </tr>
                    <tr>
                        <th>Estado Préstamo:</th>
                        <td>
                            <span class="badge badge-{{ $pago->prestamo->estado === 'activo' ? 'success' : 'warning' }}">
                                {{ ucfirst($pago->prestamo->estado) }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Información del Pago --}}
    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-money-bill-wave"></i> Detalle de la Cuota</h3>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="150">Cuota Número:</th>
                        <td><span class="badge badge-info badge-lg">{{ $pago->nro_cuota }}</span></td>
                    </tr>
                    <tr>
                        <th>Fecha Programada:</th>
                        <td>{{ $pago->fecha_programada ? $pago->fecha_programada->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Monto Programado:</th>
                        <td><strong>S/ {{ number_format($pago->monto_programado, 2) }}</strong></td>
                    </tr>
                    <tr>
                        <th>Interés:</th>
                        <td>S/ {{ number_format($pago->interes, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Amortización:</th>
                        <td>S/ {{ number_format($pago->amortizacion, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Saldo Pendiente:</th>
                        <td>S/ {{ number_format($pago->saldo_capital_pendiente, 2) }}</td>
                    </tr>
                    
                    @if($pago->dias_atraso > 0)
                        <tr class="table-danger">
                            <th>Días de Mora:</th>
                            <td><strong class="text-danger">{{ $pago->dias_atraso }} días</strong></td>
                        </tr>
                        <tr class="table-danger">
                            <th>Interés Moratorio:</th>
                            <td><strong class="text-danger">S/ {{ number_format($pago->interes_moratorio, 2) }}</strong></td>
                        </tr>
                        @if($pago->cargo_mora_fijo > 0)
                        <tr class="table-danger">
                            <th>Cargo Fijo Mora:</th>
                            <td><strong class="text-danger">S/ {{ number_format($pago->cargo_mora_fijo, 2) }}</strong></td>
                        </tr>
                        @endif
                        <tr class="table-danger">
                            <th>Total Mora:</th>
                            <td><strong class="text-danger">S/ {{ number_format($pago->total_mora, 2) }}</strong></td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ====================================================================
    SISTEMA DE TABS
==================================================================== --}}
@if(in_array($pago->estado, ['pagado', 'exonerado']))
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            
            {{-- ====== NAV TABS ====== --}}
            <div class="card-header p-0">
                <ul class="nav nav-tabs" id="pago-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" 
                           id="tab-info-pago-tab" 
                           data-toggle="tab" 
                           href="#tab-info-pago" 
                           role="tab">
                            <i class="fas fa-check-circle"></i> Información del Pago Realizado
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" 
                           id="tab-archivos-tab" 
                           data-toggle="tab" 
                           href="#tab-archivos" 
                           role="tab">
                            <i class="fas fa-paperclip"></i> Archivos Relacionados
                            @if($pago->archivos && $pago->archivos->count() > 0)
                                <span class="badge badge-success">{{ $pago->archivos->count() }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>

            {{-- ====== CONTENIDO DE LAS PESTAÑAS ====== --}}
            <div class="tab-content p-3" id="pago-tabs-content">
                
                {{-- ===== TAB 1: INFORMACIÓN DEL PAGO REALIZADO ===== --}}
                <div class="tab-pane fade show active" id="tab-info-pago" role="tabpanel">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="info-box bg-success">
                                <span class="info-box-icon"><i class="fas fa-money-bill"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Monto Pagado</span>
                                    <span class="info-box-number">S/ {{ number_format($pago->monto_pagado ?? 0, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="info-box bg-warning">
                                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Monto Pendiente</span>
                                    <span class="info-box-number">S/ {{ number_format($pago->monto_pendiente ?? 0, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="info-box bg-info">
                                <span class="info-box-icon"><i class="fas fa-calendar"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Fecha de Pago</span>
                                    <span class="info-box-number">{{ $pago->fecha_pagada ? $pago->fecha_pagada->format('d/m/Y') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="info-box bg-primary">
                                <span class="info-box-icon"><i class="fas fa-credit-card"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Método</span>
                                    <span class="info-box-number text-sm">{{ ucfirst($pago->metodo_pago ?? 'N/A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Tipo de Pago:</th>
                            <td>
                                <span class="badge badge-{{ $pago->tipo_pago === 'completo' ? 'success' : 'warning' }}">
                                    {{ ucfirst($pago->tipo_pago ?? 'N/A') }}
                                </span>
                            </td>
                        </tr>
                        @if($pago->nro_comprobante)
                        <tr>
                            <th>Nro. Comprobante:</th>
                            <td><strong>{{ $pago->nro_comprobante }}</strong></td>
                        </tr>
                        @endif
                        @if($pago->observaciones)
                        <tr>
                            <th>Observaciones:</th>
                            <td>{{ $pago->observaciones }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Registrado por:</th>
                            <td>{{ $pago->usuarioModifico->name ?? 'Sistema' }}</td>
                        </tr>
                        <tr>
                            <th>Fecha de Registro:</th>
                            <td>{{ $pago->updated_at ? $pago->updated_at->format('d/m/Y H:i:s') : '-' }}</td>
                        </tr>
                    </table>
                </div>

                {{-- ===== TAB 2: ARCHIVOS RELACIONADOS ===== --}}
                <div class="tab-pane fade" id="tab-archivos" role="tabpanel">
                    
                    @if($pago->archivos && $pago->archivos->count() > 0)
                        {{-- Grid de archivos --}}
                        <div class="row">
                            @foreach($pago->archivos as $archivo)
                                <div class="col-md-3 col-sm-4 col-6 mb-3">
                                    <div class="card h-100 shadow-sm">
                                        @if($archivo->tipo === 'imagen')
                                            {{-- Preview de imagen --}}
                                            <img src="{{ asset('storage/' . $archivo->ruta) }}" 
                                                 class="card-img-top" 
                                                 style="height: 200px; object-fit: cover; cursor: pointer;"
                                                 alt="{{ $archivo->nombre }}"
                                                 onclick="verImagenCompleta('{{ asset('storage/' . $archivo->ruta) }}', '{{ $archivo->nombre }}')">
                                        @else
                                            {{-- Icono para documentos --}}
                                            <div class="card-body text-center p-4">
                                                <i class="{{ $archivo->icono }}" style="font-size: 4rem;"></i>
                                            </div>
                                        @endif
                                        
                                        <div class="card-footer bg-light">
                                            <p class="mb-1 small text-truncate" title="{{ $archivo->nombre }}">
                                                <strong>{{ $archivo->nombre }}</strong>
                                            </p>
                                            <p class="mb-2 text-muted small">
                                                <i class="fas fa-hdd"></i> {{ $archivo->tamanio_formateado }}
                                            </p>
                                            
                                            <div class="btn-group btn-block">
                                                @if($archivo->tipo === 'imagen')
                                                    <a href="{{ asset('storage/' . $archivo->ruta) }}" 
                                                       class="btn btn-sm btn-info" 
                                                       target="_blank"
                                                       title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endif
                                                
                                                <a href="{{ asset('storage/' . $archivo->ruta) }}" 
                                                   class="btn btn-sm btn-primary" 
                                                   download="{{ $archivo->nombre }}"
                                                   title="Descargar">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                
                                                @if($pago->estado === 'pagado')
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger" 
                                                        onclick="eliminarArchivo({{ $archivo->id }}, '{{ $archivo->nombre }}')"
                                                        title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Botón para subir más archivos --}}
                        @if($pago->estado === 'pagado')
                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalSubirArchivos">
                                <i class="fas fa-cloud-upload-alt"></i> Subir más archivos
                            </button>
                        </div>
                        @endif
                    @else
                        {{-- No hay archivos --}}
                        <div class="text-center p-5">
                            <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay archivos relacionados</h5>
                            <p class="text-muted">Aún no se han subido archivos para este pago.</p>
                            
                            @if($pago->estado === 'pagado')
                            <button type="button" class="btn btn-primary mt-3" data-toggle="modal" data-target="#modalSubirArchivos">
                                <i class="fas fa-cloud-upload-alt"></i> Subir archivos
                            </button>
                            @endif
                        </div>
                    @endif
                    
                </div>

            </div> {{-- /tab-content --}}
        </div>
    </div>
</div>
@endif

{{-- Botones de Acción --}}
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center">
                @if(in_array($pago->estado, ['pendiente']))
                    <a href="{{ route('admin.pagos.create', [$pago->prestamo_id, $pago->id]) }}" 
                       class="btn btn-success btn-lg">
                        <i class="fas fa-dollar-sign"></i> Registrar Pago
                    </a>
                @endif

                @if($pago->estado === 'pagado')
                    <a href="{{ route('admin.pagos.comprobante', $pago->id) }}" 
                       class="btn btn-primary btn-lg" 
                       target="_blank">
                        <i class="fas fa-file-invoice"></i> Ver Comprobante
                    </a>

                    <button type="button" 
                            class="btn btn-danger btn-lg" 
                            data-toggle="modal" 
                            data-target="#modalAnular">
                        <i class="fas fa-ban"></i> Anular Pago
                    </button>
                @endif

                <a href="{{ route('admin.prestamos.show', $pago->prestamo_id) }}" 
                   class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Volver al Préstamo
                </a>

                <a href="{{ route('admin.pagos.index') }}" 
                   class="btn btn-info btn-lg">
                    <i class="fas fa-list"></i> Lista de Pagos
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Modal Subir Archivos --}}
<div class="modal fade" id="modalSubirArchivos" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title"><i class="fas fa-cloud-upload-alt"></i> Subir Archivos</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.pagos.archivos.subir', $pago->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  id="formSubirArchivos">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="archivos">Seleccionar archivos</label>
                        <div class="custom-file">
                            <input type="file" 
                                   class="custom-file-input" 
                                   id="archivos" 
                                   name="archivos[]" 
                                   multiple
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                                   onchange="mostrarArchivosSeleccionados(this)">
                            <label class="custom-file-label" for="archivos">Seleccionar archivos...</label>
                        </div>
                        <small class="form-text text-muted">
                            Formatos permitidos: JPG, PNG, PDF, Word, Excel (máx. 5MB cada uno)
                        </small>
                    </div>
                    
                    {{-- Preview de archivos seleccionados --}}
                    <div id="preview-archivos-modal" class="row mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Subir Archivos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Anular Pago --}}
<div class="modal fade" id="modalAnular" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title"><i class="fas fa-ban"></i> Anular Pago</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('admin.pagos.anular', $pago->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Advertencia:</strong> Esta acción no se puede deshacer.
                    </div>
                    
                    <p><strong>¿Está seguro de anular este pago?</strong></p>
                    <ul>
                        <li>Cuota: #{{ $pago->nro_cuota }}</li>
                        <li>Monto pagado: S/ {{ number_format($pago->monto_pagado ?? 0, 2) }}</li>
                        <li>Fecha: {{ $pago->fecha_pagada ? $pago->fecha_pagada->format('d/m/Y') : '-' }}</li>
                    </ul>

                    <div class="form-group">
                        <label for="observacion">Motivo de anulación:</label>
                        <textarea name="observacion" 
                                  id="observacion" 
                                  class="form-control" 
                                  rows="3" 
                                  required
                                  placeholder="Ingrese el motivo de la anulación..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban"></i> Confirmar Anulación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Ver Imagen Completa --}}
<div class="modal fade" id="modalVerImagen" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-dark">
                <h5 class="modal-title text-white" id="modalVerImagenTitulo">
                    <i class="fas fa-image"></i> Ver Imagen
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center p-0" style="background: #000;">
                <img id="imagenCompleta" src="" alt="" style="max-width: 100%; max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

@stop

{{-- ====================================================================
    SECCIÓN CSS
==================================================================== --}}
@section('css')
<style>

/* ===============================
   TABS – ESTILO ADMINLTE MODERNO
================================ */

/* Contenedor del header */
.card-info .card-header {
    background: linear-gradient(135deg, #17a2b8, #138496);
}

/* Barra de tabs */
.card-info .nav-tabs {
    border-bottom: none;
    padding: 6px 6px 0 6px;
}

/* Tabs normales */
.card-info .nav-tabs .nav-link {
    color: rgba(255,255,255,0.9);
    background-color: rgba(255,255,255,0.15);
    border: none;
    margin-right: 6px;
    border-radius: 6px 6px 0 0;
    padding: 10px 18px;
    font-weight: 500;
    transition: all 0.25s ease;
}

/* Hover */
.card-info .nav-tabs .nav-link:hover {
    background-color: rgba(255,255,255,0.25);
    color: #ffffff;
}

/* TAB ACTIVO */
.card-info .nav-tabs .nav-link.active {
    background-color: #ffffff;
    color: #138496;
    font-weight: 600;
    box-shadow: 0 -2px 6px rgba(0,0,0,0.12);
}

/* Badge dentro del tab */
.card-info .nav-tabs .nav-link .badge {
    margin-left: 6px;
}

/* Contenido del tab */
.card-info .tab-content {
    background-color: #ffffff;
    border: 1px solid #17a2b8;
    border-top: none;
    border-radius: 0 0 6px 6px;
}


/* Estilos para las cards de archivos */
.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15) !important;
}

/* Cursor pointer para imágenes */
img[onclick] {
    cursor: pointer;
}

/* Hover effect en botones */
.btn-group .btn {
    transition: all 0.2s ease;
}

.btn-group .btn:hover {
    transform: scale(1.05);
}
</style>
@stop

{{-- ====================================================================
    SECCIÓN JAVASCRIPT
==================================================================== --}}
@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/**
 * Ver imagen en tamaño completo
 */
function verImagenCompleta(url, nombre) {
    $('#imagenCompleta').attr('src', url);
    $('#modalVerImagenTitulo').html('<i class="fas fa-image"></i> ' + nombre);
    $('#modalVerImagen').modal('show');
}

/**
 * Mostrar archivos seleccionados en modal
 */
function mostrarArchivosSeleccionados(input) {
    const preview = document.getElementById('preview-archivos-modal');
    const files = input.files;
    const label = input.nextElementSibling;
    
    if (files.length === 0) {
        preview.innerHTML = '';
        label.textContent = 'Seleccionar archivos...';
        return;
    }
    
    // Actualizar label
    label.textContent = files.length + ' archivo(s) seleccionado(s)';
    
    // Limpiar preview
    preview.innerHTML = '';
    
    // Crear preview para cada archivo
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const size = (file.size / 1024 / 1024).toFixed(2);
        
        const col = document.createElement('div');
        col.className = 'col-md-2 col-sm-4 col-6 mb-3';
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                col.innerHTML = `
                    <div class="card h-100">
                        <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                        <div class="card-body p-2">
                            <p class="mb-1 small text-truncate" title="${file.name}">
                                <i class="fas fa-image text-info"></i> ${file.name}
                            </p>
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                                ${size} MB
                            </p>
                        </div>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            let icon = 'fa-file text-secondary';
            if (file.type === 'application/pdf') {
                icon = 'fa-file-pdf text-danger';
            } else if (file.type.includes('word')) {
                icon = 'fa-file-word text-primary';
            } else if (file.type.includes('excel')) {
                icon = 'fa-file-excel text-success';
            }
            
            col.innerHTML = `
                <div class="card h-100">
                    <div class="card-body text-center p-3">
                        <i class="fas ${icon}" style="font-size: 3rem;"></i>
                        <p class="mb-1 small text-truncate mt-2" title="${file.name}">
                            ${file.name}
                        </p>
                        <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                            ${size} MB
                        </p>
                    </div>
                </div>
            `;
        }
        
        preview.appendChild(col);
    }
}

/**
 * Eliminar archivo
 */
function eliminarArchivo(archivoId, nombreArchivo) {
    Swal.fire({
        title: '¿Eliminar archivo?',
        html: `¿Está seguro de eliminar el archivo <strong>${nombreArchivo}</strong>?<br>Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '<i class="fas fa-trash"></i> Sí, eliminar',
        cancelButtonText: '<i class="fas fa-times"></i> Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Crear formulario y enviarlo
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/pagos/{{ $pago->id }}/archivos/${archivoId}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@stop
