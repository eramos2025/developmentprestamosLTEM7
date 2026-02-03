
@extends('adminlte::page')

@section('content_header')
    <div class="row">
        <div class="col-md-6">
            <h4>Préstamos | Datos Registrados</h4>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.prestamos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Listado de Préstamos
            </a>
        </div>
    </div>
@stop

@section('content')


{{-- Mensajes de Sesión --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

{{-- Card: Información General --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle"></i> Información General del Préstamo</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- Estado --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Estado:</label>
                            <div>{!! $prestamo->estado_badge !!}</div>
                        </div>
                    </div>

                    {{-- Tipo de Préstamo --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tipo de Préstamo:</label>
                            <div>{{ $prestamo->tipoPrestamo->nombre }}</div>
                            <small class="text-muted">{{ $prestamo->tipoPrestamo->metodo_calculo }}</small>
                        </div>
                    </div>

                    {{-- Frecuencia --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Frecuencia de Pago:</label>
                            <div>{{ $prestamo->frecuencia_nombre }}</div>
                        </div>
                    </div>

                    {{-- Número de Cuotas --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Número de Cuotas:</label>
                            <div>{{ $prestamo->nro_total_cuotas }}</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- Fechas --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Fecha de Desembolso:</label>
                            <div>{{ $prestamo->fecha_desembolso->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Fecha de Vencimiento:</label>
                            <div>{{ $prestamo->fecha_vencimiento->format('d/m/Y') }}</div>
                        </div>
                    </div>

                    {{-- Tasa --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tasa de Interés:</label>
                            <div>{{ number_format($prestamo->tasa_interes, 2) }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Card: Cliente e Inversionista --}}
<div class="row">
    {{-- Cliente --}}
    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user"></i> Empresario</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <p><strong>Nombre:</strong> {{ $prestamo->cliente->nombre_completo }}</p>
                        <p><strong>Documento:</strong> {{ $prestamo->cliente->nro_documento }}</p>
                        <p><strong>Email:</strong> {{ $prestamo->cliente->email }}</p>
                        <p><strong>Teléfono:</strong> {{ $prestamo->cliente->telefono }}</p>
                        <p><strong>Dirección:</strong> {{ $prestamo->cliente->direccion }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Inversionista --}}
    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-hand-holding-usd"></i> Inversionista</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <p><strong>Nombre:</strong> {{ $prestamo->inversionista->nombre_completo }}</p>
                        <p><strong>Documento:</strong> {{ $prestamo->inversionista->nro_documento }}</p>
                        <p><strong>Email:</strong> {{ $prestamo->inversionista->email }}</p>
                        <p><strong>Teléfono:</strong> {{ $prestamo->inversionista->telefono }}</p>
                        <p><strong>Dirección:</strong> {{ $prestamo->inversionista->direccion }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Card: Resumen Financiero --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-line"></i> Resumen Financiero</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box bg-info">
                            <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Monto del Préstamo</span>
                                <span class="info-box-number">S/ {{ number_format($prestamo->monto_prestamo, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-success">
                            <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Interés</span>
                                <span class="info-box-number">S/ {{ number_format($prestamo->suma_interes, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-warning">
                            <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total a Pagar</span>
                                <span class="info-box-number">S/ {{ number_format($prestamo->monto_prestamo_total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-primary">
                            <span class="info-box-icon"><i class="fas fa-money-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Suma de Cuotas</span>
                                <span class="info-box-number">S/ {{ number_format($prestamo->suma_cuotas, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Card: Estado de Pagos --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-chart-bar"></i> Estado de Pagos</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box bg-success">
                            <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Cuotas Pagadas</span>
                                <span class="info-box-number">{{ $prestamo->cuotas_pagadas }} / {{ $prestamo->nro_total_cuotas }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-warning">
                            <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Cuotas Pendientes</span>
                                <span class="info-box-number">{{ $prestamo->cuotas_pendientes }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box bg-info">
                            <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pagado</span>
                                <span class="info-box-number">S/ {{ number_format($prestamo->total_pagado, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="info-box {{ $prestamo->saldo_pendiente > 0 ? 'bg-danger' : 'bg-success' }}">
                            <span class="info-box-icon"><i class="fas fa-exclamation-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Saldo Pendiente</span>
                                <span class="info-box-number">S/ {{ number_format($prestamo->saldo_pendiente, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Barra de Progreso --}}
                <div class="row mt-3">
                    <div class="col-md-12">
                        <label>Progreso del Préstamo:</label>
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $prestamo->porcentaje_avance }}%;" 
                                 aria-valuenow="{{ $prestamo->porcentaje_avance }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                                {{ $prestamo->porcentaje_avance }}%
                            </div>
                        </div>
                    </div>
                </div>

                @if($prestamo->tiene_cuotas_vencidas)
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <strong>¡Atención!</strong> Este préstamo tiene cuotas vencidas. 
                                Días de atraso máximo: <strong>{{ $prestamo->dias_atraso_maximo }}</strong>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('admin.prestamos._alerta_pagos_bloqueados', ['prestamo' => $prestamo])

{{-- Card: Tabla de Amortización --}}
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-table"></i> Tabla de Amortización / Cronograma de Pagos</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-sm btn-success" onclick="exportarExcel()">
                        <i class="fas fa-file-excel"></i> Exportar Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="exportarPDF()">
                        <i class="fas fa-file-pdf"></i> Exportar PDF
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped table-hover table-sm" id="tabla_amortizacion">
                    <thead class="thead-dark">
                        <tr class="text-center">
                            <th>Cuota</th>
                            <th>Fecha Programada</th>
                            <th>Monto Cuota</th>
                            <th>Interés</th>
                            <th>Amortización</th>
                            <th>Saldo Capital</th>
                            <th>Estado</th>
                            <th>Fecha Pago</th>
                            <th>Monto Pagado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prestamo->pagos as $pago)
                            <tr class="text-center {{ $pago->esta_vencido ? 'table-danger' : '' }}">
                                <td><strong>{{ $pago->nro_cuota }}</strong></td>
                                <td>{{ $pago->fecha_programada->format('d/m/Y') }}</td>
                                <td class="text-right">S/ {{ number_format($pago->monto_programado, 2) }}</td>
                                <td class="text-right">S/ {{ number_format($pago->interes, 2) }}</td>
                                <td class="text-right">S/ {{ number_format($pago->amortizacion, 2) }}</td>
                                <td class="text-right">S/ {{ number_format($pago->saldo_capital_pendiente, 2) }}</td>
                                {{-- <td>{!! $pago->estado_badge !!}</td>  --}}

                                <td class="text-center">
                                    <span class="badge badge-{{ $pago->estado_badge }}">
                                        {{ $pago->estado_formateado }}
                                    </span>
                                    @if($pago->esta_vencido && $pago->estado === 'pendiente')
                                        <br>
                                        <small class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i> 
                                            Vencido ({{ $pago->dias_atraso_calculados }} días)
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($pago->fecha_pagada)
                                        {{ $pago->fecha_pagada->format('d/m/Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if($pago->monto_pagado)
                                        S/ {{ number_format($pago->monto_pagado, 2) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                {{--  
                                <td>
                                    @if($pago->estado === 'pendiente' && $prestamo->estado === 'activo')
                                        <button class="btn btn-xs btn-success" onclick="registrarPago({{ $pago->id }})">
                                            <i class="fas fa-money-bill"></i> Pagar
                                        </button>
                                    @endif
                                </td>
                                --}}

                                {{-- En resources/views/admin/prestamos/show.blade.php --}}

                                {{-- Agregar en la tabla de cuotas --}}
                                {{-- 
                                <td class="text-center">
                                    @if(in_array($pago->estado, ['pendiente', 'vencido', 'pagado_parcial']))
                                        <a href="{{ route('admin.pagos.create', [$prestamo->id, $pago->id]) }}" 
                                        class="btn btn-sm btn-success" 
                                        title="Registrar pago">
                                            <i class="fas fa-dollar-sign"></i> Pagar
                                        </a>
                                    @endif
                                    
                                    @if(in_array($pago->estado, ['pagado', 'pagado_parcial']))
                                        <a href="{{ route('admin.pagos.show', $pago->id) }}" 
                                        class="btn btn-sm btn-info" 
                                        title="Ver detalle">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                    @endif
                                </td>
                                --}}

                               @include('admin.prestamos._botones_acciones_pago', ['prestamo' => $prestamo, 'pago' => $pago])


                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="tfoot-dark bg-light">
                        <tr class="font-weight-bold text-center">
                            <td colspan="2">TOTALES</td>
                            <td class="text-right">S/ {{ number_format($prestamo->pagos->sum('monto_programado'), 2) }}</td>
                            <td class="text-right">S/ {{ number_format($prestamo->pagos->sum('interes'), 2) }}</td>
                            <td class="text-right">S/ {{ number_format($prestamo->pagos->sum('amortizacion'), 2) }}</td>
                            <td colspan="5"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        <div class="card-footer text-center">
            <a href="{{ route('admin.prestamos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Listado de Préstamos
            </a>
            {{-- 
            @if($prestamo->estado === 'pendiente')
                <a href="{{ route('admin.prestamos.edit', $prestamo->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
            @endif
             --}}
        </div>

        </div>
    </div>
</div>


@stop


@section('css')
<style>
    /* Tabla de amortización */
    #tabla-amortizacion {
        font-size: 0.9rem;
    }

    #tabla-amortizacion thead th {
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
        vertical-align: middle;
        padding: 12px 8px;
    }

    #tabla-amortizacion tbody td {
        vertical-align: middle;
        padding: 10px 8px;
    }

    /* Badges más grandes */
    #tabla-amortizacion .badge {
        font-size: 0.85rem;
        padding: 5px 10px;
        min-width: 80px;
    }

    /* Fila vencida */
    .table-danger {
        background-color: #f8d7da !important;
    }

    .table-danger:hover {
        background-color: #f5c6cb !important;
    }

    /* Botones de acción */
    .btn-group .btn {
        margin: 0 2px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #tabla-amortizacion {
            font-size: 0.75rem;
        }
        
        #tabla-amortizacion .badge {
            font-size: 0.7rem;
            padding: 3px 6px;
            min-width: 60px;
        }
    }
</style>
@stop


@push('js')


<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>

<script>
    function exportarExcel() {
        const table = document.getElementById('tabla_amortizacion');
        const wb = XLSX.utils.table_to_book(table, {sheet: "Amortización"});
        XLSX.writeFile(wb, 'tabla_amortizacion_prestamo_{{ $prestamo->id }}.xlsx');
    }

    function exportarPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.setFontSize(16);
        doc.text('Tabla de Amortización - Préstamo #{{ $prestamo->id }}', 14, 15);
        
        doc.setFontSize(10);
        doc.text('Cliente: {{ $prestamo->cliente->nombre_completo }}', 14, 25);
        doc.text('Monto: S/ {{ number_format($prestamo->monto_prestamo, 2) }}', 14, 30);
        doc.text('Fecha: {{ date("d/m/Y") }}', 14, 35);

        const headers = [['Cuota', 'Fecha', 'Monto', 'Interés', 'Amortización', 'Saldo', 'Estado']];
        const data = [
            @foreach($prestamo->pagos as $pago)
                [
                    '{{ $pago->nro_cuota }}',
                    '{{ $pago->fecha_programada->format("d/m/Y") }}',
                    'S/ {{ number_format($pago->monto_programado, 2) }}',
                    'S/ {{ number_format($pago->interes, 2) }}',
                    'S/ {{ number_format($pago->amortizacion, 2) }}',
                    'S/ {{ number_format($pago->saldo_capital_pendiente, 2) }}',
                    '{{ $pago->estado }}'
                ],
            @endforeach
        ];

        doc.autoTable({
            head: headers,
            body: data,
            startY: 40,
            styles: { fontSize: 8 },
            headStyles: { fillColor: [0, 123, 255] }
        });

        doc.save('tabla_amortizacion_prestamo_{{ $prestamo->id }}.pdf');
    }

    function registrarPago(pagoId) {
        // Esta función se implementará en la Prioridad 2: Sistema de registro de pagos
        alert('Funcionalidad de registro de pagos - Pendiente de implementación');
    }
</script>

@endpush
