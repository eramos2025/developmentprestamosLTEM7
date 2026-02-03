@extends('adminlte::page')

@section('content_header')
    <h1>
        Aprobación de Préstamo #{{ $prestamo->id }}
        {!! $prestamo->estado_badge !!}
    </h1>
@stop

@section('content')
<div class="row">
    <!-- Información del Préstamo -->
    <div class="col-md-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Información del Préstamo</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="40%">Monto Préstamo:</th>
                                <td><strong class="text-primary">S/ {{ number_format($prestamo->monto_prestamo, 2) }}</strong></td>
                            </tr>
                            <tr>
                                <th>Monto Total:</th>
                                <td><strong>S/ {{ number_format($prestamo->monto_prestamo_total, 2) }}</strong></td>
                            </tr>
                            <tr>
                                <th>Total Interés:</th>
                                <td>S/ {{ number_format($prestamo->suma_interes, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Tasa Interés:</th>
                                <td>{{ $prestamo->tasa_interes }}%</td>
                            </tr>
                            <tr>
                                <th>Tipo:</th>
                                <td>{{ $prestamo->tipoPrestamo->nombre }}</td>
                            </tr>
                            <tr>
                                <th>Método:</th>
                                <td>{{ $prestamo->tipoPrestamo->metodo_calculo }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="50%">Nro. Cuotas:</th>
                                <td><strong>{{ $prestamo->nro_total_cuotas }}</strong></td>
                            </tr>
                            <tr>
                                <th>Frecuencia:</th>
                                <td>{{ $prestamo->frecuencia_nombre }}</td>
                            </tr>
                            <tr>
                                <th>Fecha Desembolso:</th>
                                <td>{{ $prestamo->fecha_desembolso->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Fecha Vencimiento:</th>
                                <td>{{ $prestamo->fecha_vencimiento->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <th>Prioridad:</th>
                                <td>{!! $prestamo->prioridad_badge !!}</td>
                            </tr>
                            @if($prestamo->numero_partida_registral)
                            <tr>
                                <th>Partida Registral:</th>
                                <td>{{ $prestamo->numero_partida_registral }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                @if($prestamo->observaciones_generales)
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="callout callout-info">
                            <h5><i class="fas fa-info-circle"></i> Observaciones Generales</h5>
                            <p>{{ $prestamo->observaciones_generales }}</p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

    <!-- Asignar Revisor (AHORA DEBAJO) -->
    @if($prestamo->puedeSerAsignado())
    <div class="card card-outline card-info mt-3">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus"></i> Asignar Revisor
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.aprobaciones.asignar', $prestamo->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Usuario</label>
                    <select name="usuario_asignado_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}"
                                {{ $prestamo->usuario_asignado_id == $usuario->id ? 'selected' : '' }}>
                                {{ $usuario->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Prioridad</label>
                    <select name="prioridad" class="form-control">
                        <option value="baja" {{ $prestamo->prioridad == 'baja' ? 'selected' : '' }}>Baja</option>
                        <option value="media" {{ $prestamo->prioridad == 'media' ? 'selected' : '' }}>Media</option>
                        <option value="alta" {{ $prestamo->prioridad == 'alta' ? 'selected' : '' }}>Alta</option>
                        <option value="urgente" {{ $prestamo->prioridad == 'urgente' ? 'selected' : '' }}>Urgente</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-info btn-block">
                    <i class="fas fa-user-check"></i> Asignar
                </button>
            </form>
        </div>
    </div>
    @endif


    @if($prestamo->puedeSerAprobado() && $prestamo->usuario_asignado_id)
    <div class="row mt-3">

        <!-- Aprobar Préstamo -->
        <div class="col-md-6">
            <div class="card card-outline card-success h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle"></i> Aprobar Préstamo
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.aprobaciones.aprobar', $prestamo->id) }}" 
                        method="POST" id="formAprobar">
                        @csrf
                        <div class="form-group">
                            <label>Observaciones (opcional)</label>
                            <textarea name="observaciones_aprobacion"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Comentarios sobre la aprobación..."></textarea>
                        </div>
                        <button type="button"
                                class="btn btn-success btn-block"
                                onclick="confirmarAprobacion()">
                            <i class="fas fa-check"></i> Aprobar Préstamo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Rechazar Préstamo -->
        <div class="col-md-6">
            <div class="card card-outline card-danger h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-times-circle"></i> Rechazar Préstamo
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.aprobaciones.rechazar', $prestamo->id) }}"
                        method="POST" id="formRechazar">
                        @csrf
                        <div class="form-group">
                            <label>Motivo de Rechazo *</label>
                            <textarea name="motivo_rechazo"
                                    class="form-control"
                                    rows="4"
                                    required
                                    placeholder="Especifique el motivo del rechazo..."></textarea>
                        </div>
                        <button type="button"
                                class="btn btn-danger btn-block"
                                onclick="confirmarRechazo()">
                            <i class="fas fa-ban"></i> Rechazar Préstamo
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
    @endif

    {{-- Observaciones finales (debajo de aprobar / rechazar) --}}
    @if(
        ($prestamo->estado == 'aprobado' && $prestamo->observaciones_aprobacion) ||
        ($prestamo->estado == 'rechazado' && $prestamo->motivo_rechazo)
    )
    <div class="row mt-3">

        {{-- Observaciones de Aprobación --}}
        @if($prestamo->estado == 'aprobado' && $prestamo->observaciones_aprobacion)
        <div class="col-md-6">
            <div class="card card-outline card-success h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-check-circle"></i> Observaciones de Aprobación
                    </h3>
                </div>
                <div class="card-body">
                    <p>{{ $prestamo->observaciones_aprobacion }}</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Motivo de Rechazo --}}
        @if($prestamo->estado == 'rechazado' && $prestamo->motivo_rechazo)
        <div class="col-md-6">
            <div class="card card-outline card-danger h-100">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-times-circle"></i> Motivo de Rechazo
                    </h3>
                </div>
                <div class="card-body">
                    <p>{{ $prestamo->motivo_rechazo }}</p>
                </div>
            </div>
        </div>
        @endif

    </div>
    @endif



    </div>

    <!-- Panel de Acciones -->
    <div class="col-md-4">
        <!-- Estado y Tracking -->
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-tasks"></i> Estado del Préstamo</h3>
            </div>
            <div class="card-body">
                <dl>
                    <dt>Estado Actual:</dt>
                    <dd>{!! $prestamo->estado_badge !!}</dd>

                    <dt>Registrado por:</dt>
                    <dd>
                        @if($prestamo->usuario_registro_id)
                            {{ $prestamo->usuarioRegistro->name }}
                            <br>
                            <small class="text-muted">{{ $prestamo->created_at->format('d/m/Y H:i') }}</small>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </dd>

                    @if($prestamo->usuario_asignado_id)
                        <dt>Asignado a:</dt>
                        <dd>
                            {{ $prestamo->usuarioAsignado->name }}
                            <br>
                            <small class="text-muted">{{ $prestamo->fecha_asignacion->format('d/m/Y H:i') }}</small>
                            <br>
                            <small class="text-info">{{ $prestamo->dias_en_revision }} días en revisión</small>
                        </dd>
                    @endif

                    @if($prestamo->usuario_aprobador_id)
                        <dt>{{ $prestamo->estado == 'aprobado' ? 'Aprobado' : 'Rechazado' }} por:</dt>
                        <dd>
                            {{ $prestamo->usuarioAprobador->name }}
                            <br>
                            <small class="text-muted">{{ $prestamo->fecha_aprobacion->format('d/m/Y H:i') }}</small>
                        </dd>
                    @endif
                </dl>
            </div>
        </div>

        <!-- Observaciones de aprobación/rechazo -->
        {{-- 
        @if($prestamo->estado == 'aprobado' && $prestamo->observaciones_aprobacion)
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Observaciones de Aprobación</h3>
            </div>
            <div class="card-body">
                <p>{{ $prestamo->observaciones_aprobacion }}</p>
            </div>
        </div>
        @endif

        @if($prestamo->estado == 'rechazado' && $prestamo->motivo_rechazo)
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title">Motivo de Rechazo</h3>
            </div>
            <div class="card-body">
                <p>{{ $prestamo->motivo_rechazo }}</p>
            </div>
        </div>
        @endif
         --}}

    </div>
</div>

<div class="row my-4">
    <div class="col-md-8  text-center">
        <a href="{{ route('admin.aprobaciones.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
        <a href="{{ route('admin.prestamos.show', $prestamo->id) }}" class="btn btn-info">
            <i class="fas fa-eye"></i> Ver Préstamo Completo
        </a>
    </div>
    <div class="col-md-4  text-center">

    </div>
</div>
@stop

@push('js')
<script>
function confirmarAprobacion() {
    Swal.fire({
        title: '¿Aprobar este préstamo?',
        text: 'Esta acción no se puede deshacer',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, aprobar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formAprobar').submit();
        }
    });
}

function confirmarRechazo() {
    const motivo = document.querySelector('[name="motivo_rechazo"]').value;
    
    if (!motivo.trim()) {
        Swal.fire({
            icon: 'warning',
            title: 'Motivo requerido',
            text: 'Debe especificar el motivo del rechazo'
        });
        return;
    }

    Swal.fire({
        title: '¿Rechazar este préstamo?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, rechazar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formRechazar').submit();
        }
    });
}

@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: '{{ session('success') }}',
        timer: 3000
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '{{ session('error') }}',
        timer: 3000
    });
@endif
</script>
@endpush
