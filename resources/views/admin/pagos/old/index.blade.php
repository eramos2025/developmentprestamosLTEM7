@extends('adminlte::page')

@section('title', 'Gestión de Pagos')

@section('content_header')
    <div class="row">
        <div class="col-md-6">
            <h4><i class="fas fa-money-check-alt"></i> Gestión de Pagos</h4>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.prestamos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Préstamos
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

{{-- Tarjetas de Resumen --}}
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $pagos->where('estado', 'pendiente')->count() }}</h3>
                <p>Pagos Pendientes</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $pagos->where('estado', 'pagado')->count() }}</h3>
                <p>Pagos Realizados</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $pagos->where('estado', 'vencido')->count() }}</h3>
                <p>Pagos Vencidos</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>S/ {{ number_format($pagos->whereIn('estado', ['pagado', 'pagado_parcial'])->sum('monto_pagado'), 2) }}</h3>
                <p>Total Cobrado</p>
            </div>
            <div class="icon">
                <i class="fas fa-dollar-sign"></i>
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
    <div class="card-body" style="display: none;">
        <form action="{{ route('admin.pagos.index') }}" method="GET">

            <div class="row">

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="prestamo_id">Préstamo</label>
                        <select name="prestamo_id" id="prestamo_id" class="form-control select2">
                            <option value="">Todos los préstamos</option>
                            @foreach($prestamos as $prestamo)
                                <option value="{{ $prestamo->id }}" {{ request('prestamo_id') == $prestamo->id ? 'selected' : '' }}>
                                    Préstamo #{{ $prestamo->id }} - {{ $prestamo->cliente->nombre }} {{ $prestamo->cliente->apellido }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control">
                            <option value="">Todos</option>
                            <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="pagado" {{ request('estado') == 'pagado' ? 'selected' : '' }}>Pagado</option>
                            <option value="pagado_parcial" {{ request('estado') == 'pagado_parcial' ? 'selected' : '' }}>Pago Parcial</option>
                            <option value="vencido" {{ request('estado') == 'vencido' ? 'selected' : '' }}>Vencido</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="fecha_desde">Desde</label>
                        <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}">
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="form-group">
                        <label for="fecha_hasta">Hasta</label>
                        <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}">
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <a href="{{ route('admin.pagos.index') }}" class="btn btn-secondary">
                                <i class="fas fa-eraser"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

</div>

{{-- Tabla de Pagos --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Lista de Pagos ({{ $pagos->total() }})</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th width="80">ID</th>
                        <th>Préstamo</th>
                        <th>Cliente</th>
                        <th class="text-center">Cuota #</th>
                        <th class="text-right">Monto Programado</th>
                        <th class="text-right">Monto Pagado</th>
                        <th class="text-right">Pendiente</th>
                        <th>Fecha Prog.</th>
                        <th>Fecha Pago</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pagos as $pago)
                        <tr class="{{ $pago->esta_vencido ? 'table-danger' : '' }}">
                            <td><strong>#{{ $pago->id }}</strong></td>
                            <td>
                                <a href="{{ route('admin.prestamos.show', $pago->prestamo_id) }}" class="text-primary">
                                    Préstamo #{{ $pago->prestamo_id }}
                                </a>
                            </td>
                            <td>
                                {{ $pago->prestamo->cliente->nombre ?? 'N/A' }} 
                                {{ $pago->prestamo->cliente->apellido ?? '' }}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $pago->nro_cuota }}</span>
                            </td>
                            <td class="text-right">S/ {{ number_format($pago->monto_programado, 2) }}</td>
                            <td class="text-right">
                                @if($pago->monto_pagado > 0)
                                    <span class="text-success"><strong>S/ {{ number_format($pago->monto_pagado, 2) }}</strong></span>
                                @else
                                    <span class="text-muted">S/ 0.00</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($pago->monto_pendiente > 0)
                                    <span class="text-danger"><strong>S/ {{ number_format($pago->monto_pendiente, 2) }}</strong></span>
                                @else
                                    <span class="text-muted">S/ 0.00</span>
                                @endif
                            </td>
                            <td>{{ $pago->fecha_programada->format('d/m/Y') }}</td>
                            <td>
                                @if($pago->fecha_pago)
                                    {{ $pago->fecha_pago->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge badge-{{ $pago->estado_badge }}">
                                    {{ $pago->estado_formateado }}
                                </span>
                                @if($pago->esta_vencido && $pago->estado === 'pendiente')
                                    <br>
                                    <small class="text-danger">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        {{ $pago->dias_mora_calculados }} días mora
                                    </small>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    {{-- Ver Detalle --}}
                                    <a href="{{ route('admin.pagos.show', $pago->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Registrar Pago --}}
                                    @if(in_array($pago->estado, ['pendiente', 'vencido', 'pagado_parcial']))
                                        <a href="{{ route('admin.pagos.create', [$pago->prestamo_id, $pago->id]) }}" 
                                           class="btn btn-sm btn-success" 
                                           title="Registrar pago">
                                            <i class="fas fa-dollar-sign"></i>
                                        </a>
                                    @endif

                                    {{-- Ver Comprobante --}}
                                    @if(in_array($pago->estado, ['pagado', 'pagado_parcial']))
                                        <a href="{{ route('admin.pagos.comprobante', $pago->id) }}" 
                                           class="btn btn-sm btn-primary" 
                                           title="Ver comprobante"
                                           target="_blank">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                    @endif

                                    {{-- Anular Pago --}}
                                    @if(in_array($pago->estado, ['pagado', 'pagado_parcial']))
                                        <form action="{{ route('admin.pagos.anular', $pago->id) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('¿Está seguro de anular este pago?');">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger" 
                                                    title="Anular pago">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>No hay pagos registrados</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="thead-dark">
                    <tr>
                        <th colspan="4" class="text-right">TOTALES:</th>
                        <th class="text-right">S/ {{ number_format($pagos->sum('monto_programado'), 2) }}</th>
                        <th class="text-right">S/ {{ number_format($pagos->sum('monto_pagado'), 2) }}</th>
                        <th class="text-right">S/ {{ number_format($pagos->sum('monto_pendiente'), 2) }}</th>
                        <th colspan="4"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card-footer">
        <div class="row">
            <div class="col-md-6">
                <p class="text-muted mb-0">
                    Mostrando {{ $pagos->firstItem() ?? 0 }} a {{ $pagos->lastItem() ?? 0 }} 
                    de {{ $pagos->total() }} registros
                </p>
            </div>
            <div class="col-md-6">
                {{ $pagos->links() }}
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .table-danger {
        background-color: #f8d7da !important;
    }
    
    .small-box {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .select2-container .select2-selection--single {
        height: 38px !important;
    }
    
    .select2-selection__rendered {
        line-height: 38px !important;
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Inicializar Select2
    $('.select2').select2({
        placeholder: "Seleccione una opción...",
        allowClear: true,
        width: '100%'
    });
    
    // Auto-submit cuando cambia el filtro de estado
    $('#estado').on('change', function() {
        if ($(this).val() !== '') {
            $(this).closest('form').submit();
        }
    });
});
</script>
@stop