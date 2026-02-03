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
        Schema::create('pago_archivos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedBigInteger('pago_id');
            $table->string('alias')->nullable();
            $table->string('ruta')->nullable();
            $table->enum('tipo', ['imagen', 'pdf', 'word', 'excel', 'otro'])->default('otro');
            $table->unsignedBigInteger('tamanio')->nullable(); // Tamaño en bytes
            $table->timestamps();

            $table->foreign('pago_id')->references('id')->on('pagos')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pago_archivos');
    }
};
