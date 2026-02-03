<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aprobaciones', function (Blueprint $table) {
            $table->id();
            
            // Referencia al préstamo
            $table->unsignedBigInteger('prestamo_id');
            
            // Tipo de aprobación
            $table->enum('tipo', [
                'aprobacion_inicial',
                'verificacion_documentos',
                'analisis_credito',
                'aprobacion_final',
                'desembolso'
            ])->default('aprobacion_inicial');
            
            // Estado del flujo
            $table->enum('estado', [
                'pendiente',
                'aprobado',
                'rechazado',
                'en_revision',
                'condicional'
            ])->default('pendiente');
            
            // Nivel de aprobación (para flujos multinivel)
            $table->unsignedTinyInteger('nivel')->default(1);
            
            // Usuario responsable
            $table->unsignedBigInteger('usuario_asignado_id')->nullable();
            
            // Usuario que aprobó/rechazó
            $table->unsignedBigInteger('usuario_aprobador_id')->nullable();
            
            // Fechas del proceso
            $table->timestamp('fecha_asignacion')->nullable();
            $table->timestamp('fecha_revision')->nullable();
            $table->timestamp('fecha_aprobacion')->nullable();
            
            // Comentarios y observaciones
            $table->text('comentarios')->nullable();
            $table->text('observaciones')->nullable();
            $table->text('motivo_rechazo')->nullable();
            
            // Condiciones (si es condicional)
            $table->json('condiciones')->nullable();
            
            // Prioridad
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])->default('media');
            
            // Documentos adjuntos
            $table->json('documentos_adjuntos')->nullable();
            
            // Auditoría
            $table->unsignedBigInteger('usuario_registro_id')->nullable();
            
            // Foreign keys
            $table->foreign('prestamo_id')
                ->references('id')
                ->on('prestamos')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            
            $table->foreign('usuario_asignado_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('set null');
            
            $table->foreign('usuario_aprobador_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('set null');
                
            $table->timestamps();
            
            // Índices
            $table->index('estado');
            $table->index('tipo');
            $table->index(['prestamo_id', 'nivel']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aprobaciones');
    }
};
