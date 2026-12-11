<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('piso_id')->constrained('pisos')->restrictOnDelete();
            $table->foreignId('categoria_habitacion_id')->constrained('categorias_habitacion')->restrictOnDelete();
            $table->string('numero', 30)->unique();
            $table->string('detalle', 255)->nullable();
            $table->decimal('precio_noche', 10, 2)->nullable();
            $table->unsignedTinyInteger('estado')->default(1); // 1=Disponible, 2=Ocupado, 3=Limpieza, 4=Mantenimiento
            $table->string('notas_estado', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};
