<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Pago extends Model
{
    //
    
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'prestamo_id',
        'nro_cuota',
        'monto_programado',
        'monto_pagado',
        'monto_pendiente',
        'fecha_programada',
        'fecha_pagada',
        'dias_atraso',
        'interes',
        'amortizacion',
        'interes_moratorio',
        'cargo_mora_fijo',
        'total_mora',
        'tipo_pago',
        'es_reprogramado',
        'nueva_fecha_programada',
        'nueva_cuota',
        'saldo_capital_pendiente',
        'saldo_interes_pendiente',
        'estado',
        'metodo_pago',
        'nro_comprobante',
        'observaciones',
        'usuario_registro_id',
        'usuario_modifico_id',
    ];

    protected $casts = [
        'dias_atraso' => 'integer', // NUEVO
        'monto_programado' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'monto_pendiente' => 'decimal:2',
        'interes' => 'decimal:2',
        'amortizacion' => 'decimal:2',
        'interes_moratorio' => 'decimal:2',
        'cargo_mora_fijo' => 'decimal:2',
        'total_mora' => 'decimal:2',
        'nueva_cuota' => 'decimal:2',
        'saldo_capital_pendiente' => 'decimal:2',
        'saldo_interes_pendiente' => 'decimal:2',
        'fecha_programada' => 'date',
        'fecha_pagada' => 'date',
        'nueva_fecha_programada' => 'date',
        'es_reprogramado' => 'boolean',
    ];


    // AGREGAR ESTE ARRAY 
    /**
     * Accessors que se agregan automáticamente al JSON
     */
    protected $appends = [
        'estado_formateado',
        'estado_badge',
        'esta_vencido',
        'dias_atraso_calculados',
        'monto_total_a_pagar',
    ];

    // ============================================
    // RELACIONES
    // ============================================

    /**
     * Préstamo al que pertenece este pago
     */
    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    /**
     * Usuario que registró el pago inicialmente
     */
    public function usuarioRegistro()
    {
        return $this->belongsTo(User::class, 'usuario_registro_id');
    }

    /**
     * Usuario que modificó el pago
     */
    public function usuarioModifico()
    {
        return $this->belongsTo(User::class, 'usuario_modifico_id');
    }

    /**
     * Usuario que registró el pago real (cuando se pagó la cuota)
     */
    public function usuarioPago()
    {
        return $this->belongsTo(User::class, 'usuario_pago_id');
    }

    /**
     * ⭐ NUEVA: Relación con archivos del pago
     */
    public function archivos()
    {
        return $this->hasMany(PagoArchivo::class, 'pago_id');
    }
    

    // ============================================
    // SCOPES
    // ============================================

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePagados($query)
    {
        return $query->where('estado', 'pagado');
    }

    public function scopeVencidos($query)
    {
        return $query->where('estado', 'pendiente')
                    ->where('fecha_programada', '<', now()->toDateString());
    }

    public function scopeDePrestamo($query, $prestamoId)
    {
        return $query->where('prestamo_id', $prestamoId);
    }

    // ============================================
    // ACCESSORS (ATRIBUTOS CALCULADOS)
    // ============================================

    /**
     * Verificar si está vencido
     */
    public function getEstaVencidoAttribute()
    {
        if ($this->estado !== 'pendiente') {
            return false;
        }

        return $this->fecha_programada && $this->fecha_programada->isPast();
    }

    /**
     * Días de atraso calculados en tiempo real
     */
    public function getDiasAtrasoCalculadosAttribute()
    {
        if ($this->estado !== 'pendiente' || !$this->fecha_programada) {
            return 0;
        }

        if ($this->fecha_programada->isFuture()) {
            return 0;
        }

        //return now()->diffInDays($this->fecha_programada);

        // Calcular diferencia en días y convertir a entero
        $dias = now()->diffInDays($this->fecha_programada, false);
        
        // Si el resultado es negativo (fecha pasada), tomar valor absoluto
        return (int) abs($dias);

    }

    /**
     * Monto total a pagar (incluye mora)
     */
    public function getMontoTotalAPagarAttribute()
    {
        return ($this->monto_pendiente ?? 0) + ($this->total_mora ?? 0);
    }

    /**
     * Estado con formato legible
     */
    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'pendiente' => 'Pendiente',
            'pagado' => 'Pagado',
            'exonerado' => 'Exonerado',
            'anulado' => 'Anulado',
            'reversado' => 'Reversado',
        ];

        return $estados[$this->estado] ?? $this->estado;
    }

    /**
     * Badge de color según estado
     */
    public function getEstadoBadgeAttribute()
    {
        $badges = [
            'pendiente' => 'warning',
            'pagado' => 'success',
            'exonerado' => 'info',
            'anulado' => 'danger',
            'reversado' => 'secondary',
        ];

        return $badges[$this->estado] ?? 'secondary';
    }

    /**
     * Badge HTML completo
     */
    public function getEstadoBadgeHtmlAttribute()
    {
        return '<span class="badge badge-' . $this->estado_badge . '">' . 
               $this->estado_formateado . 
               '</span>';
    }


    // ============================================
    // MÉTODOS DE NEGOCIO
    // ============================================

    /**
     * Calcular mora automáticamente - tasa de 0.05% de la cuota
     */
    public function calcularMora($tasaMoraDiaria = 0.05, $cargoFijo = 0)
    {
        if ($this->esta_vencido) {
            $diasAtraso = $this->dias_atraso_calculados;
            // Guardar como entero
            $this->dias_atraso = (int) $diasAtraso;  // $this->dias_atraso = $diasAtraso;
            
            // Interés moratorio (porcentaje sobre el monto pendiente)
            $this->interes_moratorio = ($this->monto_pendiente ?? 0) * ($tasaMoraDiaria / 100) * $diasAtraso;
            
            // Cargo fijo por mora
            $this->cargo_mora_fijo = $cargoFijo;
            
            // Total mora
            $this->total_mora = $this->interes_moratorio + $this->cargo_mora_fijo;
            
            $this->save();
        }
    }

    /**
     * Marcar como vencido si corresponde
     */
    public function verificarVencimiento()
    {
        if ($this->esta_vencido && $this->estado === 'pendiente') {
            $this->calcularMora();
            // Nota: No cambiamos el estado a 'vencido' ya que no existe en los ENUMs
            // El estado sigue siendo 'pendiente' pero con días_atraso > 0
        }
    }

    /**
     * Registrar pago completo
     */
    public function registrarPagoCompleto($metodoPago, $nroComprobante = null, $observaciones = null)
    {
        $this->monto_pagado = $this->monto_total_a_pagar;
        $this->monto_pendiente = 0;
        $this->fecha_pagada = today(); // today(); ó now()->toDateString()
        $this->estado = 'pagado';
        $this->tipo_pago = 'completo';
        $this->metodo_pago = $metodoPago;
        $this->nro_comprobante = $nroComprobante;
        $this->observaciones = $observaciones;
        $this->usuario_modifico_id = Auth::id();  // auth()->id()

        $this->save();
    }

    /**
     * Registrar pago parcial
     */
    public function registrarPagoParcial($montoPagado, $metodoPago, $nroComprobante = null, $observaciones = null)
    {

        $this->monto_pagado = ($this->monto_pagado ?? 0) + $montoPagado;
        $this->monto_pendiente = ($this->monto_pendiente ?? 0) - $montoPagado;
        
        if ($this->monto_pendiente <= 0) {
            $this->estado = 'pagado';
            $this->tipo_pago = 'completo';
            $this->monto_pendiente = 0;
        } else {
            $this->tipo_pago = 'parcial';
        }
        
        if (!$this->fecha_pagada) {
            $this->fecha_pagada = now()->toDateString(); // now();
        }
        
        $this->metodo_pago = $metodoPago;
        $this->nro_comprobante = $nroComprobante;
        $this->observaciones = $observaciones;
        $this->usuario_modifico_id = Auth::id();  // auth()->id();
        $this->save();
    }

    /**
     * Anular pago
     */
    public function anularPago($observacion = null)
    {
        $this->estado = 'anulado';
        $this->observaciones = 'ANULADO: ' . ($observacion ?? 'Sin motivo especificado');
        $this->usuario_modifico_id = Auth::id();  //auth()->id();
        $this->save();
    }

}
