{{-- Partial para las filas de la tabla (usado en carga inicial) --}}

@forelse($pagos as $pago)

 
    <tr class="{{ $pago->esta_vencido && $pago->estado === 'pendiente' ? 'table-danger' : '' }}">
        <td><strong>#{{ $pago->id }}</strong></td>
        <td>
            <a href="{{ route('admin.prestamos.show', $pago->prestamo_id) }}" class="text-primary">
                {{ $pago->prestamo->codigo }}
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
        <td>{{ $pago->fecha_programada ? $pago->fecha_programada->format('d/m/Y') : '-' }}</td>
        <td>
            @if($pago->fecha_pagada)
                {{ $pago->fecha_pagada->format('d/m/Y') }}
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
                {{--  
                <small class="text-danger">
                    <i class="fas fa-exclamation-triangle"></i> 
                    {{ $pago->dias_atraso }} días atraso
                </small>
                --}}
                <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Vencido</small>
            @endif
        </td>

        <td class="text-center">
            {{-- <div class="btn-group d-flex justify-content-center gap-1">  --}}
            <div class="d-flex justify-content-center gap-3">
                {{-- Ver Detalle --}}
                <a href="{{ route('admin.pagos.show', $pago->id) }}" 
                   class="btn btn-sm btn-info" 
                   title="Ver detalle">
                    <i class="fas fa-eye"></i> Ver
                </a>

                {{-- Registrar Pago --}}
                @if($pago->estado === 'pendiente')
                    <a href="{{ route('admin.pagos.create', [$pago->prestamo_id, $pago->id]) }}" 
                       class="btn btn-sm btn-success" 
                       title="Registrar pago">
                        <i class="fas fa-dollar-sign"></i> Pagar
                    </a>
                @endif

                {{-- Ver Comprobante --}}
                @if($pago->estado === 'pagado')
                    <a href="{{ route('admin.pagos.comprobante', $pago->id) }}" 
                       class="btn btn-sm btn-primary"
                       style="min-width: 60px"
                       title="Ver comprobante"
                       target="_blank">
                        <i class="fas fa-file-invoice"></i>
                    </a>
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