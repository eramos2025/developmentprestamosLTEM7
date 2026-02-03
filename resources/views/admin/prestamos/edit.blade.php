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

{{-- Alerta si el préstamo no puede ser editado --}}
@if(!$prestamo->puedeSerEditado())
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Atención:</strong> {{ $prestamo->mensaje_bloqueo_edicion }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

{{-- <form action="{{ url('admin/prestamos/create') }}" method="POST" enctype="multipart/form-data">  --}}
    <form action="{{ route('admin.prestamos.update', $prestamo->id) }}" method="POST" id="form-prestamo" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card-body">

    {{-- ====== NAV TABS ====== --}}
    <ul class="nav nav-tabs" id="prestamo-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="tab-datos-tab" data-toggle="tab" href="#tab-datos" role="tab">
                <i class="fas fa-file-invoice-dollar"></i> Datos del Préstamo
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" id="tab-partida-tab" data-toggle="tab" href="#tab-partida" role="tab">
                <i class="fas fa-file-contract"></i> Partida Registral
                <small class="text-muted">(opcional)</small>
            </a>
        </li>

        <li class="nav-item">
            {{-- <a class="nav-link disabled" id="tab-archivos-tab" style="cursor: not-allowed; opacity: 0.5;"> --}}
            <a class="nav-link" id="tab-archivos-tab" data-toggle="tab" href="#tab-archivos" role="tab">
                <i class="fas fa-cloud-upload-alt"></i> Archivos Relacionados
                <span class="badge badge-info">{{ $prestamo->archivos->count() }}</span>
            </a>
        </li>
    </ul>

    {{-- ====== CONTENIDO DE LAS PESTAÑAS ====== --}}
    <div class="tab-content mt-3" id="prestamo-tabs-content">


        {{-- ===== TAB 1: DATOS DEL PRÉSTAMO ===== --}}
        <div class="tab-pane fade show active" id="tab-datos" role="tabpanel">
    {{-- Card: Datos del Cliente e Inversionista --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Información: Empresario - Inversionista</h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        {{-- COLUMNA CLIENTE --}}
                        <div class="col-md-6">
                            <div class="border border-info rounded p-3">

                                {{-- Buscador Cliente --}}
                                <div class="form-group">
                                    <label for="cliente_id">
                                        <i class="fas fa-id-card"></i> Búsqueda del Empresario <span class="text-danger">*</span>
                                    </label>
                                    @if($prestamo->puedeSerEditado())
                                        {{-- ✅ Modo EDITABLE: Select normal con name y required --}}
                                        <select name="cliente_id" id="cliente_id" class="form-control select2" required>
                                            <option value="">Busque cliente...</option>
                                            @foreach($clientes as $cliente)
                                                <option value="{{$cliente->id}}" @if($prestamo->cliente_id == $cliente->id) selected @endif>
                                                    {{$cliente->nro_documento.' - '.$cliente->apellido.', '.$cliente->nombre}}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        {{-- ✅ Modo NO EDITABLE: Input hidden + Select disabled SIN name --}}
                                        <input type="hidden" name="cliente_id" value="{{ $prestamo->cliente_id }}">
                                        <select id="cliente_id" class="form-control select2" disabled>
                                            <option value="{{ $prestamo->cliente_id }}" selected>
                                                {{ $prestamo->cliente->nro_documento }} - {{ $prestamo->cliente->apellido }}, {{ $prestamo->cliente->nombre }}
                                            </option>
                                        </select>
                                    @endif

                                    @error('cliente_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Información del Cliente --}}
                                <div id="contenido_cliente" style="display: @if($prestamo->cliente) block @else none @endif;">
                                    <div class="alert alert-info mb-3" style="background-color: #17a2b8; color: white; border: none;">
                                        <i class="fas fa-info-circle"></i> <strong>Cliente seleccionado</strong>
                                        <button type="button" class="close" onclick="ClienteModule.limpiarDatos()" style="color: white; opacity: 0.8;">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="nro_documento_cliente">Nro de Documento</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nro_documento_cliente" value="{{ $prestamo->cliente->nro_documento ?? '' }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="nombres_cliente">Nombres</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nombres_cliente" value="{{ ($prestamo->cliente->nombre ?? '') . ' ' . ($prestamo->cliente->apellido ?? '') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- COLUMNA INVERSIONISTA --}}
                        <div class="col-md-6">
                            <div class="border border-info rounded p-3">
                                {{-- Buscador Inversionista --}}
                                <div class="form-group">
                                    <label for="inversionista_id">
                                        <i class="fas fa-hand-holding-usd"></i> Búsqueda del Inversionista <span class="text-danger">*</span>
                                    </label>

                                    @if($prestamo->puedeSerEditado())
                                        {{-- ✅ Modo EDITABLE: Select normal con name y required --}}
                                        <select name="inversionista_id" id="inversionista_id" class="form-control select2" required>
                                            <option value="">Busque inversionista...</option>
                                            @foreach($inversionistas as $inversionista)
                                                <option value="{{$inversionista->id}}" @if($prestamo->inversionista_id == $inversionista->id) selected @endif>
                                                    {{$inversionista->nro_documento.' - '.$inversionista->apellido.', '.$inversionista->nombre}}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        {{-- ✅ Modo NO EDITABLE: Input hidden + Select disabled SIN name --}}
                                        <input type="hidden" name="inversionista_id" value="{{ $prestamo->inversionista_id }}">
                                        <select id="inversionista_id" class="form-control select2" disabled>
                                            <option value="{{ $prestamo->inversionista_id }}" selected>
                                                {{ $prestamo->inversionista->nro_documento }} - {{ $prestamo->inversionista->apellido }}, {{ $prestamo->inversionista->nombre }}
                                            </option>
                                        </select>
                                    @endif

                                    @error('inversionista_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Información del Inversionista --}}
                                <div id="contenido_inversionista" style="display: @if($prestamo->inversionista) block @else none @endif;">
                                    <div class="alert alert-info mb-3" style="background-color: #17a2b8; color: white; border: none;">
                                        <i class="fas fa-info-circle"></i> <strong>Inversionista seleccionado</strong>
                                        <button type="button" class="close" onclick="InversionistaModule.limpiarDatos()" style="color: white; opacity: 0.8;">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="nro_documento_inversionista">Nro de Documento</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nro_documento_inversionista" value="{{ $prestamo->inversionista->nro_documento ?? '' }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label for="nombres_inversionista">Nombres</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control bg-light" id="nombres_inversionista" value="{{ ($prestamo->inversionista->nombre ?? '') . ' ' . ($prestamo->inversionista->apellido ?? '') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Preloader elegante --}}
    <div id="loading_overlay" style="display: none;">
        <div class="overlay-content">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Cargando...</span>
            </div>
            <p class="mt-2 text-muted" id="loading_message">
                Cargando información...
            </p>
        </div>
    </div>

    {{-- Card: Datos del Préstamo --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Datos del préstamo</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        {{-- Tipo de Préstamo --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tipo_prestamo_id">Tipo de Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file-contract"></i></span>
                                    </div>
                                    <select name="tipo_prestamo_id" id="tipo_prestamo_id" class="form-control" required>
                                        <option value="">Seleccione tipo...</option>
                                        @foreach($tiposPrestamo as $tipo)
                                            <option value="{{$tipo->id}}" {{ $prestamo->tipo_prestamo_id == $tipo->id ? 'selected' : '' }}>
                                                {{$tipo->metodo_calculo}} 
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('tipo_prestamo_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- ⭐ FRECUENCIA DE PAGO (Select Dependiente) ⭐ --}}
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="frecuencia_pago">Tipo de Periodo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                    </div>
                                    <select name="frecuencia_pago" id="frecuencia_pago" class="form-control" required>
                                        <option value="{{ $prestamo->frecuencia_pago }}">
                                            {{ $prestamo->frecuencia_nombre }}
                                        </option>
                                    </select>
                                </div>
                                @error('frecuencia_pago')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Las opciones dependen del tipo de préstamo seleccionado
                                </small>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="monto_prestamo">Monto del Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-comment-dollar"></i></span>
                                    </div>
                                    <input type="number" step="0.01" class="form-control" name="monto_prestamo" 
                                           id="monto_prestamo" value="{{ old('monto_prestamo', $prestamo->monto_prestamo) }}" @if(!$prestamo->puedeSerEditado()) readonly @endif required>
                                </div>
                                @error('monto_prestamo')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="tasa_interes">% Tasa <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" 
                                        class="form-control" name="tasa_interes" 
                                        id="tasa_interes" value="{{ old('tasa_interes', $prestamo->tasa_interes) }}" @if(!$prestamo->puedeSerEditado()) readonly @endif required>
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-percentage"></i></span>
                                    </div>
                                </div>
                                @error('tasa_interes')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="nro_total_cuotas">Número de Cuotas <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                                    </div>
                                    <input type="number" class="form-control" name="nro_total_cuotas" 
                                           id="nro_total_cuotas" value="{{ old('nro_total_cuotas', $prestamo->nro_total_cuotas) }}" @if(!$prestamo->puedeSerEditado()) readonly @endif required>
                                </div>
                                @error('nro_total_cuotas')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="observaciones_generales">Observaciones</label>
                                <textarea class="form-control" name="observaciones_generales" 
                                        id="observaciones_generales" rows="2" @if(!$prestamo->puedeSerEditado()) readonly @endif
                                        placeholder="Ingrese observaciones adicionales...">{{ old('observaciones_generales', $prestamo->observaciones_generales) }}</textarea>
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="fecha_desembolso">Fecha del Préstamo <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="date" class="form-control" name="fecha_desembolso" 
                                           id="fecha_desembolso" value="{{ old('fecha_desembolso', $prestamo->fecha_desembolso->format('Y-m-d')) }}" @if(!$prestamo->puedeSerEditado()) readonly @endif required>
                                </div>
                                @error('fecha_desembolso')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>


                        <div class="col-md-4 d-flex align-items-center justify-content-center">
                            <button type="button" id="btn_calcular" class="btn btn-info btn-lg mt-3 mt-md-0">
                                <i class="fas fa-calculator"></i> Calcular Préstamo
                            </button>
                        </div>


                    </div>



                    {{-- Resultados del Cálculo --}}
                    <div id="resultado_calculo" style="display: none;">
                        <hr>
                        <h5 class="text-center mb-3"><i class="fas fa-chart-line"></i> Resumen del Préstamo</h5>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Cuota Mensual</span>
                                        <span class="info-box-number" id="display_cuota">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box bg-success">
                                    <span class="info-box-icon"><i class="fas fa-percentage"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Interés</span>
                                        <span class="info-box-number" id="display_interes">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box bg-warning">
                                    <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total a Pagar</span>
                                        <span class="info-box-number" id="display_total">S/ 0.00</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="info-box bg-primary">
                                    <span class="info-box-icon"><i class="fas fa-calendar-check"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Frecuencia</span>
                                        <span class="info-box-number" id="display_frecuencia">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{--  TABLA DE AMORTIZACIÓN  --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-outline card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title">
                                            <i class="fas fa-table"></i> Tabla de Amortización
                                        </h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-success btn-sm" id="btn_exportar_excel">
                                                <i class="fas fa-file-excel"></i> Excel
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" id="btn_exportar_pdf">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive" style="max-height: 500px;">
                                            <table class="table table-sm table-striped table-hover" id="tabla_amortizacion">
                                                <thead class="thead-dark" style="position: sticky; top: 0; z-index: 10;">
                                                    <tr>
                                                        <th class="text-center" width="60">#</th>
                                                        <th class="text-right">Fecha Pago</th>
                                                        <th class="text-right">Saldo Inicial</th>
                                                        <th class="text-right">Interés</th>
                                                        <th class="text-right">Amortización</th>
                                                        <th class="text-right">Cuota</th>
                                                        <!--<th class="text-right">Saldo Final</th>-->
                                                    </tr>
                                                </thead>
                                                <tbody id="tbody_amortizacion">
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">
                                                            <i class="fas fa-info-circle"></i> No hay datos para mostrar
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot class="thead-dark" style="position: sticky; bottom: 0;">
                                                    <tr>
                                                        <th colspan="3" class="text-right">TOTALES:</th>
                                                        <th class="text-right" id="total_intereses">S/ 0.00</th>
                                                        <th class="text-right" id="total_amortizaciones">S/ 0.00</th>
                                                        <th class="text-right" id="total_cuotas">S/ 0.00</th>
                                                        <!--<th class="text-right">-</th>-->
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>




                </div>
            </div>
        </div>
    </div>

        </div> {{-- /tab-pane tab-datos --}}

        {{-- ===== TAB 2: PARTIDA REGISTRAL ===== --}}
        <div class="tab-pane fade" id="tab-partida" role="tabpanel">
            
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-contract"></i> Información de Partida Registral
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Nota:</strong> Puede registrar la partida registral ahora o agregarla después desde la opción de editar.
                    </div>

                    <div class="row">
                        {{-- Número de Partida Registral --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="numero_partida_registral">
                                    <i class="fas fa-hashtag"></i> Número de Partida Registral
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file-alt"></i></span>
                                    </div>
                                    <input type="text" 
                                           name="numero_partida_registral" 
                                           id="numero_partida_registral" 
                                           class="form-control @error('numero_partida_registral') is-invalid @enderror"
                                           value="{{ old('numero_partida_registral', $prestamo->numero_partida_registral) }}"
                                           placeholder="Ej: 12345678"
                                           maxlength="100">
                                </div>
                                @error('numero_partida_registral')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <small class="form-text text-muted">
                                    Número de partida registral (opcional)
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> {{-- /tab-pane tab-partida --}}

        {{-- ===== TAB 3: ARCHIVOS  ===== --}}
        <div class="tab-pane fade" id="tab-archivos" role="tabpanel" aria-labelledby="tab-archivos-tab">
            
                            <div class="form-group">
                                <label for="archivos">Archivos Relacionados</label>
                                
                            
                            {{-- ========== ARCHIVOS EXISTENTES ========== --}}
                            @if($prestamo->archivos->count() > 0)
                            <div class="card card-warning mb-4">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-folder-open"></i> Archivos Actuales
                                    </h3>
                                    <span class="badge badge-light float-right">{{ $prestamo->archivos->count() }}</span>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($prestamo->archivos as $archivo)
                                        <div class="col-md-3 col-sm-6 mb-3" id="archivo-card-{{ $archivo->id }}">
                                            <div class="card archivo-card">
                                                @php
                                                    $extension = pathinfo($archivo->nombre, PATHINFO_EXTENSION);
                                                    $esImagen = in_array(strtolower($extension), ['jpg', 'jpeg', 'png']);
                                                @endphp

                                                @if($esImagen)
                                                    <img src="{{ Storage::url($archivo->ruta) }}" 
                                                         class="card-img-top" 
                                                         style="height: 120px; object-fit: cover;"
                                                         alt="{{ $archivo->nombre }}">
                                                @else
                                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                                         style="height: 120px;">
                                                        <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                                    </div>
                                                @endif

                                                <div class="card-body p-2">
                                                    <p class="card-text text-truncate mb-2" 
                                                       style="font-size: 0.8rem;" 
                                                       title="{{ $archivo->nombre }}">
                                                        {{ $archivo->nombre }}
                                                    </p>
                                                    
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" 
                                                               class="custom-control-input archivo-eliminar-check" 
                                                               name="archivos_eliminar[]" 
                                                               value="{{ $archivo->id }}" 
                                                               id="eliminar_archivo_{{ $archivo->id }}"
                                                               onchange="marcarArchivoEliminacion(this, 'archivo-card-{{ $archivo->id }}')">
                                                        <label class="custom-control-label text-danger" 
                                                               for="eliminar_archivo_{{ $archivo->id }}">
                                                            <small><i class="fas fa-trash"></i> Eliminar</small>
                                                        </label>
                                                    </div>

                                                    <a href="{{ Storage::url($archivo->ruta) }}" 
                                                       target="_blank" 
                                                       class="btn btn-info btn-xs btn-block mt-2">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> No hay archivos adjuntos
                            </div>
                            @endif

                            {{-- ========== AGREGAR NUEVOS ARCHIVOS ========== --}}
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-cloud-upload-alt"></i> Agregar Nuevos Archivos
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="text-center p-4 border rounded" 
                                         style="background: #f8f9fa; cursor: pointer;"
                                         onclick="document.getElementById('archivos').click()">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-2"></i>
                                        <p class="mb-0">Haz clic aquí para seleccionar archivos</p>
                                        <small class="text-muted">JPG, PNG, PDF (máx. 5MB cada uno)</small>
                                    </div>
                                    
                                    <input type="file" 
                                           class="d-none" 
                                           id="archivos" 
                                           name="archivos[]" 
                                           multiple
                                           accept=".jpg,.jpeg,.png,.pdf"
                                           onchange="mostrarArchivosConPreview(this)">
                                    
                                    <div id="preview-archivos" class="row mt-3"></div>
                                </div>
                            </div>


                        </div>
            
        </div>



        </div> {{-- /tab-content --}}
    </div> {{-- /card-body --}}

        {{-- Botones de Acción --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="text-center">
                        @if($prestamo->puedeSerEditado())
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Actualizar Préstamo
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary btn-lg" disabled>
                                <i class="fas fa-lock"></i> Préstamo No Editable
                            </button>
                        @endif

                        <a href="{{ route('admin.prestamos.index', $prestamo->id) }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Volver al Listado
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>

</form>

@stop

@section('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>

    /* Select2 Styles */
    .select2-container .select2-selection--single {
        height: 40px !important;
    }
    .select2-selection__rendered {
        line-height: 40px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }

    /* Loading Overlay */
    #loading_overlay {
        position: relative;
        padding: 30px;
        text-align: center;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 8px;
        margin: 20px 0;
        animation: fadeIn 0.3s ease-in;
    }

    .overlay-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .spinner-border {
        width: 3rem;
        height: 3rem;
        border-width: 0.3rem;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
        from { opacity: 0; max-height: 0; transform: translateY(-20px); }
        to { opacity: 1; max-height: 2000px; transform: translateY(0); }
    }

    #contenido_cliente, #contenido_inversionista, #resultado_calculo {
        animation: slideDown 0.5s ease-out;
    }

    /* Info Box */
    .info-box {
        min-height: 90px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .info-box-number {
        font-weight: bold !important;
        font-size: 1.2rem !important;
    }

    /* Tabla de Amortización */
    #tabla_amortizacion {
        font-size: 0.9rem;
    }

    #tabla_amortizacion thead th {
        background-color: #343a40;
        color: white;
        font-weight: 600;
        border-color: #454d55;
    }

    #tabla_amortizacion tfoot th {
        background-color: #343a40;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    #tabla_amortizacion tbody tr:hover {
        background-color: #f8f9fa;
    }

    #tabla_amortizacion tbody tr:nth-child(5n) {
        background-color: #e9ecef;
        font-weight: 600;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Scrollbar personalizado */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    #frecuencia_pago:disabled {
        background-color: #f4f6f9;
        cursor: not-allowed;
        opacity: 0.7;
    }

    #frecuencia_pago:disabled + .select2-container {
        pointer-events: none;
        opacity: 0.7;
    }
    </style>
@stop


@section('js')
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>

        // ============================================
        // MÓDULO: TABLA DE AMORTIZACIÓN
        // ============================================
        const TablaAmortizacionModule = {
            tablaData: [],
            
            /**
             * Renderizar tabla de amortización
             */
            renderizar: function(data) {
                this.tablaData = data;
                const tbody = $('#tbody_amortizacion');
                tbody.empty();
                
                if (!data || data.length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="fas fa-info-circle"></i> No hay datos para mostrar
                            </td>
                        </tr>
                    `);
                    return;
                }

                // Variables para totales
                let totalCuotas = 0;
                let totalIntereses = 0;
                let totalAmortizaciones = 0;

                // Generar filas
                data.forEach((row, index) => {
                    // Acumular totales
                    totalCuotas += parseFloat(row.cuota || 0);
                    totalIntereses += parseFloat(row.interes || 0);
                    totalAmortizaciones += parseFloat(row.amortizacion || 0);

                    // Crear fila
                    const tr = $('<tr></tr>');
                    tr.append(`<td class="text-center"><strong>${row.numero || (index + 1)}</strong></td>`);
                    tr.append(`<td class="text-right">${row.fecha_pago || '-'}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.saldo_inicial || 0)}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.interes || 0)}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.amortizacion || 0)}</td>`);
                    tr.append(`<td class="text-right">S/ ${this.formatNumber(row.cuota || 0)}</td>`);
                    //tr.append(`<td class="text-right">S/ ${this.formatNumber(row.saldo_final || 0)}</td>`);
                    
                    tbody.append(tr);
                });

                // Actualizar totales en el footer
                $('#total_intereses').text('S/ ' + this.formatNumber(totalIntereses));
                $('#total_amortizaciones').text('S/ ' + this.formatNumber(totalAmortizaciones));
                $('#total_cuotas').text('S/ ' + this.formatNumber(totalCuotas));
            },

            /**
             * Formatear número con comas
             */
            formatNumber: function(num) {
                return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            },

            /**
             * Exportar a Excel
             */
            exportarExcel: function() {
                if (this.tablaData.length === 0) {
                    toastr.warning('No hay datos para exportar', 'Advertencia');
                    return;
                }

                // Crear HTML de la tabla
                let html = '<table border="1">';
                html += '<thead><tr>';
                html += '<th>#</th><th>Fecha Pago</th><th>Saldo Inicial</th>';
                html += '<th>Interés</th><th>Amortización</th><th>Cuota</th>';
                //html += '<th>Interés</th><th>Amortización</th><th>Saldo Final</th>';
                html += '</tr></thead><tbody>';

                this.tablaData.forEach((row, index) => {
                    html += '<tr>';
                    html += `<td>${index + 1}</td>`;
                    html += `<td>${row.fecha_pago || '-'}</td>`;
                    html += `<td>${row.saldo_inicial || 0}</td>`;
                    html += `<td>${row.interes || 0}</td>`;
                    html += `<td>${row.amortizacion || 0}</td>`;
                    html += `<td>${row.cuota || 0}</td>`;
                    //html += `<td>${row.saldo_final || 0}</td>`;
                    html += '</tr>';
                });

                html += '</tbody></table>';

                // Descargar
                const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'tabla_amortizacion_' + new Date().getTime() + '.xls';
                a.click();
                window.URL.revokeObjectURL(url);

                toastr.success('Tabla exportada correctamente', 'Éxito');
            },

            /**
             * Exportar a PDF
             */
            exportarPDF: function() {
                if (this.tablaData.length === 0) {
                    toastr.warning('No hay datos para exportar', 'Advertencia');
                    return;
                }

                toastr.info('Funcionalidad de PDF en desarrollo', 'Información');
                // Aquí puedes implementar jsPDF o similar
            },

            /**
             * Limpiar tabla
             */
            limpiar: function() {
                this.tablaData = [];
                $('#tbody_amortizacion').html(`
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            <i class="fas fa-info-circle"></i> No hay datos para mostrar
                        </td>
                    </tr>
                `);
                $('#total_cuotas, #total_intereses, #total_amortizaciones').text('S/ 0.00');
            }
        };


        // ============================================
        // MÓDULO: CÁLCULO DE PRÉSTAMO (MODIFICADO)
        // ============================================
        const CalculoPrestamoModule = {
            btnCalcularId: '#btn_calcular',
            resultadoId: '#resultado_calculo',
            
            /**
             * Calcular préstamo
             */
            calcular: function() {
                // Validaciones
                const montoPrestamo = parseFloat($('#monto_prestamo').val());
                const tipoPrestamo = $('#tipo_prestamo_id').val();
                const nroCuotas = parseInt($('#nro_total_cuotas').val());
                const tasaInteres = parseFloat($('#tasa_interes').val());
                const frecuenciaPago = $('#frecuencia_pago').val();

                const fechaDesembolso = $('#fecha_desembolso').val();
                //const fechaDesembolsoString = $('#fecha_prestamo').val();
                //const fechaDesembolso = new Date(fechaDesembolsoString);

                //const observaciones = $('#observaciones').val();
                //const numero_partida_registral = $('#numero_partida_registral').val();

                if (!montoPrestamo || montoPrestamo <= 0) {
                    toastr.warning('Ingrese un monto válido', 'Validación');
                    $('#monto_prestamo').focus();
                    return;
                }

                if (!tipoPrestamo) {
                    toastr.warning('Seleccione un tipo de préstamo', 'Validación');
                    $('#tipo_prestamo_id').focus();
                    return;
                }

                if (!nroCuotas || nroCuotas <= 0) {
                    toastr.warning('Ingrese un número de cuotas válido', 'Validación');
                    $('#nro_total_cuotas').focus();
                    return;
                }

                if (!tasaInteres || tasaInteres <= 0) {
                    toastr.warning('Ingrese una tasa de interés válida', 'Validación');
                    $('#tasa_interes').focus();
                    return;
                }

                if (!frecuenciaPago) {
                    toastr.warning('Seleccione una frecuencia de pago', 'Validación');
                    $('#frecuencia_pago').focus();
                    return;
                }

                // Deshabilitar botón
                $(this.btnCalcularId).prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Calculando...');


                // AJAX
                $.ajax({
                    url: "{{ route('admin.prestamos.calcular') }}",
                    type: 'POST',
                    dataType: 'json',
                    timeout: 30000,
                    data: {
                        _token: '{{ csrf_token() }}',
                        monto_prestamo: montoPrestamo,
                        tipo_prestamo_id: tipoPrestamo,
                        nro_cuotas: nroCuotas,
                        tasa_interes: tasaInteres,
                        frecuencia_pago: frecuenciaPago,
                        fecha_desembolso: fechaDesembolso
                    },
                    success: (response) => this.onSuccess(response),
                    error: (xhr, status, error) => this.onError(xhr, status, error)
                });
            },
            
            /**
             * Callback de éxito
             */
            onSuccess: function(response) {
                // Mostrar resumen
                $('#display_cuota').text('S/ ' + response.cuota_fija);
                $('#display_interes').text('S/ ' + response.total_interes);
                $('#display_total').text('S/ ' + response.monto_total);
                $('#display_frecuencia').text(response.frecuencia || 'N/A');
                
                // ⭐ RENDERIZAR TABLA DE AMORTIZACIÓN ⭐
                if (response.tabla_amortizacion) {
                    TablaAmortizacionModule.renderizar(response.tabla_amortizacion);
                }
                
                // Mostrar contenedor de resultados
                $(this.resultadoId).slideDown(400);
                
                // Restaurar botón
                $(this.btnCalcularId).prop('disabled', false)
                    .html('<i class="fas fa-calculator"></i> Calcular Préstamo');
                
                toastr.success('Cálculo realizado correctamente', 'Éxito');
            },
            
            /**
             * Callback de error
             */
            onError: function(xhr, status, error) {
                let errorMsg = 'Error al calcular el préstamo';
                
                if (status === 'timeout') {
                    errorMsg = 'Tiempo de espera excedido';
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                } else if (xhr.status === 404) {
                    errorMsg = 'Ruta no encontrada';
                } else if (xhr.status === 500) {
                    errorMsg = 'Error del servidor';
                } else if (xhr.status === 419) {
                    errorMsg = 'Token CSRF expirado. Recarga la página.';
                }
                
                toastr.error(errorMsg, 'Error');
                $(this.resultadoId).hide();
                
                // Restaurar botón
                $(this.btnCalcularId).prop('disabled', false)
                    .html('<i class="fas fa-calculator"></i> Calcular Préstamo');
            },
            
            /**
             * Ocultar resultados
             */
            ocultarResultados: function() {
                $(this.resultadoId).hide();
                TablaAmortizacionModule.limpiar();
            }
        };

        // ============================================
        // MÓDULO: UI Controls
        // ============================================
        const UIControls = {
            /**
             * Mostrar preloader con mensaje personalizado
             */
            showLoader: function(message = 'Cargando información...') {
                $('#loading_message').text(message);
                $('#loading_overlay').fadeIn(300);
            },
            
            /**
             * Ocultar preloader
             */
            hideLoader: function() {
                $('#loading_overlay').fadeOut(300);
            },
            
            /**
             * Mostrar/ocultar elemento con animación
             */
            toggleElement: function(selector, show = true) {
                if (show) {
                    $(selector).slideDown(400);
                } else {
                    $(selector).slideUp(300);
                }
            },
            
            /**
             * Habilitar/deshabilitar elemento
             */
            toggleDisable: function(selector, disable = true) {
                $(selector).prop('disabled', disable);
            },
            
            /**
             * Cambiar estado de botón con spinner
             */
            toggleButton: function(selector, loading = true, originalText = '') {
                const $btn = $(selector);
                if (loading) {
                    const currentText = $btn.html();
                    $btn.data('original-text', currentText)
                        .prop('disabled', true)
                        .html('<i class="fas fa-spinner fa-spin"></i> Procesando...');
                } else {
                    const text = originalText || $btn.data('original-text') || 'Procesar';
                    $btn.prop('disabled', false).html(text);
                }
            }
        };
        
        // ============================================
        // MÓDULO: AJAX Requests
        // ============================================
        const AjaxModule = {
            /**
             * Configuración base para peticiones AJAX
             */
            config: {
                timeout: 30000,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            },
            
            /**
             * Petición GET genérica
             */
            get: function(url, successCallback, errorCallback) {
                $.ajax({
                    url: url,
                    type: 'GET',
                    timeout: this.config.timeout,
                    headers: this.config.headers,
                    success: successCallback,
                    error: errorCallback
                });
            },
            
            /**
             * Petición POST genérica
             */
            post: function(url, data, successCallback, errorCallback) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    timeout: this.config.timeout,
                    headers: this.config.headers,
                    success: successCallback,
                    error: errorCallback
                });
            }
        };
        
        // ============================================
        // MÓDULO: Cliente
        // ============================================
        const ClienteModule = {
            containerId: '#contenido_cliente',
            selectId: '#cliente_id',
            
            /**
             * Cargar datos del cliente por AJAX
             */
            cargarDatos: function(clienteId) {
                if (!clienteId) {
                    this.limpiarDatos();
                    return;
                }
                
                // Mostrar preloader
                UIControls.showLoader('Cargando información del cliente...');
                UIControls.toggleDisable(this.selectId, true);
                UIControls.toggleElement(this.containerId, false);
                
                // Petición AJAX
                const url = '{{url("/admin/prestamos/clientes")}}/' + clienteId;
                
                AjaxModule.get(
                    url,
                    (cliente) => this.onSuccess(cliente),
                    (xhr, status, error) => this.onError(xhr, status, error)
                );
            },
            
            /**
             * Callback de éxito
             */
            onSuccess: function(cliente) {
                // Ocultar preloader
                UIControls.hideLoader();
                
                // Llenar campos
                $('#nro_documento_cliente').val(cliente.nro_documento || '');
                $('#nombres_cliente').val((cliente.nombre || '') + ' ' + (cliente.apellido || ''));
                
                // Mostrar contenedor con animación
                UIControls.toggleElement(this.containerId, true);
                UIControls.toggleDisable(this.selectId, false);
                
                // Notificación
                toastr.success('Datos del cliente cargados correctamente', 'Éxito');
            },
            
            /**
             * Callback de error
             */
            onError: function(xhr, status, error) {
                UIControls.hideLoader();
                UIControls.toggleDisable(this.selectId, false);
                
                let errorMsg = 'No se pudo obtener la información del cliente';
                
                if (status === 'timeout') {
                    errorMsg = 'Tiempo de espera excedido. Intente nuevamente.';
                } else if (xhr.status === 404) {
                    errorMsg = 'Cliente no encontrado';
                }
                
                toastr.error(errorMsg, 'Error');
                console.error('Error:', error);
            },
            
            /**
             * Limpiar datos del cliente
             */
            limpiarDatos: function() {
                $('#nro_documento_cliente').val('');
                $('#nombres_cliente').val('');
                $(this.containerId).slideUp(300);
                $(this.selectId).val('').trigger('change');
            }
        };
        
        // ============================================
        // MÓDULO: Inversionista
        // ============================================
        const InversionistaModule = {
            containerId: '#contenido_inversionista',
            selectId: '#inversionista_id',
            
            /**
             * Cargar datos del inversionista por AJAX
             */
            cargarDatos: function(inversionistaId) {
                if (!inversionistaId) {
                    this.limpiarDatos();
                    return;
                }
                
                // Mostrar preloader
                UIControls.showLoader('Cargando información del inversionista...');
                UIControls.toggleDisable(this.selectId, true);
                UIControls.toggleElement(this.containerId, false);
                
                // Petición AJAX
                const url = '{{url("/admin/prestamos/inversionistas")}}/' + inversionistaId;
                
                AjaxModule.get(
                    url,
                    (inversionista) => this.onSuccess(inversionista),
                    (xhr, status, error) => this.onError(xhr, status, error)
                );
            },
            
            /**
             * Callback de éxito
             */
            onSuccess: function(inversionista) {
                // Ocultar preloader
                UIControls.hideLoader();
                
                // Llenar campos
                $('#nro_documento_inversionista').val(inversionista.nro_documento || '');
                $('#nombres_inversionista').val((inversionista.nombre || '') + ' ' + (inversionista.apellido || ''));
                
                // Mostrar contenedor con animación
                UIControls.toggleElement(this.containerId, true);
                UIControls.toggleDisable(this.selectId, false);
                
                // Notificación
                toastr.success('Datos del inversionista cargados correctamente', 'Éxito');
            },
            
            /**
             * Callback de error
             */
            onError: function(xhr, status, error) {
                UIControls.hideLoader();
                UIControls.toggleDisable(this.selectId, false);
                
                let errorMsg = 'No se pudo obtener la información del inversionista';
                
                if (status === 'timeout') {
                    errorMsg = 'Tiempo de espera excedido. Intente nuevamente.';
                } else if (xhr.status === 404) {
                    errorMsg = 'Inversionista no encontrado';
                }
                
                toastr.error(errorMsg, 'Error');
                console.error('Error:', error);
            },
            
            /**
             * Limpiar datos del inversionista
             */
            limpiarDatos: function() {
                $('#nro_documento_inversionista').val('');
                $('#nombres_inversionista').val('');
                $(this.containerId).slideUp(300);
                $(this.selectId).val('').trigger('change');
            }
        };
        

        // ============================================
        // MÓDULO: Selects Dependientes
        // ============================================
        const DependentSelectsModule = {
            /**
             * Cargar frecuencias de pago según tipo de préstamo
             */
            cargarFrecuenciasPago: function(tipoPrestamoId) {
                const $frecuencia = $('#frecuencia_pago');
                
                // Limpiar y deshabilitar
                $frecuencia.html('<option value="">Cargando...</option>')
                        .prop('disabled', true);
                
                if (!tipoPrestamoId) {
                    $frecuencia.html('<option value="">Seleccione primero un tipo de préstamo</option>');
                    return;
                }
                
                // Mostrar preloader
                UIControls.showLoader('Cargando frecuencias de pago...');
                
                // Petición AJAX
                const url = '/api/admin/tiposprestamos/'+ tipoPrestamoId +'/obtenerFrecuenciasHabilitadas';
                
                AjaxModule.get(
                    url,
                    (response) => this.onSuccessFrecuencias(response),
                    (xhr, status, error) => this.onErrorFrecuencias(xhr, status, error)
                );
            },
            
            /**
             * Callback de éxito al cargar frecuencias
             */
            onSuccessFrecuencias: function(response) {
                const $frecuencia = $('#frecuencia_pago');
                
                // Ocultar preloader
                UIControls.hideLoader();
                
                if (!response.success || !response.data || response.data.length === 0) {
                    $frecuencia.html('<option value="">No hay frecuencias disponibles</option>')
                            .prop('disabled', true);
                    
                    toastr.warning('Este tipo de préstamo no tiene frecuencias habilitadas', 'Advertencia');
                    return;
                }
                
                // Construir opciones
                let options = '<option value="">Seleccione tipo...</option>';
                
                response.data.forEach((frecuencia) => {
                    options += '<option value="' + frecuencia.codigo + '" ' +
                            'data-factor-anual="' + frecuencia.factor_anual + '" ' +
                            'data-dias="' + (frecuencia.dias || '') + '" ' +
                            'data-meses="' + (frecuencia.meses || '') + '" ' +
                            'data-codigo="' + frecuencia.codigo + '">' +
                            frecuencia.nombre +
                            '</option>';
                });
                
                // Actualizar select y habilitar
                $frecuencia.html(options)
                        .prop('disabled', false);
                
                // Reinicializar Select2 si está activo
                if ($frecuencia.hasClass('select2-hidden-accessible')) {
                    $frecuencia.select2('destroy').select2({
                        placeholder: "Seleccione una opción...",
                        allowClear: true,
                        width: '100%'
                    });
                }
                
                // Notificación
                toastr.success(response.data.length + ' frecuencias disponibles', 'Éxito');
            },
            
            /**
             * Callback de error al cargar frecuencias
             */
            onErrorFrecuencias: function(xhr, status, error) {
                const $frecuencia = $('#frecuencia_pago');
                
                // Ocultar preloader
                UIControls.hideLoader();
                
                $frecuencia.html('<option value="">Error al cargar</option>')
                        .prop('disabled', true);
                
                let errorMsg = 'Error al cargar frecuencias de pago';
                
                if (status === 'timeout') {
                    errorMsg = 'Tiempo de espera excedido. Intente nuevamente.';
                } else if (xhr.status === 404) {
                    errorMsg = 'Frecuencias no encontradas';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                
                toastr.error(errorMsg, 'Error');
                console.error('Error al cargar frecuencias:', error);
            },
            
            /**
             * Obtener datos de la frecuencia seleccionada
             */
            obtenerDatosFrecuencia: function() {
                const $frecuencia = $('#frecuencia_pago');
                const $selected = $frecuencia.find(':selected');
                
                if (!$frecuencia.val()) {
                    return null;
                }
                
                return {
                    id: parseInt($frecuencia.val()),
                    nombre: $selected.text().trim(),
                    factorAnual: parseFloat($selected.data('factor-anual')) || 0,
                    dias: parseInt($selected.data('dias')) || null,
                    meses: parseInt($selected.data('meses')) || null,
                    codigo: $selected.data('codigo') || ''
                };
            },
            
        };


        // ============================================
        // INICIALIZACIÓN Y EVENT LISTENERS
        // ============================================
        $(document).ready(function() {
            // Configuración de Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            
            // Inicializar Select2
            $('.select2').select2({
                placeholder: "Seleccione una opción...",
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function() {
                        return "No se encontraron resultados";
                    },
                    searching: function() {
                        return "Buscando...";
                    }
                }
            });
            
            // Event: Selección de Cliente
            $('#cliente_id').on('change', function() {
                ClienteModule.cargarDatos($(this).val());
            });
            
            // Event: Selección de Inversionista
            $('#inversionista_id').on('change', function() {
                InversionistaModule.cargarDatos($(this).val());
            });

            //***************************************************
            // ⭐ NUEVO: Event: Selección de Tipo de Préstamo ⭐
            $('#tipo_prestamo_id').on('change', function() {
                const tipoPrestamoId = $(this).val();
                
                // Cargar frecuencias de pago
                DependentSelectsModule.cargarFrecuenciasPago(tipoPrestamoId);
                
                // Ocultar resultados previos
                CalculoPrestamoModule.ocultarResultados();
            });
            
            // ⭐ NUEVO: Event: Cambio en frecuencia de pago ⭐
            $('#frecuencia_pago').on('change', function() {
                const frecuenciaData = DependentSelectsModule.obtenerDatosFrecuencia();
                
                if (frecuenciaData) {
                    console.log('Frecuencia seleccionada:', frecuenciaData);
                    
                    // Opcional: Calcular número de cuotas si hay plazo
                    const plazoMeses = parseFloat($('#plazo_meses').val()) || 0;
                    if (plazoMeses > 0) {
                        const numeroCuotas = DependentSelectsModule.calcularNumeroCuotas(plazoMeses);
                        console.log('Número de cuotas:', numeroCuotas);
                        // Puedes asignar a un campo si existe:
                        // $('#nro_total_cuotas').val(numeroCuotas);
                    }
                }
                
                // Ocultar resultados previos
                CalculoPrestamoModule.ocultarResultados();
            });            



            // Event: Cambios en campos de cálculo (ocultar resultados)
            $('#monto_prestamo, #nro_total_cuotas').on('input', function() {
                CalculoPrestamoModule.ocultarResultados();
            });
            
            //$('#tipo_prestamo_id').on('change', function() {
            //    CalculoPrestamoModule.ocultarResultados();
            //});
            

            //************************************************
            // Event: Botón calcular préstamo
            $(document).on('click', '#btn_calcular', function(e) {
                e.preventDefault();
                CalculoPrestamoModule.calcular();
                //calcularPrestamo();

            });

            // Event: Exportar Excel
            $('#btn_exportar_excel').on('click', function() {
                TablaAmortizacionModule.exportarExcel();
            });

            // Event: Exportar PDF
            $('#btn_exportar_pdf').on('click', function() {
                TablaAmortizacionModule.exportarPDF();
            });

        });


        // ============================================
        // FUNCIONES GLOBALES (compatibilidad)
        // ============================================
        
        /**
         * Función global para calcular préstamo
         */
        function calcularPrestamo() {

        CalculoPrestamoModule.calcular();

        // Test mostrar los resultados en el HTML
        /*   
        let modalidad       = document.getElementById('tipo_prestamo_id').value;
        let frecuencia      = document.getElementById('frecuencia_pago').value;
        let montoPrestado   = document.getElementById('monto_prestamo').value;        
        let tasa            = document.getElementById('tasa_interes').value;
        let desembolso      = document.getElementById('fecha_desembolso').value;        
        let nroCuotas       = document.getElementById('nro_total_cuotas').value;        
        let observaciones   = document.getElementById('observaciones').value;        

            alert(
                "Resultado del Préstamo:\n" +
                "Modalidad: " + modalidad + "\n" +
                "Periodo: " + frecuencia + "\n" +
                "Monto Prestado: $ " + montoPrestado + "\n" +
                "Tasa de Interes: % " + tasa + "\n" +
                "Fecha de Desembolso: " + desembolso + "\n" +
                "Número de Cuotas: " + nroCuotas + "\n" +
                "Observaciones: " + observaciones
            );
        */

        }

    
    // ============================================
    // FUNCIONES PARA VISUALIZACIÓN DE IMÁGENES
    // ============================================
    
    function verImagenGrande(src) {
        document.getElementById('imagenGrande').src = src;
        document.getElementById('modalImagen').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    
    function cerrarModal() {
        document.getElementById('modalImagen').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            cerrarModal();
        }
    });
    
    document.getElementById('imagenGrande')?.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    

    /* ============================================================
    FUNCIONES PARA MANEJAR CARGA DE ARCHIVOS
    ============================================================ */

    function mostrarArchivosConPreview(input) {
        const preview = document.getElementById('preview-archivos');
        const files = input.files;
        
        if (files.length === 0) {
            preview.innerHTML = '';
            return;
        }
        
        preview.innerHTML = '';
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const size = (file.size / 1024 / 1024).toFixed(2);
            
            const col = document.createElement('div');
            col.className = 'col-md-2 col-sm-4 col-6 mb-3';
            
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    col.innerHTML = `
                        <div class="card">
                            <img src="${e.target.result}" class="card-img-top" style="height: 100px; object-fit: cover;">
                            <div class="card-body p-2">
                                <p class="mb-1 small text-truncate" style="font-size: 0.75rem;" title="${file.name}">${file.name}</p>
                                <p class="mb-0 text-muted" style="font-size: 0.7rem;">${size} MB</p>
                            </div>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                const icon = file.type === 'application/pdf' ? 'fa-file-pdf text-danger' : 'fa-file text-secondary';
                col.innerHTML = `
                    <div class="card">
                        <div class="card-body text-center p-2">
                            <i class="fas ${icon}" style="font-size: 2.5rem;"></i>
                            <p class="mb-1 small text-truncate mt-2" style="font-size: 0.75rem;" title="${file.name}">${file.name}</p>
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;">${size} MB</p>
                        </div>
                    </div>
                `;
            }
            
            preview.appendChild(col);
        }
    }

    /* ============================================================
    VALIDACIONES Y CONFIRMACIONES
    ============================================================ */

    // Confirmar antes de enviar si hay elementos marcados para eliminar
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('form-prestamo'); // ✅ Usar ID específico
        let formSubmitting = false; // ✅ Flag para prevenir múltiples submits
        
        if (!form) {
            console.error('❌ Formulario #form-prestamo no encontrado');
            return;
        }
        
        console.log('✓ Formulario encontrado:', form);
        console.log('✓ Action:', form.action);
        console.log('✓ Method:', form.method);
        
        form.addEventListener('submit', function(e) {
            console.log('→ Evento submit disparado');
            
            // Si ya está procesando, permitir el submit
            if (formSubmitting) {
                console.log('✓ Formulario ya confirmado, enviando...');
                return true;
            }
            
            // Limpiar campos vacíos
            try {
                limpiarCamposVacios();
            } catch (error) {
                console.error('Error en limpiarCamposVacios:', error);
            }
            
            // Contar elementos a eliminar
            const archivosEliminar = document.querySelectorAll('input[name="archivos_eliminar[]"]:checked').length;
            
            console.log('Archivos a eliminar:', archivosEliminar);
            
            // Solo mostrar confirmación si hay elementos a eliminar
            if (archivosEliminar > 0) {
                e.preventDefault(); // ✅ Prevenir solo si hay confirmación pendiente
                console.log('⚠️ Mostrando confirmación...');
                
                let mensaje = '¿Estás seguro de guardar los cambios?<br><br>';
                mensaje += `- Se eliminarán <strong>${archivosEliminar} archivo(s)</strong>`;
                
                Swal.fire({
                    title: '¿Confirmar cambios?',
                    html: mensaje,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, guardar cambios',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log('✓ Usuario confirmó, enviando formulario...');
                        formSubmitting = true; // ✅ Marcar como confirmado
                        form.submit(); // ✅ Enviar formulario
                    } else {
                        console.log('✗ Usuario canceló');
                    }
                });
            } else {
                // Si no hay elementos a eliminar, dejar que el formulario se envíe normalmente
                console.log('✓ No hay elementos a eliminar, enviando formulario directamente...');
            }
        });
        
        // Botón de submit - agregar logs para debugging
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.addEventListener('click', function() {
                console.log('✓ Botón submit clickeado');
            });
        }
    });



    </script>
@stop
