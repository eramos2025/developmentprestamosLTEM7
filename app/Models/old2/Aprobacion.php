<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Aprobacion extends Model
{
    use HasFactory;

    protected $table = 'aprobaciones';

    protected $fillable = [
        'prestamo_id',
        'tipo',
        'estado',
        'nivel',
        'usuario_asignado_id',
        'usuario_aprobador_id',
        'fecha_asignacion',
        'fecha_revision',
        'fecha_aprobacion',
        'comentarios',
        'observaciones',
        'motivo_rechazo',
        'condiciones',
        'prioridad',
        'documentos_adjuntos',
        'usuario_registro_id',
    ];

    protected $casts = [
        'fecha_asignacion' => 'datetime',
        'fecha_revision' => 'datetime',
        'fecha_aprobacion' => 'datetime',
        'condiciones' => 'array',
        'documentos_adjuntos' => 'array',
    ];

    protected $appends = [
        'estado_formateado',
        'estado_badge',
        'tipo_formateado',
        'prioridad_badge',
        'dias_pendiente',
    ];

    // ============================================
    // RELACIONES
    // ============================================

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    public function usuarioAsignado()
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    public function usuarioAprobador()
    {
        return $this->belongsTo(User::class, 'usuario_aprobador_id');
    }

    public function usuarioRegistro()
    {
        return $this->belongsTo(User::class, 'usuario_registro_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeAprobados($query)
    {
        return $query->where('estado', 'aprobado');
    }

    public function scopeRechazados($query)
    {
        return $query->where('estado', 'rechazado');
    }

    public function scopeEnRevision($query)
    {
        return $query->where('estado', 'en_revision');
    }

    public function scopeAsignadosA($query, $usuarioId)
    {
        return $query->where('usuario_asignado_id', $usuarioId);
    }

    public function scopePorPrioridad($query, $prioridad)
    {
        return $query->where('prioridad', $prioridad);
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'pendiente' => 'Pendiente',
            'aprobado' => 'Aprobado',
            'rechazado' => 'Rechazado',
            'en_revision' => 'En Revisión',
            'condicional' => 'Condicional',
        ];

        return $estados[$this->estado] ?? $this->estado;
    }

    public function getEstadoBadgeAttribute()
    {
        $badges = [
            'pendiente' => 'warning',
            'aprobado' => 'success',
            'rechazado' => 'danger',
            'en_revision' => 'info',
            'condicional' => 'primary',
        ];

        return $badges[$this->estado] ?? 'secondary';
    }

    public function getTipoFormateadoAttribute()
    {
        $tipos = [
            'aprobacion_inicial' => 'Aprobación Inicial',
            'verificacion_documentos' => 'Verificación de Documentos',
            'analisis_credito' => 'Análisis de Crédito',
            'aprobacion_final' => 'Aprobación Final',
            'desembolso' => 'Desembolso',
        ];

        return $tipos[$this->tipo] ?? $this->tipo;
    }

    public function getPrioridadBadgeAttribute()
    {
        $badges = [
            'baja' => 'secondary',
            'media' => 'info',
            'alta' => 'warning',
            'urgente' => 'danger',
        ];

        return $badges[$this->prioridad] ?? 'secondary';
    }

    public function getDiasPendienteAttribute()
    {
        if ($this->estado === 'aprobado' || $this->estado === 'rechazado') {
            return 0;
        }

        $fechaInicio = $this->fecha_asignacion ?? $this->created_at;
        return now()->diffInDays($fechaInicio);
    }

    // ============================================
    // MÉTODOS DE NEGOCIO
    // ============================================

    /**
     * Aprobar la solicitud
     */
    public function aprobar($comentarios = null, $condiciones = null)
    {
        $this->estado = $condiciones ? 'condicional' : 'aprobado';
        $this->usuario_aprobador_id = Auth::id();
        $this->fecha_aprobacion = now();
        $this->comentarios = $comentarios;
        $this->condiciones = $condiciones;
        $this->save();

        // Actualizar estado del préstamo si es aprobación final
        if ($this->tipo === 'aprobacion_final' && $this->estado === 'aprobado') {
            $this->prestamo->estado = 'aprobado';
            $this->prestamo->save();
        }

        return $this;
    }

    /**
     * Rechazar la solicitud
     */
    public function rechazar($motivo)
    {
        $this->estado = 'rechazado';
        $this->usuario_aprobador_id = Auth::id();
        $this->fecha_aprobacion = now();
        $this->motivo_rechazo = $motivo;
        $this->save();

        // Actualizar estado del préstamo
        $this->prestamo->estado = 'rechazado';
        $this->prestamo->save();

        return $this;
    }

    /**
     * Asignar a un usuario
     */
    public function asignarA($usuarioId, $observaciones = null)
    {
        $this->usuario_asignado_id = $usuarioId;
        $this->fecha_asignacion = now();
        $this->estado = 'en_revision';
        $this->observaciones = $observaciones;
        $this->save();

        return $this;
    }

    /**
     * Verificar si está vencida
     */
    public function estaVencida($diasLimite = 7)
    {
        if ($this->estado === 'aprobado' || $this->estado === 'rechazado') {
            return false;
        }

        return $this->dias_pendiente > $diasLimite;
    }
}
