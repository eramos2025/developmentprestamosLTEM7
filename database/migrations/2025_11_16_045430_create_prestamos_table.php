<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();

            // ✅ CÓDIGO AUTOMÁTICO - Se generará mediante trigger
            $table->string('codigo', 20)->unique()->nullable();

            // Relaciones
            $table->unsignedBigInteger('cliente_id'); 
            $table->unsignedBigInteger('tipo_prestamo_id');
            $table->unsignedBigInteger('inversionista_id'); // NUEVO

            // Datos financieros del préstamo otorgado
            $table->decimal('monto_prestamo', 12, 2);
            $table->decimal('tasa_anual', 6, 2);
            $table->decimal('tasa_mensual', 6, 2);
            $table->decimal('tasa_interes', 6, 2);

            $table->enum('frecuencia_pago', [
                'diario',
                'semanal',
                'quincenal',
                'mensual',
                'bimestral',
                'trimestral',
                'semestral',
                'anual'
            ]);

            $table->unsignedTinyInteger('pagos_por_anio');
            $table->unsignedTinyInteger('nro_total_cuotas');

            $table->date('fecha_desembolso');
            $table->date('fecha_vencimiento');

            $table->decimal('monto_prestamo_total', 12, 2);
            $table->decimal('suma_cuotas', 12, 2);
            $table->decimal('suma_interes', 12, 2);

            $table->enum('estado', [
                'pendiente',
                'activo',
                'moroso',
                'cancelado',
                'anulado'
            ])->default('pendiente');

            // FKs
            $table->foreign('cliente_id')->references('id')->on('clientes')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('tipo_prestamo_id')->references('id')->on('tipo_prestamos')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // NUEVA RELACIÓN
            $table->foreign('inversionista_id')->references('id')->on('inversionistas')
                ->onUpdate('cascade')
                ->onDelete('cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
