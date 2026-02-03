{{-- Fragmento: Alert para préstamos que no pueden recibir pagos --}}
{{-- Ubicación: resources/views/admin/prestamos/_alerta_pagos_bloqueados.blade.php --}}
{{-- Uso: @include('admin.prestamos._alerta_pagos_bloqueados', ['prestamo' => $prestamo]) --}}

@if(!$prestamo->puedeRecibirPagos())
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <h5><i class="icon fas fa-lock"></i> Registro de Pagos Bloqueado</h5>
    <p class="mb-0">
        <strong>{{ $prestamo->mensaje_bloqueo }}</strong>
    </p>
    <hr>
    <p class="mb-0">
        @if($prestamo->estado === 'pendiente')
            <i class="fas fa-info-circle"></i> 
            El préstamo debe pasar por el módulo de <strong>Aprobaciones</strong> antes de poder registrar pagos.
            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" class="btn btn-sm btn-primary ml-2">
                <i class="fas fa-clipboard-check"></i> Ir a Aprobaciones
            </a>
        @elseif($prestamo->estado === 'en_revision')
            <i class="fas fa-hourglass-half"></i> 
            El préstamo está siendo revisado. Una vez aprobado, podrá registrar pagos.
            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" class="btn btn-sm btn-info ml-2">
                <i class="fas fa-eye"></i> Ver Estado de Revisión
            </a>
        @elseif($prestamo->estado === 'aprobado')
            <i class="fas fa-check-circle"></i> 
            El préstamo ha sido aprobado. Para poder registrar pagos, debe activarse primero.
            @can('prestamos.activar')
                <a href="{{ route('admin.prestamos.activar', $prestamo->id) }}" class="btn btn-sm btn-success ml-2">
                    <i class="fas fa-check"></i> Activar Préstamo
                </a>
            @endcan
        @elseif($prestamo->estado === 'rechazado')
            <i class="fas fa-times-circle"></i> 
            El préstamo fue rechazado y no puede recibir pagos.
            @if($prestamo->motivo_rechazo)
                <br><small class="text-muted">Motivo: {{ $prestamo->motivo_rechazo }}</small>
            @endif
        @else
            <i class="fas fa-ban"></i> 
            Este préstamo no está disponible para recibir pagos.
        @endif
    </p>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif
