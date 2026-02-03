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
                <h3 class="card-title">Información del Préstamo</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        {{-- <p><strong>Préstamo:</strong> #{{ $prestamo->id }}</p>  --}}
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
                <h3 class="card-title">Detalle de la Cuota #{{ $pago->nro_cuota }}</h3>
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

{{-- Formulario de Registro de Pago --}}
<form action="{{ route('admin.pagos.store', [$prestamo->id, $pago->id]) }}" method="POST" id="form_pago">
    @csrf

    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos del Pago</h3>
                </div>

                <div class="card-body">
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
</script>
@stop