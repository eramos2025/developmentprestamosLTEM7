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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            
            // ✅ CÓDIGO AUTOMÁTICO - Se generará mediante trigger
            $table->string('codigo', 20)->unique()->nullable();

            // Relación principal con préstamo
            $table->unsignedBigInteger('prestamo_id');

            // Nº de cuota (incluye cuota 0 si es necesario)
            $table->unsignedTinyInteger('nro_cuota');

            // === Datos fundamentales de la cuota ===
            $table->decimal('monto_programado', 12, 2)->default(0);  // Cuota establecida (capital + interés)
            $table->decimal('monto_pagado', 12, 2)->nullable();      // Lo que el cliente pagó realmente
            $table->decimal('monto_pendiente', 12, 2)->default(0);   // Lo que falta por pagar

            // === Fechas y atrasos ===
            $table->date('fecha_programada')->nullable();            // Fecha original
            $table->date('fecha_pagada')->nullable();                // Fecha real
            $table->integer('dias_atraso')->default(0);

            // === Componentes de la cuota ===
            $table->decimal('interes', 12, 2)->default(0);
            $table->decimal('amortizacion', 12, 2)->default(0);

            // === Mora ===
            $table->decimal('interes_moratorio', 12, 2)->default(0);
            $table->decimal('cargo_mora_fijo', 12, 2)->default(0);
            $table->decimal('total_mora', 12, 2)->default(0);

            // === Pago real y tipo ===
            $table->enum('tipo_pago', [
                'completo',
                'parcial',
                'solo_interes',
                'solo_mora',
                'reprogramado',
                'prepago' // importante para pagos anticipados
            ])->default('completo');

            // === Reprogramación / Refinanciación ===
            $table->boolean('es_reprogramado')->default(false);
            $table->date('nueva_fecha_programada')->nullable();
            $table->decimal('nueva_cuota', 12, 2)->nullable(); // Nuevo Monto a Pagar

            // === Saldos pendientes por cuota ===
            $table->decimal('saldo_capital_pendiente', 12, 2)->default(0);
            $table->decimal('saldo_interes_pendiente', 12, 2)->default(0);

            // === Estado del pago ===
            $table->enum('estado', [
                'pendiente',
                'pagado',
                'exonerado',
                'anulado',
                'reversado'
            ])->default('pendiente');


            // Agregar:
            $table->string('metodo_pago', 50)->nullable(); // 'efectivo', 'transferencia'
            $table->string('nro_comprobante', 100)->nullable();
            $table->text('observaciones')->nullable();


            // Auditoría
            $table->unsignedBigInteger('usuario_registro_id')->nullable();
            $table->unsignedBigInteger('usuario_modifico_id')->nullable();


            // Foreign key
            $table->foreign('prestamo_id')
                ->references('id')
                ->on('prestamos')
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
        Schema::dropIfExists('pagos');
    }
};
