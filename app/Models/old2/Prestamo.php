<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Prestamo extends Model
{
    //
    use HasFactory;

    protected $table = 'prestamos';

    protected $fillable = [
        'cliente_id',
        'tipo_prestamo_id',
        'inversionista_id',
        'monto_prestamo',
        'tasa_anual',
        'tasa_mensual',
        'tasa_interes',
        'frecuencia_pago',
        'pagos_por_anio',	
        'nro_total_cuotas',
        'fecha_desembolso',
        'fecha_vencimiento',
        'monto_prestamo_total',
        'suma_cuotas',
        'suma_interes',
        'estado'
    ];


    protected $casts = [
        'monto_prestamo' => 'decimal:2',
        'tasa_anual' => 'decimal:2',
        'tasa_mensual' => 'decimal:2',
        'tasa_interes' => 'decimal:2',
        'monto_prestamo_total' => 'decimal:2',
        'suma_cuotas' => 'decimal:2',
        'suma_interes' => 'decimal:2',
        'fecha_desembolso' => 'date',
        'fecha_vencimiento' => 'date',
    ];


    public function cliente()
    {  // Establece la relacion
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function inversionista()
    {  // Establece la relacion
        return $this->belongsTo(Inversionista::class, 'inversionista_id');
    }


    // Complementarios ##########################################################


    public function tipoPrestamo()
    {
        return $this->belongsTo(TipoPrestamo::class, 'tipo_prestamo_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'prestamo_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeMorosos($query)
    {
        return $query->where('estado', 'moroso');
    }

    public function scopeCancelados($query)
    {
        return $query->where('estado', 'cancelado');
    }

    // Accessors
    public function getEstadoBadgeAttribute()
    {
        $badges = [
            'pendiente' => '<span class="badge badge-warning">Pendiente</span>',
            'activo' => '<span class="badge badge-success">Activo</span>',
            'moroso' => '<span class="badge badge-danger">Moroso</span>',
            'cancelado' => '<span class="badge badge-info">Cancelado</span>',
            'anulado' => '<span class="badge badge-dark">Anulado</span>',
        ];

        return $badges[$this->estado] ?? '<span class="badge badge-secondary">Desconocido</span>';
    }

    public function getFrecuenciaNombreAttribute()
    {
        $nombres = [
            'diario' => 'Diario',
            'semanal' => 'Semanal',
            'quincenal' => 'Quincenal',
            'mensual' => 'Mensual',
            'bimestral' => 'Bimestral',
            'trimestral' => 'Trimestral',
            'semestral' => 'Semestral',
            'anual' => 'Anual',
        ];

        return $nombres[$this->frecuencia_pago] ?? $this->frecuencia_pago;
    }

    // Métodos de negocio
    
    /**
     * Calcular total pagado hasta el momento
     */
    public function getTotalPagadoAttribute()
    {
        return $this->pagos()->where('estado', 'pagado')->sum('monto_pagado');
    }

    /**
     * Calcular saldo pendiente
     */
    public function getSaldoPendienteAttribute()
    {
        return $this->monto_prestamo_total - $this->total_pagado;
    }

    /**
     * Obtener cuotas pendientes
     */
    public function getCuotasPendientesAttribute()
    {
        return $this->pagos()->where('estado', 'pendiente')->count();
    }

    /**
     * Obtener cuotas pagadas
     */
    public function getCuotasPagadasAttribute()
    {
        return $this->pagos()->where('estado', 'pagado')->count();
    }

    /**
     * Verificar si tiene cuotas vencidas
     */
    public function getTieneCuotasVencidasAttribute()
    {
        return $this->pagos()
            ->where('estado', 'pendiente')
            ->where('fecha_programada', '<', now()->toDateString())
            ->exists();
    }

    /**
     * Obtener días de atraso máximo
     */
    public function getDiasAtrasoMaximoAttribute()
    {
        $cuotaVencida = $this->pagos()
            ->where('estado', 'pendiente')
            ->where('fecha_programada', '<', now()->toDateString())
            ->orderBy('fecha_programada', 'asc')
            ->first();

        if (!$cuotaVencida) {
            return 0;
        }

        $dias_atraso_maximo =  now()->diffInDays($cuotaVencida->fecha_programada,false);

        return (int) abs($dias_atraso_maximo);
    }

    /**
     * Obtener porcentaje de avance del préstamo
     */
    public function getPorcentajeAvanceAttribute()
    {
        if ($this->nro_total_cuotas == 0) {
            return 0;
        }

        return round(($this->cuotas_pagadas / $this->nro_total_cuotas) * 100, 2);
    }





}
