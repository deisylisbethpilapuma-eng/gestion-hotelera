<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla de clientes y huéspedes.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_documento', 20)->default('DNI');
            $table->string('numero_documento', 20)->unique();
            $table->string('nombre', 200);
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 30)->nullable();
            $table->string('departamento', 80)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla de clientes y huéspedes.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
