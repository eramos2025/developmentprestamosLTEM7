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

{{-- Información del Pago Realizado --}}
@if(in_array($pago->estado, ['pagado', 'exonerado']))
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-check-circle"></i> Información del Pago Realizado</h3>
            </div>
            <div class="card-body">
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
                                  placeholder="Ingrese el motivo de la anulación..."
                                  required></textarea>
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

@stop

@section('css')
<style>
    .info-box-number {
        font-size: 1.5rem !important;
        font-weight: bold !important;
    }
    
    .badge-lg {
        font-size: 1.2rem;
        padding: 8px 15px;
    }
    
    .table-borderless th {
        font-weight: 600;
    }

    .card {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Confirmación adicional al enviar el formulario de anulación
    $('#modalAnular form').on('submit', function(e) {
        const observacion = $('#observacion').val().trim();
        
        if (!observacion) {
            e.preventDefault();
            alert('Debe ingresar el motivo de la anulación');
            return false;
        }
        
        return confirm('¿Está completamente seguro de anular este pago?');
    });
});
</script>
@stop
