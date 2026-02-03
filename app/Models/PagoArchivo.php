<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PagoArchivo extends Model
{
    use HasFactory;

    protected $table = 'pago_archivos';

    protected $fillable = [
        'nombre',
        'pago_id',
        'alias',
        'ruta',
        'tipo',
        'tamanio',
    ];

    /**
     * Relación con el pago
     */
    public function pago()
    {
        return $this->belongsTo(Pago::class, 'pago_id');
    }

    /**
     * Accessor para URL pública del archivo
     */
    public function getUrlAttribute()
    {
        return Storage::url($this->ruta);
    }

    /**
     * Accessor para obtener el icono según el tipo de archivo
     */
    public function getIconoAttribute()
    {
        $iconos = [
            'pdf' => 'fas fa-file-pdf text-danger',
            'word' => 'fas fa-file-word text-primary',
            'excel' => 'fas fa-file-excel text-success',
            'imagen' => 'fas fa-file-image text-info',
            'default' => 'fas fa-file text-secondary',
        ];

        return $iconos[$this->tipo] ?? $iconos['default'];
    }

    /**
     * Accessor para formatear el tamaño del archivo
     */
    public function getTamanioFormateadoAttribute()
    {
        if (!$this->tamanio) {
            return 'N/A';
        }

        $bytes = $this->tamanio;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Scope para filtrar por tipo
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para filtrar por pago
     */
    public function scopePorPago($query, $pagoId)
    {
        return $query->where('pago_id', $pagoId);
    }
}
