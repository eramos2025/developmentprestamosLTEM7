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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();

            // ✅ CÓDIGO AUTOMÁTICO - Se generará mediante trigger
            $table->string('codigo', 20)->unique()->nullable();

            $table->string('nro_documento',20)->unique();
            $table->string('nombre',200);
            $table->string('apellido',200);
            $table->date('fecha_nacimiento')->nullable();  // no considerado para esta version
            $table->string('genero',10)->nullable(); // no considerado para esta version
            $table->string('email',200)->nullable(); // no considerado para esta version
            $table->string('telefono',20);
            $table->string('telefono_ref',20)->nullable();
            $table->text('direccion');
            $table->string('pais',100)->nullable();
            $table->string('departamento',100)->nullable(); // x configurar el seeder
            $table->string('provincia',100)->nullable();    // x configurar el seeder
            $table->string('distrito',100)->nullable();     // x configurar el seeder
            $table->string('codigo_postal',10)->nullable(); // x configurar el seeder
            $table->string('nro_cuenta',20)->nullable();    // x configurar
            $table->text('ocupacion')->nullable();                  // x configurar el seeder
            $table->decimal('ing_mensual',10,2)->nullable(); // x configurar
            $table->text('comentarios')->nullable();                // x configurar
            $table->text('foto')->nullable();                   
            $table->text('adjuntos')->nullable();

            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar tabla
        Schema::dropIfExists('clientes');
    }
};
