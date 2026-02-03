@extends('adminlte::page')

@section('content_header')
    <h1>Mis Préstamos Asignados</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-check"></i> Préstamos Asignados a Mí
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.aprobaciones.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-left"></i> Todos los Préstamos
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead class="thead-dark">
                            <tr>
                                <th width="5%">ID</th>
                                <th width="15%">Cliente</th>
                                <th width="15%">Inversionista</th>
                                <th width="12%">Monto</th>
                                <th width="10%">Prioridad</th>
                                <th width="10%">Estado</th>
                                <th width="13%">Asignado</th>
                                <th width="10%">Registrado por</th>
                                <th width="10%">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prestamos as $prestamo)
                                <tr class="{{ $prestamo->prioridad == 'urgente' ? 'table-danger' : '' }}">
                                    <td>{{ $prestamo->id }}</td>
                                    <td>
                                        <strong>{{ $prestamo->cliente->nombre_completo }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $prestamo->cliente->nro_documento }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $prestamo->inversionista->nombre_completo }}</strong>
                                    </td>
                                    <td class="text-right">
                                        <strong>S/ {{ number_format($prestamo->monto_prestamo, 2) }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $prestamo->nro_total_cuotas }} cuotas</small>
                                    </td>
                                    <td class="text-center">
                                        {!! $prestamo->prioridad_badge !!}
                                        @if($prestamo->prioridad == 'urgente')
                                            <br>
                                            <small class="text-danger">
                                                <i class="fas fa-exclamation-triangle"></i> Urgente
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {!! $prestamo->estado_badge !!}
                                    </td>
                                    <td>
                                        {{ $prestamo->fecha_asignacion->format('d/m/Y') }}
                                        <br>
                                        <small class="text-info">
                                            <i class="fas fa-clock"></i> {{ $prestamo->dias_en_revision }} días
                                        </small>
                                    </td>
                                    <td>
                                        @if($prestamo->usuario_registro_id)
                                            {{ $prestamo->usuarioRegistro->name }}
                                            <br>
                                            <small class="text-muted">{{ $prestamo->created_at->format('d/m/Y') }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group-vertical btn-group-sm" role="group">
                                            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" 
                                               class="btn btn-success" title="Revisar">
                                                <i class="fas fa-check-circle"></i> Revisar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <br>
                                        No tienes préstamos asignados actualmente
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                @if($prestamos->hasPages())
                    <div class="mt-3">
                        {{ $prestamos->links() }}
                    </div>
                @endif
            </div>

            <!-- Resumen -->
            @if($prestamos->count() > 0)
            <div class="card-footer">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box bg-info">
                            <span class="info-box-icon"><i class="fas fa-tasks"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Asignados</span>
                                <span class="info-box-number">{{ $prestamos->total() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box bg-danger">
                            <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Urgentes</span>
                                <span class="info-box-number">{{ $prestamos->where('prioridad', 'urgente')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box bg-warning">
                            <span class="info-box-icon"><i class="fas fa-arrow-up"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Alta Prioridad</span>
                                <span class="info-box-number">{{ $prestamos->where('prioridad', 'alta')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box bg-success">
                            <span class="info-box-icon"><i class="fas fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Promedio Días</span>
                                <span class="info-box-number">
                                    {{ round($prestamos->avg('dias_en_revision'), 1) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@stop

@push('css')
<style>
    .table-sm td {
        vertical-align: middle;
    }
    .table-danger {
        background-color: #f8d7da !important;
    }
</style>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        // Mensaje de éxito/error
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
    });
</script>
@endpush
