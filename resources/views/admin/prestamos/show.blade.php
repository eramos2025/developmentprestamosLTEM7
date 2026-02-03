@extends('adminlte::page')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h4>Detalle del Préstamo - Código: {{ $prestamo->codigo }}</h4>
        <div>
            {{-- 
            {!! $prestamo->estado_badge !!}
            @if($prestamo->prioridad)
                {!! $prestamo->prioridad_badge !!}
            @endif
             --}}
        </div>
    </div>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        {{-- ====== NAV TABS ====== --}}
        <ul class="nav nav-tabs" id="prestamo-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="tab-info-tab" data-toggle="tab" href="#tab-info" role="tab">
                    <i class="fas fa-info-circle"></i> Información General
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" id="tab-financiero-tab" data-toggle="tab" href="#tab-financiero" role="tab">
                    <i class="fas fa-calculator"></i> Resumen Financiero
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" id="tab-archivos-tab" data-toggle="tab" href="#tab-archivos" role="tab">
                    <i class="fas fa-folder-open"></i> Archivos Relacionados
                    <span class="badge badge-info">{{ $prestamo->archivos->count() }}</span>
                </a>
            </li>
        </ul>

        {{-- ====== CONTENIDO DE LAS PESTAÑAS ====== --}}
        <div class="tab-content mt-3" id="prestamo-tabs-content">
            
            {{-- ===== TAB 1: INFORMACIÓN GENERAL ===== --}}
            <div class="tab-pane fade show active" id="tab-info" role="tabpanel">
                
                {{-- Participantes --}}
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-user-tie"></i> Cliente / Empresario
                                </h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Documento:</td>
                                        <td>{{ $prestamo->cliente->nro_documento }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Nombre:</td>
                                        <td>{{ $prestamo->cliente->nombre_completo }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Teléfono:</td>
                                        <td>{{ $prestamo->cliente->telefono ?? 'No registrado' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Email:</td>
                                        <td>{{ $prestamo->cliente->email ?? 'No registrado' }}</td>
                                    </tr>
                                </table>
                                <div class="text-right">
                                    <a href="{{ route('admin.clientes.show', $prestamo->cliente->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Ver Cliente
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-outline card-success">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-hand-holding-usd"></i> Inversionista
                                </h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Documento:</td>
                                        <td>{{ $prestamo->inversionista->nro_documento }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Nombre:</td>
                                        <td>{{ $prestamo->inversionista->nombre_completo }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Teléfono:</td>
                                        <td>{{ $prestamo->inversionista->telefono ?? 'No registrado' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Email:</td>
                                        <td>{{ $prestamo->inversionista->email ?? 'No registrado' }}</td>
                                    </tr>
                                </table>
                                <div class="text-right">
                                    <a href="{{ route('admin.inversionistas.show', $prestamo->inversionista->id) }}" 
                                       class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-eye"></i> Ver Inversionista
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Detalles del Préstamo --}}
                <div class="card card-outline card-info">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-file-invoice-dollar"></i> Detalles del Préstamo
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Tipo de Préstamo:</td>
                                        <td>{{ $prestamo->tipoPrestamo->metodo_calculo }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Monto Préstamo:</td>
                                        <td class="text-success font-weight-bold">
                                            S/ {{ number_format($prestamo->monto_prestamo, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Tasa de Interés:</td>
                                        <td>{{ $prestamo->tasa_interes }}%</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Frecuencia de Pago:</td>
                                        <td>{{ $prestamo->frecuencia_nombre }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Número de Cuotas:</td>
                                        <td>{{ $prestamo->nro_total_cuotas }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Fecha Desembolso:</td>
                                        <td>{{ $prestamo->fecha_desembolso->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Fecha Vencimiento:</td>
                                        <td>{{ $prestamo->fecha_vencimiento->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Monto Total:</td>
                                        <td class="text-primary font-weight-bold">
                                            S/ {{ number_format($prestamo->monto_prestamo_total, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Total Interés:</td>
                                        <td class="text-warning font-weight-bold">
                                            S/ {{ number_format($prestamo->suma_interes, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Estado:</td>
                                        <td>{!! $prestamo->estado_badge !!}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Partida Registral y Observaciones --}}

                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <p class="mb-2">
                                    <i class="fas fa-file-contract"></i> Datos Adicionales: 
                                </p>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Observaciones:</td>
                                        <td>{{ $prestamo->observaciones_generales }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%" class="font-weight-bold">Partida Registral:</td>
                                        <td>{{ $prestamo->numero_partida_registral }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                    </div> {{-- card-body --}}
                </div> {{-- card --}}
            </div> 


            {{-- ===== TAB 2: RESUMEN FINANCIERO ===== --}}
            <div class="tab-pane fade" id="tab-financiero" role="tabpanel">
                                
                {{-- Resumen Financiero --}}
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

                {{-- Resumen Pagos --}}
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
                        <div class="info-box {{ $prestamo->saldo_pendiente > 0 ? 'bg-primary' : 'bg-success' }}">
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

                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-list"></i> Lista de Pagos Programados
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-sm btn-success">
                                <i class="fas fa-download"></i> Exportar
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">

                            {{-- XXXXXXXXXXXXXXXXXXXX --}}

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
                                <tfoot class="bg-dark text-white" style="position: sticky; bottom: 0; z-index: 1;">
                                    <tr class="font-weight-bold">
                                        <td colspan="2">TOTALES</td>
                                        <td class="text-right">S/ {{ number_format($prestamo->pagos->sum('monto_programado'), 2) }}</td>
                                        <td class="text-right">S/ {{ number_format($prestamo->pagos->sum('interes'), 2) }}</td>
                                        <td class="text-right">S/ {{ number_format($prestamo->pagos->sum('amortizacion'), 2) }}</td>
                                        <td colspan="5"></td>
                                    </tr>
                                </tfoot>
                            </table>

                        </div>
                    </div>
                </div>

            </div>

            {{-- ===== TAB 4: ARCHIVOS ===== --}}
            <div class="tab-pane fade" id="tab-archivos" role="tabpanel">
                
                            <div class="form-group">
                                <label for="archivos">Archivos Relacionados {{ $prestamo->archivos->count() }}</label>
                                
        @if($prestamo->archivos->count() > 0)
            <div class="row mt-3">
                @foreach($prestamo->archivos as $archivo)
                    @php
                        $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION);
                        $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                        $isPdf = strtolower($extension) === 'pdf';
                    @endphp
                    
                    {{-- Columnas más pequeñas: col-md-2 en lugar de col-md-3 --}}
                    <div class="col-md-2 col-sm-4 col-6 mb-3">
                        <div class="card h-100 shadow-sm">
                            @if($isImage)
                                {{-- Preview de imagen reducido --}}
                                <img src="{{ asset('storage/' . $archivo->ruta) }}" 
                                     class="card-img-top" 
                                     style="height: 100px; object-fit: cover; cursor: pointer;"
                                     alt="{{ $archivo->nombre }}"
                                     onclick="verImagenGrande(this.src)">
                            @else
                                {{-- Icono reducido --}}
                                <div class="card-body text-center p-2" style="background: #f8f9fa; min-height: 100px; display: flex; align-items: center; justify-content: center;">
                                    @if($isPdf)
                                        <i class="fas fa-file-pdf text-danger" style="font-size: 2.5rem;"></i>
                                    @elseif(in_array(strtolower($extension), ['doc', 'docx']))
                                        <i class="fas fa-file-word text-primary" style="font-size: 2.5rem;"></i>
                                    @elseif(in_array(strtolower($extension), ['xls', 'xlsx']))
                                        <i class="fas fa-file-excel text-success" style="font-size: 2.5rem;"></i>
                                    @else
                                        <i class="fas fa-file text-secondary" style="font-size: 2.5rem;"></i>
                                    @endif
                                </div>
                            @endif
                            
                            {{-- Información del archivo con texto más pequeño --}}
                            <div class="card-body p-2">
                                <p class="mb-1 text-truncate" style="font-size: 0.75rem;" title="{{ $archivo->nombre }}">
                                    <i class="fas fa-file-alt text-muted"></i> 
                                    <strong>{{ $archivo->nombre }}</strong>
                                </p>
                                <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                                    <i class="fas fa-hdd"></i> {{ $archivo->tamanio }}
                                </p>
                                <p class="mb-0 text-muted" style="font-size: 0.7rem;">
                                    <i class="fas fa-calendar"></i> {{ $archivo->created_at->format('d/m/Y') }}
                                </p>
                            </div>
                            
                            {{-- Botones más compactos --}}
                            <div class="card-footer p-1 text-center bg-light">
                                <a href="{{ asset('storage/' . $archivo->ruta) }}" 
                                   target="_blank" 
                                   class="btn btn-xs btn-primary"
                                   style="color: #fff !important; font-size: 0.7rem; padding: 0.25rem 0.5rem;"
                                   title="Ver archivo">
                                    <i class="fas fa-eye text-white"></i> Ver
                                </a>
                                
                                <a href="{{ asset('storage/' . $archivo->ruta) }}" 
                                   download="{{ $archivo->nombre }}"
                                   class="btn btn-xs btn-success"
                                   style="color: #fff !important; font-size: 0.7rem; padding: 0.25rem 0.5rem;"
                                   title="Descargar">
                                    <i class="fas fa-download text-white"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center mt-3">
                <i class="fas fa-info-circle fa-2x mb-2"></i>
                <p class="mb-0">No hay archivos relacionados con este inversionista.</p>
            </div>
        @endif
                            </div>
            </div>

{{-- Modal para ver imágenes grandes --}}
<div id="modalImagen" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; cursor: pointer;" onclick="cerrarModal()">
    <div style="display: flex; align-items: center; justify-content: center; height: 100%; padding: 20px;">
        <img id="imagenGrande" src="" style="max-width: 90%; max-height: 90%; border-radius: 8px; box-shadow: 0 0 30px rgba(255,255,255,0.3);">
    </div>
    <button onclick="cerrarModal()" style="position: absolute; top: 20px; right: 20px; background: white; border: none; border-radius: 50%; width: 40px; height: 40px; font-size: 20px; cursor: pointer; box-shadow: 0 2px 10px rgba(0,0,0,0.3);">
        ×
    </button>
</div>

        </div>{{-- Fin tab-content --}}

    </div>{{-- Fin card-body --}}
    
    {{-- Footer con botones de acción --}}
    <div class="card-footer">
        <div class="d-flex justify-content-center">
            
                <a href="{{ route('admin.prestamos.index') }}"  class="btn btn-secondary mx-2">
                    <i class="fas fa-arrow-left"></i> Volver al Listado
                </a>
            
            
                @if($prestamo->puedeSerEditado())
                    <a href="{{ route('admin.prestamos.edit', $prestamo->id) }}" class="btn btn-primary mx-2">
                        <i class="fas fa-edit"></i> Editar Préstamo
                    </a>
                @endif
            
        </div>
    </div>
</div>

@stop

@section('css')
<style>
    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
    }
    
    .nav-tabs .nav-link.active {
        color: #007bff;
        font-weight: 600;
    }
    
    .info-box {
        min-height: 90px;
    }
    
    .table thead th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    

</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
    $(document).ready(function() {
        // Tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Gráfico de Desglose Financiero
        const ctx = document.getElementById('chartDesglose');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Monto Prestado', 'Intereses'],
                    datasets: [{
                        data: [{{ $prestamo->monto_prestamo }}, {{ $prestamo->suma_interes }}],
                        backgroundColor: ['#007bff', '#ffc107'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += 'S/ ' + context.parsed.toLocaleString('es-PE', {minimumFractionDigits: 2});
                                    return label;
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Mantener tab activo
        const activeTab = localStorage.getItem('activePrestamoShowTab');
        if (activeTab) {
            $('#prestamo-tabs a[href="' + activeTab + '"]').tab('show');
        }
        
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            localStorage.setItem('activePrestamoShowTab', $(e.target).attr('href'));
        });
    });
    
    // ============================================
    // FUNCIONES PARA VISUALIZACIÓN DE IMÁGENES
    // ============================================
    
    /**
     * Mostrar imagen en grande en modal
     * @param {string} src - URL de la imagen a mostrar
     */
    function verImagenGrande(src) {
        document.getElementById('imagenGrande').src = src;
        document.getElementById('modalImagen').style.display = 'block';
        document.body.style.overflow = 'hidden'; // Prevenir scroll
    }
    
    /**
     * Cerrar modal de imagen
     */
    function cerrarModal() {
        document.getElementById('modalImagen').style.display = 'none';
        document.body.style.overflow = 'auto'; // Restaurar scroll
    }
    
    // Cerrar modal con tecla ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            cerrarModal();
        }
    });
    
    // Prevenir que el click en la imagen cierre el modal
    document.getElementById('imagenGrande')?.addEventListener('click', function(e) {
        e.stopPropagation();
    });
</script>
@stop
