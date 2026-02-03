<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            // Campos de aprobación
            $table->unsignedBigInteger('usuario_registro_id')->nullable()->after('estado');
            $table->unsignedBigInteger('usuario_asignado_id')->nullable()->after('usuario_registro_id');
            $table->unsignedBigInteger('usuario_aprobador_id')->nullable()->after('usuario_asignado_id');
            
            $table->timestamp('fecha_asignacion')->nullable()->after('usuario_aprobador_id');
            $table->timestamp('fecha_aprobacion')->nullable()->after('fecha_asignacion');
            
            $table->text('observaciones_aprobacion')->nullable()->after('fecha_aprobacion');
            $table->text('motivo_rechazo')->nullable()->after('observaciones_aprobacion');
            
            $table->enum('prioridad', ['baja', 'media', 'alta', 'urgente'])
                ->default('media')
                ->after('motivo_rechazo');
            
            // Campos adicionales
            $table->string('numero_partida_registral', 100)->nullable()->after('prioridad');
            $table->text('observaciones_generales')->nullable()->after('numero_partida_registral');
            
            // Agregar el estado 'en_revision' al enum existente
            // Nota: En MySQL no se puede modificar un ENUM directamente, necesitamos recrearlo
            // Por eso se usa DB::statement
            DB::statement("ALTER TABLE prestamos MODIFY COLUMN estado ENUM('pendiente', 'en_revision', 'aprobado', 'rechazado', 'activo', 'moroso', 'cancelado', 'anulado') DEFAULT 'pendiente'");
            
            // Foreign keys
            $table->foreign('usuario_registro_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');
                
            $table->foreign('usuario_asignado_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');
                
            $table->foreign('usuario_aprobador_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestamos', function (Blueprint $table) {
            // Eliminar foreign keys primero
            $table->dropForeign(['usuario_registro_id']);
            $table->dropForeign(['usuario_asignado_id']);
            $table->dropForeign(['usuario_aprobador_id']);
            
            // Eliminar columnas
            $table->dropColumn([
                'usuario_registro_id',
                'usuario_asignado_id',
                'usuario_aprobador_id',
                'fecha_asignacion',
                'fecha_aprobacion',
                'observaciones_aprobacion',
                'motivo_rechazo',
                'prioridad',
                'numero_partida_registral',
                'observaciones_generales'
            ]);
            
            // Restaurar el enum original
            DB::statement("ALTER TABLE prestamos MODIFY COLUMN estado ENUM('pendiente', 'activo', 'moroso', 'cancelado', 'anulado') DEFAULT 'pendiente'");
        });
    }
};
