@extends('adminlte::page')

@section('title', 'Gestión de Aprobaciones')

@section('content_header')
    <h4><i class="fas fa-check-circle"></i> Gestión de Aprobaciones</h4>
@stop

@section('content')

{{-- Mensajes --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

{{-- Estadísticas --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $estadisticas['pendientes'] }}</h3>
                <p>Pendientes</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $estadisticas['en_revision'] }}</h3>
                <p>En Revisión</p>
            </div>
            <div class="icon">
                <i class="fas fa-search"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $estadisticas['aprobados'] }}</h3>
                <p>Aprobados</p>
            </div>
            <div class="icon">
                <i class="fas fa-check"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $estadisticas['rechazados'] }}</h3>
                <p>Rechazados</p>
            </div>
            <div class="icon">
                <i class="fas fa-times"></i>
            </div>
        </div>
    </div>
</div>

{{-- Filtros --}}
<div class="card card-primary collapsed-card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filtros de Búsqueda</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.aprobaciones.index') }}" id="form-filtros">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                            <option value="">Todos</option>
                            <option value="pendiente" {{ request('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="en_revision" {{ request('estado') === 'en_revision' ? 'selected' : '' }}>En Revisión</option>
                            <option value="aprobado" {{ request('estado') === 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                            <option value="rechazado" {{ request('estado') === 'rechazado' ? 'selected' : '' }}>Rechazado</option>
                            <option value="condicional" {{ request('estado') === 'condicional' ? 'selected' : '' }}>Condicional</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="tipo" class="form-control">
                            <option value="">Todos</option>
                            <option value="aprobacion_inicial" {{ request('tipo') === 'aprobacion_inicial' ? 'selected' : '' }}>Aprobación Inicial</option>
                            <option value="verificacion_documentos" {{ request('tipo') === 'verificacion_documentos' ? 'selected' : '' }}>Verificación Documentos</option>
                            <option value="analisis_credito" {{ request('tipo') === 'analisis_credito' ? 'selected' : '' }}>Análisis de Crédito</option>
                            <option value="aprobacion_final" {{ request('tipo') === 'aprobacion_final' ? 'selected' : '' }}>Aprobación Final</option>
                            <option value="desembolso" {{ request('tipo') === 'desembolso' ? 'selected' : '' }}>Desembolso</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Prioridad</label>
                        <select name="prioridad" class="form-control">
                            <option value="">Todas</option>
                            <option value="urgente" {{ request('prioridad') === 'urgente' ? 'selected' : '' }}>Urgente</option>
                            <option value="alta" {{ request('prioridad') === 'alta' ? 'selected' : '' }}>Alta</option>
                            <option value="media" {{ request('prioridad') === 'media' ? 'selected' : '' }}>Media</option>
                            <option value="baja" {{ request('prioridad') === 'baja' ? 'selected' : '' }}>Baja</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>Asignado a</label>
                        <select name="usuario_asignado_id" class="form-control">
                            <option value="">Todos</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ request('usuario_asignado_id') == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="mis_asignaciones" name="mis_asignaciones" value="true" {{ request('mis_asignaciones') === 'true' ? 'checked' : '' }}>
                        <label class="form-check-label" for="mis_asignaciones">
                            Mostrar solo mis asignaciones
                        </label>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <a href="{{ route('admin.aprobaciones.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabla de Aprobaciones --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Lista de Aprobaciones</h3>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="bg-dark">
                    <tr>
                        <th>#</th>
                        <th>Préstamo</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Nivel</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Asignado a</th>
                        <th>Días</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aprobaciones as $aprobacion)
                        <tr class="{{ $aprobacion->estaVencida() ? 'table-danger' : '' }}">
                            <td><strong>{{ $aprobacion->id }}</strong></td>
                            <td>
                                <a href="{{ route('admin.prestamos.show', $aprobacion->prestamo_id) }}">
                                    Préstamo #{{ $aprobacion->prestamo_id }}
                                </a>
                            </td>
                            <td>
                                {{ $aprobacion->prestamo->cliente->nombre ?? 'N/A' }}
                                {{ $aprobacion->prestamo->cliente->apellido ?? '' }}
                            </td>
                            <td><small>{{ $aprobacion->tipo_formateado }}</small></td>
                            <td class="text-center">
                                <span class="badge badge-secondary">{{ $aprobacion->nivel }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $aprobacion->prioridad_badge }}">
                                    {{ ucfirst($aprobacion->prioridad) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $aprobacion->estado_badge }}">
                                    {{ $aprobacion->estado_formateado }}
                                </span>
                            </td>
                            <td>{{ $aprobacion->usuarioAsignado->name ?? 'Sin asignar' }}</td>
                            <td class="text-center">
                                @if($aprobacion->dias_pendiente > 0)
                                    <span class="badge badge-{{ $aprobacion->dias_pendiente > 7 ? 'danger' : 'warning' }}">
                                        {{ $aprobacion->dias_pendiente }}d
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.aprobaciones.show', $aprobacion->id) }}" 
                                       class="btn btn-info btn-sm" 
                                       title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if(in_array($aprobacion->estado, ['pendiente', 'en_revision']) && $aprobacion->usuario_asignado_id === Auth::id())
                                        <button type="button" 
                                                class="btn btn-success btn-sm" 
                                                onclick="aprobar({{ $aprobacion->id }})"
                                                title="Aprobar">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="rechazar({{ $aprobacion->id }})"
                                                title="Rechazar">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No hay aprobaciones registradas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($aprobaciones->hasPages())
    <div class="card-footer">
        <div class="row">
            <div class="col-md-6">
                <p class="text-muted mb-0">
                    Mostrando {{ $aprobaciones->firstItem() ?? 0 }} a {{ $aprobaciones->lastItem() ?? 0 }} 
                    de {{ $aprobaciones->total() }} registros
                </p>
            </div>
            <div class="col-md-6">
                {{ $aprobaciones->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Modal Aprobar --}}
<div class="modal fade" id="modalAprobar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h5 class="modal-title"><i class="fas fa-check"></i> Aprobar Solicitud</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formAprobar" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Comentarios</label>
                        <textarea name="comentarios" class="form-control" rows="4" placeholder="Comentarios adicionales..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="tiene_condiciones">
                            <label class="form-check-label" for="tiene_condiciones">
                                Aprobación condicional
                            </label>
                        </div>
                    </div>
                    
                    <div id="condiciones-container" style="display: none;">
                        <label>Condiciones:</label>
                        <div id="condiciones-list"></div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="agregarCondicion()">
                            <i class="fas fa-plus"></i> Agregar condición
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Confirmar Aprobación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Rechazar --}}
<div class="modal fade" id="modalRechazar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title"><i class="fas fa-times"></i> Rechazar Solicitud</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formRechazar" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Advertencia:</strong> Esta acción rechazará la solicitud y actualizará el estado del préstamo.
                    </div>
                    
                    <div class="form-group">
                        <label>Motivo del rechazo <span class="text-danger">*</span></label>
                        <textarea name="motivo_rechazo" 
                                  class="form-control" 
                                  rows="4" 
                                  required
                                  placeholder="Ingrese el motivo detallado del rechazo..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times"></i> Confirmar Rechazo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@stop

@section('js')
<script>
let condicionCounter = 0;

function aprobar(id) {
    $('#formAprobar').attr('action', `/admin/aprobaciones/${id}/aprobar`);
    $('#modalAprobar').modal('show');
}

function rechazar(id) {
    $('#formRechazar').attr('action', `/admin/aprobaciones/${id}/rechazar`);
    $('#modalRechazar').modal('show');
}

$('#tiene_condiciones').on('change', function() {
    if ($(this).is(':checked')) {
        $('#condiciones-container').slideDown();
        agregarCondicion();
    } else {
        $('#condiciones-container').slideUp();
        $('#condiciones-list').empty();
        condicionCounter = 0;
    }
});

function agregarCondicion() {
    condicionCounter++;
    const html = `
        <div class="input-group mb-2" id="condicion-${condicionCounter}">
            <input type="text" 
                   name="condiciones[]" 
                   class="form-control" 
                   placeholder="Ej: Presentar garantía adicional">
            <div class="input-group-append">
                <button type="button" 
                        class="btn btn-danger" 
                        onclick="eliminarCondicion(${condicionCounter})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    $('#condiciones-list').append(html);
}

function eliminarCondicion(id) {
    $(`#condicion-${id}`).remove();
}

// Limpiar modales al cerrar
$('.modal').on('hidden.bs.modal', function() {
    $(this).find('form')[0].reset();
    $('#condiciones-list').empty();
    $('#condiciones-container').hide();
    $('#tiene_condiciones').prop('checked', false);
    condicionCounter = 0;
});
</script>
@stop
