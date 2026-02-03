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
        'codigo',  // Campo agregado para código automático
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
        'estado',
        // Campos adicionales de aprobación
        'usuario_registro_id',
        'usuario_asignado_id',
        'usuario_aprobador_id',
        'fecha_asignacion',
        'fecha_aprobacion',
        'observaciones_aprobacion',
        'motivo_rechazo',
        'prioridad',
        // Campos adicionales
        'numero_partida_registral',
        'observaciones_generales'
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
        // adicionales
        'fecha_asignacion' => 'datetime',
        'fecha_aprobacion' => 'datetime',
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

    /**
     * ⭐ NUEVA: Relación con archivos del préstamo
     */
    public function archivos()
    {
        return $this->hasMany(PrestamoArchivo::class, 'prestamo_id');
    }


    // Relaciones Adicionales de usuarios (aprobaciones)
    public function usuarioRegistro()
    {
        return $this->belongsTo(User::class, 'usuario_registro_id');
    }

    public function usuarioAsignado()
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    public function usuarioAprobador()
    {
        return $this->belongsTo(User::class, 'usuario_aprobador_id');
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

    // Nuevos scopes para aprobaciones
    public function scopeEnRevision($query)
    {
        return $query->where('estado', 'en_revision');
    }

    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }

    public function scopeRechazados($query)
    {
        return $query->where('estado', 'rechazado');
    }

    public function scopePorPrioridad($query, $prioridad)
    {
        return $query->where('prioridad', $prioridad);
    }

    public function scopeAsignadosA($query, $userId)
    {
        return $query->where('usuario_asignado_id', $userId);
    }

    // Accessors
    public function getEstadoBadgeAttribute()
    {
        $badges = [
            /*
            'pendiente' => '<span class="badge badge-warning">Pendiente</span>',
            'activo' => '<span class="badge badge-success">Activo</span>',
            'moroso' => '<span class="badge badge-danger">Moroso</span>',
            'cancelado' => '<span class="badge badge-info">Cancelado</span>',
            'anulado' => '<span class="badge badge-dark">Anulado</span>',
            */
            'pendiente' => '<span class="badge badge-warning">Pendiente</span>',
            'en_revision' => '<span class="badge badge-info">En Revisión</span>',
            'aprobado' => '<span class="badge badge-primary">Aprobado</span>',
            'rechazado' => '<span class="badge badge-danger">Rechazado</span>',
            'activo' => '<span class="badge badge-success">Activo</span>',
            'moroso' => '<span class="badge badge-danger">Moroso</span>',
            'cancelado' => '<span class="badge badge-secondary">Cancelado</span>',
            'anulado' => '<span class="badge badge-dark">Anulado</span>',
        ];

        return $badges[$this->estado] ?? '<span class="badge badge-secondary">Desconocido</span>';
    }

    // Nuevo Accessor para aprobaciones
    public function getPrioridadBadgeAttribute()
    {
        $badges = [
            'baja' => '<span class="badge badge-secondary">Baja</span>',
            'media' => '<span class="badge badge-info">Media</span>',
            'alta' => '<span class="badge badge-warning">Alta</span>',
            'urgente' => '<span class="badge badge-danger">Urgente</span>',
        ];

        return $badges[$this->prioridad] ?? '<span class="badge badge-secondary">-</span>';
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

    
    // Nuevos métodos para aprobaciones
    public function puedeSerAprobado()
    {
        return in_array($this->estado, ['pendiente', 'en_revision']);
    }

    public function puedeSerRechazado()
    {
        return in_array($this->estado, ['pendiente', 'en_revision']);
    }

    public function puedeSerAsignado()
    {
        return in_array($this->estado, ['pendiente', 'en_revision']);
    }

    public function getDiasEnRevisionAttribute()
    {
        if (!$this->fecha_asignacion) {
            return 0;
        }

        //return now()->diffInDays($this->fecha_asignacion);
        return (int) abs($this->fecha_asignacion->diffInDays(now(), false));
    }

    public function getDiasDesdeAprobacionAttribute()
    {
        if (!$this->fecha_aprobacion) {
            return 0;
        }

        //return now()->diffInDays($this->fecha_aprobacion);
        return (int) abs($this->fecha_aprobacion->diffInDays(now(), false));
    }


    /**
     * ⭐ NUEVO: Verificar si el préstamo puede ser editado
     * Solo préstamos pendientes y rechazados pueden ser editados
     */
    public function puedeSerEditado()
    {
        return in_array($this->estado, ['pendiente', 'rechazado']);
    }

    /**
     * ⭐ NUEVO: Obtener mensaje de por qué no puede ser editado
     */
    public function getMensajeBloqueoEdicionAttribute()
    {
        $mensajes = [
            'en_revision' => 'El préstamo está en proceso de revisión y no puede ser modificado.',
            'aprobado' => 'El préstamo ha sido aprobado y no puede ser modificado. Si necesita hacer cambios, debe rechazarlo primero.',
            'activo' => 'El préstamo está activo con pagos registrados y no puede ser modificado.',
            'moroso' => 'El préstamo tiene pagos vencidos y no puede ser modificado.',
            'cancelado' => 'El préstamo ha sido cancelado y no puede ser modificado.',
            'anulado' => 'El préstamo ha sido anulado y no puede ser modificado.',
        ];

        return $mensajes[$this->estado] ?? 'Este préstamo no puede ser modificado.';
    }


    /**
     * ⭐ NUEVO: Verificar si el préstamo puede recibir pagos
     * Solo préstamos aprobados y activos pueden recibir pagos
     */
    public function puedeRecibirPagos()
    {
        return in_array($this->estado, ['aprobado', 'activo', 'moroso']);
    }

    /**
     * ⭐ NUEVO: Obtener mensaje de por qué no puede recibir pagos
     */
    public function getMensajeBloqueoAttribute()
    {
        $mensajes = [
            'pendiente' => 'El préstamo está pendiente de asignación para revisión. No se pueden registrar pagos.',
            'en_revision' => 'El préstamo está en proceso de revisión. Debe ser aprobado antes de registrar pagos.',
            'rechazado' => 'El préstamo fue rechazado y no puede recibir pagos.',
            'cancelado' => 'El préstamo ha sido cancelado y no puede recibir pagos.',
            'anulado' => 'El préstamo ha sido anulado y no puede recibir pagos.',
        ];

        return $mensajes[$this->estado] ?? 'El préstamo no está disponible para recibir pagos.';
    }

    /**
     * ⭐ NUEVO: Verificar si debe activarse automáticamente al aprobar
     * Nota: Este método puede ser útil para el flujo de aprobación
     */
    public function debeActivarseAutomaticamente()
    {
        // Se puede activar si está aprobado y la fecha de desembolso es hoy o anterior
        return $this->estado === 'aprobado' && $this->fecha_desembolso <= today();
    }

}
