@extends('adminlte::page')

@section('content_header')
    <h1>Historial de Aprobaciones</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i> Préstamos Aprobados y Rechazados
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.aprobaciones.index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-arrow-left"></i> Volver a Pendientes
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
                                <th width="10%">Estado</th>
                                <th width="13%">Aprobador/Rechazador</th>
                                <th width="12%">Fecha</th>
                                <th width="8%">Prioridad</th>
                                <th width="10%">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prestamos as $prestamo)
                                <tr>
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
                                        {!! $prestamo->estado_badge !!}
                                    </td>
                                    <td>
                                        @if($prestamo->usuario_aprobador_id)
                                            {{ $prestamo->usuarioAprobador->name }}
                                            <br>
                                            <small class="text-muted">
                                                {{ $prestamo->fecha_aprobacion->diffForHumans() }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($prestamo->fecha_aprobacion)
                                            {{ $prestamo->fecha_aprobacion->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {!! $prestamo->prioridad_badge !!}
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" 
                                               class="btn btn-info btn-sm" title="Ver detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.prestamos.show', $prestamo->id) }}" 
                                               class="btn btn-primary btn-sm" title="Ver préstamo">
                                                <i class="fas fa-file-invoice-dollar"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <br>
                                        No hay registros en el historial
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
        </div>
    </div>
</div>
@stop

@push('css')
<style>
    .table-sm td {
        vertical-align: middle;
    }
</style>
@endpush
