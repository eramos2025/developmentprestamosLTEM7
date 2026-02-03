@extends('adminlte::page')

@section('content_header')
    <h1>Aprobaciones de Préstamos</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clipboard-check"></i> Préstamos Pendientes de Aprobación
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.aprobaciones.historial') }}" class="btn btn-sm btn-info">
                        <i class="fas fa-history"></i> Historial
                    </a>
                    <a href="{{ route('admin.aprobaciones.mis-asignados') }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-user-check"></i> Mis Asignados
                    </a>
                </div>
            </div>

            <div class="card-body">
                <!-- Filtros -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form method="GET" action="{{ route('admin.aprobaciones.index') }}" class="form-inline">
                            <div class="form-group mr-2">
                                <label for="estado" class="mr-2">Estado:</label>
                                <select name="estado" id="estado" class="form-control form-control-sm">
                                    <option value="">Todos</option>
                                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="en_revision" {{ request('estado') == 'en_revision' ? 'selected' : '' }}>En Revisión</option>
                                </select>
                            </div>

                            <div class="form-group mr-2">
                                <label for="prioridad" class="mr-2">Prioridad:</label>
                                <select name="prioridad" id="prioridad" class="form-control form-control-sm">
                                    <option value="">Todas</option>
                                    <option value="urgente" {{ request('prioridad') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                    <option value="alta" {{ request('prioridad') == 'alta' ? 'selected' : '' }}>Alta</option>
                                    <option value="media" {{ request('prioridad') == 'media' ? 'selected' : '' }}>Media</option>
                                    <option value="baja" {{ request('prioridad') == 'baja' ? 'selected' : '' }}>Baja</option>
                                </select>
                            </div>

                            <div class="form-group mr-2">
                                <label for="usuario_asignado" class="mr-2">Asignado a:</label>
                                <select name="usuario_asignado" id="usuario_asignado" class="form-control form-control-sm">
                                    <option value="">Todos</option>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}" {{ request('usuario_asignado') == $usuario->id ? 'selected' : '' }}>
                                            {{ $usuario->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-filter"></i> Filtrar
                            </button>
                            <a href="{{ route('admin.aprobaciones.index') }}" class="btn btn-secondary btn-sm ml-2">
                                <i class="fas fa-redo"></i> Limpiar
                            </a>
                        </form>
                    </div>
                </div>

                <!-- Tabla de préstamos -->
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
                                <th width="13%">Asignado a</th>
                                <th width="10%">Registrado</th>
                                <th width="10%">Acciones</th>
                            </tr>
                        </thead>
                            @php
                                $contador = 1;
                            @endphp
                        <tbody>
                            @forelse($prestamos as $prestamo)
                                <tr>
                                    {{-- <td>{{ $prestamo->id }}</td>  --}}
                                    <td>{{ $contador++}} </td>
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
                                    </td>
                                    <td class="text-center">
                                        {!! $prestamo->estado_badge !!}
                                    </td>
                                    <td>
                                        @if($prestamo->usuario_asignado_id)
                                            <i class="fas fa-user-check text-success"></i>
                                            {{ $prestamo->usuarioAsignado->name }}
                                            <br>
                                            <small class="text-muted">
                                                {{ $prestamo->fecha_asignacion->diffForHumans() }}
                                            </small>
                                        @else
                                            <span class="text-muted">Sin asignar</span>
                                        @endif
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
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" 
                                               class="btn btn-info btn-sm" title="Ver detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <br>
                                        No hay préstamos pendientes de aprobación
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
