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
        Schema::create('prestamo_archivos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedBigInteger('prestamo_id');
            $table->string('alias')->nullable();
            $table->string('ruta')->nullable();
            $table->enum('tipo', ['imagen', 'pdf', 'word', 'excel', 'otro'])->default('otro');
            $table->unsignedBigInteger('tamanio')->nullable(); // Tamaño en bytes
            $table->timestamps();

            $table->foreign('prestamo_id')->references('id')->on('prestamos')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamo_archivos');
    }
};
