@extends('adminlte::page')

@section('title', 'Registrar Pago')

@section('content_header')
    <h4><i class="fas fa-dollar-sign"></i> Registrar Pago - Cuota #{{ $pago->nro_cuota }}</h4>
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

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle"></i> <strong>Errores:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

{{-- Información del Préstamo --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Información del Préstamo</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Préstamo:</strong> {{ $prestamo->codigo }}</p>
                        <p><strong>Cliente:</strong> {{ $prestamo->cliente->nombre }} {{ $prestamo->cliente->apellido }}</p>
                        <p><strong>Documento:</strong> {{ $prestamo->cliente->tipo_documento }}: {{ $prestamo->cliente->nro_documento }}</p>
                        <p><strong>Monto Préstamo:</strong> S/ {{ number_format($prestamo->monto_prestamo, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Inversionista:</strong> {{ $prestamo->inversionista->nombre }} {{ $prestamo->inversionista->apellido }}</p>
                        <p><strong>Cuotas Totales:</strong> {{ $prestamo->nro_total_cuotas }}</p>
                        <p><strong>Frecuencia:</strong> {{ ucfirst($prestamo->frecuencia_pago) }}</p>
                        <p><strong>Estado:</strong> 
                            <span class="badge badge-{{ $prestamo->estado === 'activo' ? 'success' : 'warning' }}">
                                {{ ucfirst($prestamo->estado) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Información de la Cuota --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-receipt"></i> Detalle de la Cuota #{{ $pago->nro_cuota }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-info"><i class="fas fa-calendar"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Fecha Programada</span>
                                <span class="info-box-number">{{ $pago->fecha_programada->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-primary"><i class="fas fa-money-bill-wave"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Monto Programado</span>
                                <span class="info-box-number">S/ {{ number_format($pago->monto_programado, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-warning"><i class="fas fa-exclamation-triangle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Mora ({{ $pago->dias_atraso }} días)</span>
                                <span class="info-box-number text-danger">S/ {{ number_format($pago->total_mora, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-success"><i class="fas fa-calculator"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total a Pagar</span>
                                <span class="info-box-number text-success">S/ {{ number_format($pago->monto_total_a_pagar, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if($pago->esta_vencido)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Cuota Vencida:</strong> Esta cuota tiene {{ $pago->dias_atraso }} día(s) de mora.
                        Se aplicará un recargo de S/ {{ number_format($pago->total_mora, 2) }}
                    </div>
                @endif

                <table class="table table-bordered mt-3">
                    <tr>
                        <th width="200">Interés:</th>
                        <td>S/ {{ number_format($pago->interes, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Amortización:</th>
                        <td>S/ {{ number_format($pago->amortizacion, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Saldo Capital Pendiente:</th>
                        <td>S/ {{ number_format($pago->saldo_capital_pendiente, 2) }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ====================================================================
    FORMULARIO CON TABS
==================================================================== --}}
<form action="{{ route('admin.pagos.store', [$prestamo->id, $pago->id]) }}" 
      method="POST" 
      id="form_pago" 
      enctype="multipart/form-data">
    @csrf

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                
                {{-- ====== NAV TABS ====== --}}
                <div class="card-header p-0">
                    <ul class="nav nav-tabs" id="pago-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" 
                               id="tab-datos-tab" 
                               data-toggle="tab" 
                               href="#tab-datos" 
                               role="tab">
                                <i class="fas fa-money-check-alt"></i> Datos del Pago
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" 
                               id="tab-archivos-tab" 
                               data-toggle="tab" 
                               href="#tab-archivos" 
                               role="tab">
                                <i class="fas fa-cloud-upload-alt"></i> Archivos Relacionados
                                <small class="text-muted">(opcional)</small>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ====== CONTENIDO DE LAS PESTAÑAS ====== --}}
                <div class="tab-content p-3" id="pago-tabs-content">
                    
                    {{-- ===== TAB 1: DATOS DEL PAGO ===== --}}
                    <div class="tab-pane fade show active" id="tab-datos" role="tabpanel">
                        <div class="row">
                            {{-- Tipo de Pago --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tipo_pago">Tipo de Pago <span class="text-danger">*</span></label>
                                    <select name="tipo_pago" id="tipo_pago" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="completo" selected>Pago Completo</option>
                                        {{--  <option value="parcial">Pago Parcial</option> --}}  
                                    </select>
                                    @error('tipo_pago')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Monto Pagado --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="monto_pagado">Monto Pagado <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">S/</span>
                                        </div>
                                        <input type="number" 
                                               step="0.01" 
                                               class="form-control" 
                                               name="monto_pagado" 
                                               id="monto_pagado"
                                               value="{{ old('monto_pagado', number_format($pago->monto_total_a_pagar, 2, '.', '')) }}"
                                               required>
                                    </div>
                                    @error('monto_pagado')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                    <small class="text-muted">Total a pagar: S/ {{ number_format($pago->monto_total_a_pagar, 2) }}</small>
                                </div>
                            </div>

                            {{-- Fecha de Pago --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_pagada">Fecha de Pago <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                        <input type="date" 
                                               class="form-control" 
                                               name="fecha_pagada" 
                                               id="fecha_pagada"
                                               value="{{ old('fecha_pagada', now()->format('Y-m-d')) }}"
                                               required>
                                    </div>
                                    @error('fecha_pagada')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Método de Pago --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="metodo_pago">Método de Pago <span class="text-danger">*</span></label>
                                    <select name="metodo_pago" id="metodo_pago" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="transferencia">Transferencia Bancaria</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                    @error('metodo_pago')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- Nro Comprobante --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nro_comprobante">Nro. Comprobante/Referencia</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                                        </div>
                                        <input type="text" 
                                               class="form-control" 
                                               name="nro_comprobante" 
                                               id="nro_comprobante"
                                               value="{{ old('nro_comprobante') }}"
                                               placeholder="Ej: TRANS-001, CHQ-12345">
                                    </div>
                                    @error('nro_comprobante')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Observaciones --}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="observaciones">Observaciones</label>
                                    <textarea class="form-control" 
                                              name="observaciones" 
                                              id="observaciones" 
                                              rows="3"
                                              placeholder="Ingrese observaciones adicionales...">{{ old('observaciones') }}</textarea>
                                    @error('observaciones')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== TAB 2: ARCHIVOS RELACIONADOS ===== --}}
                    <div class="tab-pane fade" id="tab-archivos" role="tabpanel">
                        <div class="form-group">
                            <label for="archivos">
                                <i class="fas fa-cloud-upload-alt"></i> Seleccionar Archivos
                                <small class="text-muted">(Comprobantes, vouchers, recibos, etc.)</small>
                            </label>
                            
                            {{-- Área de carga drag & drop --}}
                            <div class="text-center p-5 border-2 border-dashed rounded" 
                                 style="background: #f8f9fa; cursor: pointer; border: 2px dashed #dee2e6;"
                                 onclick="document.getElementById('archivos').click()">
                                <i class="fas fa-cloud-upload-alt fa-4x text-primary mb-3"></i>
                                <h5 class="mb-2">Arrastra archivos aquí o haz clic para seleccionar</h5>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-info-circle"></i> 
                                    Formatos permitidos: JPG, PNG, PDF, Word, Excel
                                </p>
                                <small class="text-muted">Máximo 10 archivos, 5MB cada uno</small>
                            </div>
                            
                            {{-- Input file oculto --}}
                            <input type="file" 
                                   class="d-none" 
                                   id="archivos" 
                                   name="archivos[]" 
                                   multiple
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                                   onchange="mostrarArchivosConPreview(this)">
                            
                            <small class="form-text text-muted">
                                <i class="fas fa-lightbulb"></i> 
                                <strong>Tip:</strong> Puedes subir comprobantes de pago, vouchers, recibos o cualquier documento de respaldo.
                            </small>
                        </div>
                        
                        {{-- Preview de archivos seleccionados --}}
                        <div id="preview-archivos" class="row mt-4"></div>
                        
                        {{-- Mensaje si no hay archivos --}}
                        <div id="no-archivos-mensaje" class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            No se han seleccionado archivos. Los archivos son opcionales al registrar el pago.
                        </div>
                    </div>

                </div> {{-- /tab-content --}}

                {{-- ====== BOTONES DE ACCIÓN ====== --}}
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-success btn-lg btn-block">
                                <i class="fas fa-check"></i> Registrar Pago
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.prestamos.show', $prestamo->id) }}" class="btn btn-secondary btn-lg btn-block">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</form>

@stop

{{-- ====================================================================
    SECCIÓN CSS
==================================================================== --}}
@section('css')
<style>
/* Estilos para los tabs */
.nav-tabs .nav-link {
    color: #495057;
    border: none;
    border-bottom: 3px solid transparent;
    font-weight: 500;
}

.nav-tabs .nav-link:hover {
    border-color: transparent;
    border-bottom-color: #dee2e6;
}

/*
.nav-tabs .nav-link.active {
    color: #28a745;
    border-color: transparent;
    border-bottom-color: #28a745;
    background-color: transparent;
}
*/

/* ===============================
   TABS ESTILO MODERNO
================================ */

.nav-tabs {
    background-color: #28a745; /* verde card-success */
    padding: 6px 6px 0 6px;
    border-bottom: none;
}

/* Tabs normales */
.nav-tabs .nav-link {
    color: #e9f7ef;
    background-color: rgba(255,255,255,0.15);
    border: none;
    margin-right: 6px;
    border-radius: 6px 6px 0 0;
    padding: 10px 18px;
    font-weight: 500;
    transition: all 0.25s ease;
}

/* Hover */
.nav-tabs .nav-link:hover {
    background-color: rgba(255,255,255,0.25);
    color: #ffffff;
}

/* TAB ACTIVO */
.nav-tabs .nav-link.active {
    background-color: #ffffff;
    color: #198754;
    font-weight: 600;
    box-shadow: 0 -2px 6px rgba(0,0,0,0.08);
}

/* ÍCONOS */
.nav-tabs .nav-link i {
    margin-right: 6px;
}

/* Contenido del tab */
.tab-content {
    background-color: #ffffff;
    border: 1px solid #28a745;
    border-top: none;
    padding: 20px;
    border-radius: 0 0 6px 6px;
}

/* ================= */
/* Estilos para el área de drag & drop */
.border-dashed {
    border-style: dashed !important;
}

.border-2 {
    border-width: 2px !important;
}

/* Hover effect en el área de carga */
[onclick*="getElementById('archivos')"] {
    transition: all 0.3s ease;
}

[onclick*="getElementById('archivos')"]:hover {
    background-color: #e9ecef !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Estilos para las cards de preview */
#preview-archivos .card {
    transition: transform 0.2s ease;
}

#preview-archivos .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15) !important;
}

/* Animación para los archivos */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

#preview-archivos .col-md-2 {
    animation: slideIn 0.3s ease;
}
</style>
@stop

{{-- ====================================================================
    SECCIÓN JAVASCRIPT
==================================================================== --}}
@section('js')
<script>
$(document).ready(function() {
    // Actualizar monto según tipo de pago
    $('#tipo_pago').on('change', function() {
        const tipoPago = $(this).val();
        const montoTotal = {{ $pago->monto_total_a_pagar }};
        
        if (tipoPago === 'completo') {
            $('#monto_pagado').val(montoTotal.toFixed(2));
        } else if (tipoPago === 'parcial') {
            $('#monto_pagado').val('');
            $('#monto_pagado').focus();
        }
    });

    // Confirmación antes de enviar
    $('#form_pago').on('submit', function(e) {
        const monto = parseFloat($('#monto_pagado').val());
        const montoTotal = {{ $pago->monto_total_a_pagar }};
        const tipoPago = $('#tipo_pago').val();
        
        const mensaje = '¿Confirma el registro del pago?\n\n' +
                       'Cuota: #{{ $pago->nro_cuota }}\n' +
                       'Tipo: ' + (tipoPago === 'completo' ? 'Completo' : 'Parcial') + '\n' +
                       'Monto: S/ ' + monto.toFixed(2);
        
        if (!confirm(mensaje)) {
            e.preventDefault();
        }
    });
});

/**
 * Mostrar preview de archivos seleccionados
 */
function mostrarArchivosConPreview(input) {
    const preview = document.getElementById('preview-archivos');
    const noArchivos = document.getElementById('no-archivos-mensaje');
    const files = input.files;
    
    // Si no hay archivos, limpiar y mostrar mensaje
    if (files.length === 0) {
        preview.innerHTML = '';
        if (noArchivos) {
            noArchivos.style.display = 'block';
        }
        return;
    }
    
    // Ocultar mensaje de "no archivos"
    if (noArchivos) {
        noArchivos.style.display = 'none';
    }
    
    // Limpiar preview anterior
    preview.innerHTML = '';
    
    // Crear preview para cada archivo
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const size = (file.size / 1024 / 1024).toFixed(2);
        
        const col = document.createElement('div');
        col.className = 'col-md-2 col-sm-4 col-6 mb-3';
        
        // Si es imagen, mostrar preview
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                col.innerHTML = `
                    <div class="card h-100 shadow-sm">
                        <img src="${e.target.result}" 
                             class="card-img-top" 
                             style="height: 120px; object-fit: cover;"
                             alt="${file.name}">
                        <div class="card-body p-2">
                            <p class="mb-1 small text-truncate" 
                               style="font-size: 0.75rem;" 
                               title="${file.name}">
                                <i class="fas fa-image text-info"></i> ${file.name}
                            </p>
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                                <i class="fas fa-weight-hanging"></i> ${size} MB
                            </p>
                        </div>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            // Si es PDF u otro documento
            let icon = 'fa-file text-secondary';
            let iconColor = 'text-secondary';
            
            if (file.type === 'application/pdf') {
                icon = 'fa-file-pdf text-danger';
                iconColor = 'text-danger';
            } else if (file.type.includes('word')) {
                icon = 'fa-file-word text-primary';
                iconColor = 'text-primary';
            } else if (file.type.includes('excel') || file.type.includes('spreadsheet')) {
                icon = 'fa-file-excel text-success';
                iconColor = 'text-success';
            }
            
            col.innerHTML = `
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-3">
                        <i class="fas ${icon}" style="font-size: 3rem;"></i>
                        <p class="mb-1 small text-truncate mt-3" 
                           style="font-size: 0.75rem;" 
                           title="${file.name}">
                            ${file.name}
                        </p>
                        <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                            <i class="fas fa-weight-hanging"></i> ${size} MB
                        </p>
                    </div>
                </div>
            `;
        }
        
        preview.appendChild(col);
    }
    
    // Agregar información adicional
    const infoDiv = document.createElement('div');
    infoDiv.className = 'col-12 mt-2';
    infoDiv.innerHTML = `
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> 
            <strong>${files.length}</strong> archivo(s) seleccionado(s). 
            Se subirán al registrar el pago.
        </div>
    `;
    preview.appendChild(infoDiv);
}
</script>
@stop
