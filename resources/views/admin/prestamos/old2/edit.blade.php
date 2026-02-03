@extends('adminlte::page')

@section('content_header')
    <h4>Editar Préstamo</h4>
@stop

@section('content')


{{-- Agregar esta línea --}}
@include('admin.prestamos._alerta_edicion_bloqueada', ['prestamo' => $prestamo])

<form action="{{ route('admin.prestamos.update', $prestamo->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Card: Datos del Cliente e Inversionista --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Información: Empresario - Inversionista</h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- COLUMNA CLIENTE --}}
                        <div class="col-md-6">
                            <div class="border border-info rounded p-3">
                                <div class="form-group">
                                    <label for="cliente_id">
                                        <i class="fas fa-id-card"></i> Búsqueda del Empresario <span class="text-danger">*</span>
                                    </label>
                                    <select name="cliente_id" id="cliente_id" class="form-control select2" required>
                                        <option value="">Busque cliente...</option>
                                        @foreach($clientes as $cliente)
                                            <option value="{{$cliente->id}}" {{ $prestamo->cliente_id == $cliente->id ? 'selected' : '' }}>
                                                {{$cliente->nro_documento.' - '.$cliente->apellido.', '.$cliente->nombre}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cliente_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Información del Cliente --}}
                                <div id="contenido_cliente" style="display: {{ $prestamo->cliente ? 'block' : 'none' }};">
                                    <div class="alert alert-info mb-3" style="background-color: #17a2b8; color: white; border: none;">
                                        <i class="fas fa-info-circle"></i> <strong>Cliente seleccionado</strong>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="nro_documento_cliente">Nro de Documento</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nro_documento_cliente" 
                                                           value="{{ $prestamo->cliente->nro_documento ?? '' }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="nombres_cliente">Nombres</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nombres_cliente" 
                                                           value="{{ ($prestamo->cliente->nombre ?? '') . ' ' . ($prestamo->cliente->apellido ?? '') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- COLUMNA INVERSIONISTA --}}
                        <div class="col-md-6">
                            <div class="border border-info rounded p-3">
                                <div class="form-group">
                                    <label for="inversionista_id">
                                        <i class="fas fa-hand-holding-usd"></i> Búsqueda del Inversionista <span class="text-danger">*</span>
                                    </label>
                                    <select name="inversionista_id" id="inversionista_id" class="form-control select2" required>
                                        <option value="">Busque inversionista...</option>
                                        @foreach($inversionistas as $inversionista)
                                            <option value="{{$inversionista->id}}" {{ $prestamo->inversionista_id == $inversionista->id ? 'selected' : '' }}>
                                                {{$inversionista->nro_documento.' - '.$inversionista->apellido.', '.$inversionista->nombre}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('inversionista_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Información del Inversionista --}}
                                <div id="contenido_inversionista" style="display: {{ $prestamo->inversionista ? 'block' : 'none' }};">
                                    <div class="alert alert-info mb-3" style="background-color: #17a2b8; color: white; border: none;">
                                        <i class="fas fa-info-circle"></i> <strong>Inversionista seleccionado</strong>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="nro_documento_inversionista">Nro de Documento</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nro_documento_inversionista" 
                                                           value="{{ $prestamo->inversionista->nro_documento ?? '' }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="nombres_inversionista">Nombres</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nombres_inversionista" 
                                                           value="{{ ($prestamo->inversionista->nombre ?? '') . ' ' . ($prestamo->inversionista->apellido ?? '') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Preloader elegante --}}
    <div id="loading_overlay" style="display: none;">
        <div class="overlay-content">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Cargando...</span>
            </div>
            <p class="mt-2 text-muted" id="loading_message">
                Cargando información...
            </p>
        </div>
    </div>

    {{-- Card: Datos del Préstamo --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos del préstamo</h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- Tipo de Préstamo --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tipo_prestamo_id">Tipo de Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file-contract"></i></span>
                                    </div>
                                    <select name="tipo_prestamo_id" id="tipo_prestamo_id" class="form-control" required>
                                        <option value="">Seleccione tipo...</option>
                                        @foreach($tiposPrestamo as $tipo)
                                            <option value="{{$tipo->id}}" {{ $prestamo->tipo_prestamo_id == $tipo->id ? 'selected' : '' }}>
                                                {{$tipo->metodo_calculo}} 
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('tipo_prestamo_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- ⭐ FRECUENCIA DE PAGO (Select Dependiente) ⭐ --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="frecuencia_pago">Tipo de Periodo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                    </div>
                                    <select name="frecuencia_pago" id="frecuencia_pago" class="form-control" required>
                                        <option value="">Cargando...</option>
                                    </select>
                                </div>
                                @error('frecuencia_pago')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Las opciones dependen del tipo de préstamo seleccionado
                                </small>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="monto_prestamo">Monto del Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-comment-dollar"></i></span>
                                    </div>
                                    <input type="number" step="0.01" class="form-control" name="monto_prestamo" 
                                           id="monto_prestamo" value="{{ old('monto_prestamo', $prestamo->monto_prestamo) }}" 
                                           placeholder="0.00" required>
                                </div>
                                @error('monto_prestamo')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="tasa_interes">% Tasa <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" class="form-control" name="tasa_interes" 
                                           id="tasa_interes" value="{{ old('tasa_interes', $prestamo->tasa_interes) }}" 
                                           placeholder="0.00">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-percentage"></i></span>
                                    </div>
                                </div>
                                @error('tasa_interes')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="nro_total_cuotas">Número de Cuotas <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="nro_total_cuotas" 
                                           id="nro_total_cuotas" value="{{ old('nro_total_cuotas', $prestamo->nro_total_cuotas) }}" 
                                           placeholder="Ej: 12" required>
                                </div>
                                @error('nro_total_cuotas')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="observaciones">Observaciones</label>
                                <textarea class="form-control" name="observaciones" 
                                        id="observaciones" rows="2"
                                        placeholder="Ingrese observaciones adicionales...">{{ old('observaciones', $prestamo->observaciones) }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="fecha_desembolso">Fecha del Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name="fecha_desembolso" 
                                           id="fecha_desembolso" 
                                           value="{{ old('fecha_desembolso', $prestamo->fecha_desembolso->format('Y-m-d')) }}" required>
                                </div>
                                @error('fecha_desembolso')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 d-flex align-items-center justify-content-center">
                            <button type="button" id="btn_calcular" class="btn btn-info btn-lg mt-3 mt-md-0">
                                <i class="fas fa-calculator"></i> Recalcular Préstamo
                            </button>
                        </div>
                    </div>

                    {{-- Resultados del Cálculo --}}
                    <div id="resultado_calculo" style="display: none;">
                        <hr>
                        <h5 class="text-center mb-3"><i class="fas fa-chart-line"></i> Resumen del Préstamo</h5>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Cuota Mensual</span>
                                        <span class="info-box-number" id="display_cuota">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box bg-success">
                                    <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Interés</span>
                                        <span class="info-box-number" id="display_interes">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box bg-warning">
                                    <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total a Pagar</span>
                                        <span class="info-box-number" id="display_total">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box bg-primary">
                                    <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Frecuencia</span>
                                        <span class="info-box-number" id="display_frecuencia">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TABLA DE AMORTIZACIÓN --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-outline card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-table"></i> Tabla de Amortización (Vista Previa)
                                        </h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive" style="max-height: 500px;">
                                            <table class="table table-sm table-striped table-hover" id="tabla_amortizacion">
                                                <thead class="thead-dark" style="position: sticky; top: 0; z-index: 10;">
                                                    <tr>
                                                        <th class="text-center" width="60">#</th>
                                                        <th class="text-right">Fecha Pago</th>
                                                        <th class="text-right">Saldo Inicial</th>
                                                        <th class="text-right">Interés</th>
                                                        <th class="text-right">Amortización</th>
                                                        <th class="text-right">Cuota</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tbody_amortizacion">
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted">
                                                            <i class="fas fa-info-circle"></i> No hay datos para mostrar
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot class="thead-dark" style="position: sticky; bottom: 0;">
                                                    <tr>
                                                        <th colspan="3" class="text-right">TOTALES:</th>
                                                        <th class="text-right" id="total_intereses">S/ 0.00</th>
                                                        <th class="text-right" id="total_amortizaciones">S/ 0.00</th>
                                                        <th class="text-right" id="total_cuotas">S/ 0.00</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Importante:</strong> Esta es una vista previa. Al guardar, se regenerará la tabla de amortización y se reemplazarán todos los pagos existentes.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Botones de Acción --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-save"></i> Actualizar Préstamo
                        </button>
                        <a href="{{ route('admin.prestamos.index', $prestamo->id) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@stop

@push('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
    /* Select2 Styles */
    .select2-container .select2-selection--single {
        height: 40px !important;
    }
    .select2-selection__rendered {
        line-height: 40px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    /* Loading Overlay */
    #loading_overlay {
        position: relative;
        padding: 30px;
        text-align: center;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 8px;
        margin: 20px 0;
        animation: fadeIn 0.3s ease-in;
    }

    .overlay-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .spinner-border {
        width: 3rem;
        height: 3rem;
        border-width: 0.3rem;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
        from { opacity: 0; max-height: 0; transform: translateY(-20px); }
        to { opacity: 1; max-height: 2000px; transform: translateY(0); }
    }

    #contenido_cliente, #contenido_inversionista, #resultado_calculo {
        animation: slideDown 0.5s ease-out;
    }

    /* Info Box */
    .info-box {
        min-height: 90px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .info-box-number {
        font-weight: bold !important;
        font-size: 1.2rem !important;
    }

    /* Tabla de Amortización */
    #tabla_amortizacion {
        font-size: 0.9rem;
    }

    #tabla_amortizacion thead th {
        background-color: #343a40;
        color: white;
        font-weight: 600;
        border-color: #454d55;
    }

    #tabla_amortizacion tfoot th {
        background-color: #343a40;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    #tabla_amortizacion tbody tr:hover {
        background-color: #f8f9fa;
    }

    #tabla_amortizacion tbody tr:nth-child(5n) {
        background-color: #e9ecef;
        font-weight: 600;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Scrollbar personalizado */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    #frecuencia_pago:disabled {
        background-color: #f4f6f9;
        cursor: not-allowed;
        opacity: 0.7;
    }
    </style>

@endpush

@push('js')

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        // ⭐ VARIABLE GLOBAL: Frecuencia actual del préstamo
        const FRECUENCIA_ACTUAL = '{{ $prestamo->frecuencia_pago }}';
        const TIPO_PRESTAMO_ACTUAL = {{ $prestamo->tipo_prestamo_id }};

        // ============================================
        // MÓDULO: TABLA DE AMORTIZACIÓN
        // ============================================
        const TablaAmortizacionModule = {
            tablaData: [],
            
            renderizar: function(data) {
                this.tablaData = data;
                const tbody = $('#tbody_amortizacion');
                tbody.empty();
                
                if (!data || data.length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="fas fa-info-circle"></i> No hay datos para mostrar
                            </td>
                        </tr>
                    `);
                    return;
                }

                let totalCuotas = 0;
                let totalIntereses = 0;
                let totalAmortizaciones = 0;

                data.forEach((row, index) => {
                    totalCuotas += parseFloat(row.cuota || 0);
                    totalIntereses += parseFloat(row.interes || 0);
                    totalAmortizaciones += parseFloat(row.amortizacion || 0);

                    const tr = $('<tr></tr>');
                    tr.append(`<td class="text-center"><strong>${row.numero || (index + 1)}</strong></td>`);
                    tr.append(`<td class="text-right">${row.fecha_pago || '-'}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.saldo_inicial || 0)}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.interes || 0)}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.amortizacion || 0)}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.cuota || 0)}</td>`);
                    
                    tbody.append(tr);
                });

                $('#total_intereses').text('S/ ' + this.formatNumber(totalIntereses));
                $('#total_amortizaciones').text('S/ ' + this.formatNumber(totalAmortizaciones));
                $('#total_cuotas').text('S/ ' + this.formatNumber(totalCuotas));
            },

            formatNumber: function(num) {
                return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            },

            limpiar: function() {
                this.tablaData = [];
                $('#tbody_amortizacion').html(`
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            <i class="fas fa-info-circle"></i> No hay datos para mostrar
                        </td>
                    </tr>
                `);
                $('#total_cuotas, #total_intereses, #total_amortizaciones').text('S/ 0.00');
            }
        };

        // ============================================
        // MÓDULO: CÁLCULO DE PRÉSTAMO
        // ============================================
        const CalculoPrestamoModule = {
            btnCalcularId: '#btn_calcular',
            resultadoId: '#resultado_calculo',
            
            calcular: function() {
                const montoPrestamo = parseFloat($('#monto_prestamo').val());
                const tipoPrestamo = $('#tipo_prestamo_id').val();
                const nroCuotas = parseInt($('#nro_total_cuotas').val());
                const tasaInteres = parseFloat($('#tasa_interes').val());
                const frecuenciaPago = $('#frecuencia_pago').val();
                const fechaDesembolso = $('#fecha_desembolso').val();

                if (!montoPrestamo || montoPrestamo <= 0) {
                    toastr.warning('Ingrese un monto válido', 'Validación');
                    $('#monto_prestamo').focus();
                    return;
                }

                if (!tipoPrestamo) {
                    toastr.warning('Seleccione un tipo de préstamo', 'Validación');
                    $('#tipo_prestamo_id').focus();
                    return;
                }

                if (!nroCuotas || nroCuotas <= 0) {
                    toastr.warning('Ingrese un número de cuotas válido', 'Validación');
                    $('#nro_total_cuotas').focus();
                    return;
                }

                if (!tasaInteres || tasaInteres <= 0) {
                    toastr.warning('Ingrese una tasa de interés válida', 'Validación');
                    $('#tasa_interes').focus();
                    return;
                }

                if (!frecuenciaPago) {
                    toastr.warning('Seleccione una frecuencia de pago', 'Validación');
                    $('#frecuencia_pago').focus();
                    return;
                }

                $(this.btnCalcularId).prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Calculando...');

                $.ajax({
                    url: "{{ route('admin.prestamos.calcular') }}",
                    type: 'POST',
                    dataType: 'json',
                    timeout: 30000,
                    data: {
                        _token: '{{ csrf_token() }}',
                        monto_prestamo: montoPrestamo,
                        tipo_prestamo_id: tipoPrestamo,
                        //nro_total_cuotas: nroCuotas,
                        nro_cuotas: nroCuotas,
                        tasa_interes: tasaInteres,
                        frecuencia_pago: frecuenciaPago,
                        fecha_desembolso: fechaDesembolso
                    },
                    success: (response) => this.onSuccess(response),
                    error: (xhr, status, error) => this.onError(xhr, status, error)
                });
            },
            
            onSuccess: function(response) {
                $('#display_cuota').text('S/ ' + response.cuota_fija);
                $('#display_interes').text('S/ ' + response.total_interes);
                $('#display_total').text('S/ ' + response.monto_total);
                $('#display_frecuencia').text(response.frecuencia || 'N/A');
                
                if (response.tabla_amortizacion) {
                    TablaAmortizacionModule.renderizar(response.tabla_amortizacion);
                }
                
                $(this.resultadoId).slideDown(400);
                
                $(this.btnCalcularId).prop('disabled', false)
                    .html('<i class="fas fa-calculator"></i> Recalcular Préstamo');
                
                toastr.success('Cálculo realizado correctamente', 'Éxito');
            },
            
            onError: function(xhr, status, error) {
                let errorMsg = 'Error al calcular el préstamo';
                
                if (status === 'timeout') {
                    errorMsg = 'Tiempo de espera excedido';
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                
                toastr.error(errorMsg, 'Error');
                $(this.resultadoId).hide();
                
                $(this.btnCalcularId).prop('disabled', false)
                    .html('<i class="fas fa-calculator"></i> Recalcular Préstamo');
            },
            
            ocultarResultados: function() {
                $(this.resultadoId).hide();
                TablaAmortizacionModule.limpiar();
            }
        };

        // ============================================
        // MÓDULO: UI Controls
        // ============================================
        const UIControls = {
            showLoader: function(message = 'Cargando información...') {
                $('#loading_message').text(message);
                $('#loading_overlay').fadeIn(300);
            },
            
            hideLoader: function() {
                $('#loading_overlay').fadeOut(300);
            },
            
            toggleElement: function(selector, show = true) {
                if (show) {
                    $(selector).slideDown(400);
                } else {
                    $(selector).slideUp(300);
                }
            }
        };
        
        // ============================================
        // MÓDULO: AJAX Requests
        // ============================================
        const AjaxModule = {
            config: {
                timeout: 30000,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
            
            get: function(url, successCallback, errorCallback) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    timeout: this.config.timeout,
                    headers: this.config.headers,
                    success: successCallback,
                    error: errorCallback
                });
            }
        };
        
        // ============================================
        // MÓDULO: Cliente
        // ============================================
        const ClienteModule = {
            containerId: '#contenido_cliente',
            selectId: '#cliente_id',
            
            cargarDatos: function(clienteId) {
                if (!clienteId) {
                    this.limpiarDatos();
                    return;
                }
                
                UIControls.showLoader('Cargando información del cliente...');
                
                const url = '{{url("/admin/prestamos/clientes")}}/' + clienteId;
                
                AjaxModule.get(
                    url,
                    (cliente) => this.onSuccess(cliente),
                    (xhr, status, error) => this.onError(xhr, status, error)
                );
            },
            
            onSuccess: function(cliente) {
                UIControls.hideLoader();
                
                $('#nro_documento_cliente').val(cliente.nro_documento || '');
                $('#nombres_cliente').val((cliente.nombre || '') + ' ' + (cliente.apellido || ''));
                
                UIControls.toggleElement(this.containerId, true);
                
                toastr.success('Datos del cliente cargados correctamente', 'Éxito');
            },
            
            onError: function(xhr, status, error) {
                UIControls.hideLoader();
                toastr.error('No se pudo obtener la información del cliente', 'Error');
            },
            
            limpiarDatos: function() {
                $('#nro_documento_cliente').val('');
                $('#nombres_cliente').val('');
                $(this.containerId).slideUp(300);
            }
        };
        
        // ============================================
        // MÓDULO: Inversionista
        // ============================================
        const InversionistaModule = {
            containerId: '#contenido_inversionista',
            selectId: '#inversionista_id',
            
            cargarDatos: function(inversionistaId) {
                if (!inversionistaId) {
                    this.limpiarDatos();
                    return;
                }
                
                UIControls.showLoader('Cargando información del inversionista...');
                
                const url = '{{url("/admin/prestamos/inversionistas")}}/' + inversionistaId;
                
                AjaxModule.get(
                    url,
                    (inversionista) => this.onSuccess(inversionista),
                    (xhr, status, error) => this.onError(xhr, status, error)
                );
            },
            
            onSuccess: function(inversionista) {
                UIControls.hideLoader();
                
                $('#nro_documento_inversionista').val(inversionista.nro_documento || '');
                $('#nombres_inversionista').val((inversionista.nombre || '') + ' ' + (inversionista.apellido || ''));
                
                UIControls.toggleElement(this.containerId, true);
                
                toastr.success('Datos del inversionista cargados correctamente', 'Éxito');
            },
            
            onError: function(xhr, status, error) {
                UIControls.hideLoader();
                toastr.error('No se pudo obtener la información del inversionista', 'Error');
            },
            
            limpiarDatos: function() {
                $('#nro_documento_inversionista').val('');
                $('#nombres_inversionista').val('');
                $(this.containerId).slideUp(300);
            }
        };

        // ============================================
        // MÓDULO: Selects Dependientes
        // ============================================
        const DependentSelectsModule = {
            cargarFrecuenciasPago: function(tipoPrestamoId, frecuenciaSeleccionar = null) {
                const $frecuencia = $('#frecuencia_pago');
                
                $frecuencia.html('<option value="">Cargando...</option>')
                        .prop('disabled', true);
                
                if (!tipoPrestamoId) {
                    $frecuencia.html('<option value="">Seleccione primero un tipo de préstamo</option>');
                    return;
                }
                
                UIControls.showLoader('Cargando frecuencias de pago...');
                
                const url = '/api/admin/tiposprestamos/'+ tipoPrestamoId +'/obtenerFrecuenciasHabilitadas';
                
                AjaxModule.get(
                    url,
                    (response) => this.onSuccessFrecuencias(response, frecuenciaSeleccionar),
                    (xhr, status, error) => this.onErrorFrecuencias(xhr, status, error)
                );
            },
            
            onSuccessFrecuencias: function(response, frecuenciaSeleccionar) {
                const $frecuencia = $('#frecuencia_pago');
                
                UIControls.hideLoader();
                
                if (!response.success || !response.data || response.data.length === 0) {
                    $frecuencia.html('<option value="">No hay frecuencias disponibles</option>')
                            .prop('disabled', true);
                    
                    toastr.warning('Este tipo de préstamo no tiene frecuencias habilitadas', 'Advertencia');
                    return;
                }
                
                let options = '<option value="">Seleccione tipo...</option>';
                
                response.data.forEach((frecuencia) => {
                    const selected = (frecuenciaSeleccionar && frecuencia.codigo === frecuenciaSeleccionar) ? 'selected' : '';
                    
                    options += '<option value="' + frecuencia.codigo + '" ' +
                            'data-factor-anual="' + frecuencia.factor_anual + '" ' +
                            'data-dias="' + (frecuencia.dias || '') + '" ' +
                            'data-meses="' + (frecuencia.meses || '') + '" ' +
                            'data-codigo="' + frecuencia.codigo + '" ' +
                            selected + '>' +
                            frecuencia.nombre +
                            '</option>';
                });
                
                $frecuencia.html(options)
                        .prop('disabled', false);
                
                toastr.success(response.data.length + ' frecuencias disponibles', 'Éxito');
            },
            
            onErrorFrecuencias: function(xhr, status, error) {
                const $frecuencia = $('#frecuencia_pago');
                
                UIControls.hideLoader();
                
                $frecuencia.html('<option value="">Error al cargar</option>')
                        .prop('disabled', true);
                
                toastr.error('Error al cargar frecuencias de pago', 'Error');
            }
        };

        // ============================================
        // INICIALIZACIÓN Y EVENT LISTENERS
        // ============================================
        $(document).ready(function() {
            // Configuración de Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };
            
            // Inicializar Select2
            $('.select2').select2({
                placeholder: "Seleccione una opción...",
                allowClear: true,
                width: '100%'
            });
            
            // ⭐ CARGAR FRECUENCIAS AL INICIO (con la frecuencia actual del préstamo)
            if (TIPO_PRESTAMO_ACTUAL) {
                DependentSelectsModule.cargarFrecuenciasPago(TIPO_PRESTAMO_ACTUAL, FRECUENCIA_ACTUAL);
            }
            
            // Event: Selección de Cliente
            $('#cliente_id').on('change', function() {
                ClienteModule.cargarDatos($(this).val());
            });
            
            // Event: Selección de Inversionista
            $('#inversionista_id').on('change', function() {
                InversionistaModule.cargarDatos($(this).val());
            });

            // Event: Selección de Tipo de Préstamo
            $('#tipo_prestamo_id').on('change', function() {
                const tipoPrestamoId = $(this).val();
                DependentSelectsModule.cargarFrecuenciasPago(tipoPrestamoId);
                CalculoPrestamoModule.ocultarResultados();
            });
            
            // Event: Cambio en frecuencia de pago
            $('#frecuencia_pago').on('change', function() {
                CalculoPrestamoModule.ocultarResultados();
            });

            // Event: Cambios en campos de cálculo
            $('#monto_prestamo, #nro_total_cuotas, #tasa_interes').on('input', function() {
                CalculoPrestamoModule.ocultarResultados();
            });

            // Event: Botón calcular préstamo
            $(document).on('click', '#btn_calcular', function(e) {
                e.preventDefault();
                CalculoPrestamoModule.calcular();
            });
        });
    </script>

@endpush