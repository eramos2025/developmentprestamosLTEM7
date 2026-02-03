{{-- Fragmento: Alert para préstamos que no pueden ser editados --}}
{{-- Ubicación: resources/views/admin/prestamos/_alerta_edicion_bloqueada.blade.php --}}
{{-- Uso: @include('admin.prestamos._alerta_edicion_bloqueada', ['prestamo' => $prestamo]) --}}

@if(!$prestamo->puedeSerEditado())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <h5><i class="icon fas fa-ban"></i> Edición de Préstamo Bloqueada</h5>
    <p class="mb-0">
        <strong>{{ $prestamo->mensaje_bloqueo_edicion }}</strong>
    </p>
    <hr>
    <p class="mb-0">
        @if($prestamo->estado === 'en_revision')
            <i class="fas fa-hourglass-half"></i> 
            El préstamo está siendo revisado por el equipo de aprobaciones. No se pueden realizar modificaciones durante este proceso.
            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" class="btn btn-sm btn-info ml-2">
                <i class="fas fa-eye"></i> Ver Estado de Revisión
            </a>
        @elseif($prestamo->estado === 'aprobado')
            <i class="fas fa-check-circle"></i> 
            El préstamo ya fue aprobado. Si necesita hacer cambios, debe <strong>rechazarlo</strong> primero desde el módulo de aprobaciones.
            <a href="{{ route('admin.aprobaciones.show', $prestamo->id) }}" class="btn btn-sm btn-warning ml-2">
                <i class="fas fa-undo"></i> Ir a Aprobaciones
            </a>
        @elseif($prestamo->estado === 'activo')
            <i class="fas fa-lock"></i> 
            El préstamo está activo con pagos registrados y no puede ser modificado para mantener la integridad de los datos.
            @if($prestamo->cuotas_pagadas > 0)
                <br><small class="text-muted">Cuotas pagadas: {{ $prestamo->cuotas_pagadas }} de {{ $prestamo->nro_total_cuotas }}</small>
            @endif
        @elseif($prestamo->estado === 'moroso')
            <i class="fas fa-exclamation-triangle"></i> 
            El préstamo tiene pagos vencidos y no puede ser modificado. Debe regularizar los pagos primero.
            @if($prestamo->dias_atraso_maximo > 0)
                <br><small class="text-muted">Días de atraso: {{ $prestamo->dias_atraso_maximo }} días</small>
            @endif
        @elseif($prestamo->estado === 'cancelado')
            <i class="fas fa-times-circle"></i> 
            El préstamo ha sido cancelado y no puede ser modificado.
        @elseif($prestamo->estado === 'anulado')
            <i class="fas fa-ban"></i> 
            El préstamo ha sido anulado y no puede ser modificado.
        @else
            <i class="fas fa-info-circle"></i> 
            Este préstamo no está disponible para edición debido a su estado actual.
        @endif
    </p>
    <hr>
    <p class="mb-0">
        <a href="{{ route('admin.prestamos.show', $prestamo->id) }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-eye"></i> Ver Detalles del Préstamo
        </a>
        <a href="{{ route('admin.prestamos.index') }}" class="btn btn-sm btn-secondary ml-2">
            <i class="fas fa-list"></i> Volver al Listado
        </a>
    </p>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

{{-- Script para deshabilitar el formulario --}}
<script>
$(document).ready(function() {
    // Deshabilitar todos los inputs, selects y botones del formulario
    $('form input, form select, form textarea, form button[type="submit"]').prop('disabled', true);
    
    // Agregar clase visual de deshabilitado
    $('form input, form select, form textarea').addClass('bg-light');
    
    // Ocultar botones de acción
    $('button[type="submit"], .btn-primary').hide();
    
    // Mostrar mensaje en el botón de submit si existe
    $('button[type="submit"]').closest('.form-group').append(
        '<div class="alert alert-warning mt-2">' +
        '<i class="fas fa-lock"></i> El formulario está bloqueado y no se puede enviar.' +
        '</div>'
    );
});
</script>
@endif
