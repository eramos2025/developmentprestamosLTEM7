{{-- Fragmento: Botones de acción para pagos en tabla de cuotas --}}
{{-- Ubicación: resources/views/admin/prestamos/_botones_acciones_pago.blade.php --}}
{{-- Uso: @include('admin.prestamos._botones_acciones_pago', ['prestamo' => $prestamo, 'pago' => $pago]) --}}

<td class="text-center">
    @if($prestamo->puedeRecibirPagos())
        {{-- ✅ PRÉSTAMO PUEDE RECIBIR PAGOS --}}
        @if(in_array($pago->estado, ['pendiente', 'vencido', 'pagado_parcial']))
            <a href="{{ route('admin.pagos.create', [$prestamo->id, $pago->id]) }}" 
               class="btn btn-sm btn-success" 
               title="Registrar pago">
                <i class="fas fa-dollar-sign"></i> Pagar
            </a>
        @endif
    @else
        {{-- ❌ PRÉSTAMO NO PUEDE RECIBIR PAGOS --}}
        <button type="button" 
                class="btn btn-sm btn-secondary" 
                disabled
                data-toggle="tooltip"
                data-placement="top"
                data-html="true"
                title="<strong>Préstamo {{ ucfirst($prestamo->estado) }}</strong><br>{{ $prestamo->mensaje_bloqueo }}">
            <i class="fas fa-lock"></i> Bloqueado
        </button>
    @endif
    
    {{-- Botón Ver Detalle (si el pago ya fue pagado parcial o totalmente) --}}
    @if(in_array($pago->estado, ['pagado', 'pagado_parcial']))
        <a href="{{ route('admin.pagos.show', $pago->id) }}" 
           class="btn btn-sm btn-info" 
           title="Ver detalle de pago">
            <i class="fas fa-eye"></i> Ver
        </a>
    @endif
</td>
