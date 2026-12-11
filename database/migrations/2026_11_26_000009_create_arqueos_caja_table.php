<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arqueos_caja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha_apertura');
            $table->dateTime('fecha_cierre')->nullable();
            $table->decimal('monto_apertura', 10, 2)->default(0);
            $table->decimal('total_ingresos', 10, 2)->default(0);
            $table->decimal('total_egresos', 10, 2)->default(0);
            $table->decimal('monto_esperado_efectivo', 10, 2)->default(0);
            $table->decimal('monto_declarado_efectivo', 10, 2)->nullable();
            $table->decimal('diferencia', 10, 2)->default(0);
            $table->string('estado_cuadre', 30)->nullable();
            $table->string('estado', 20)->default('ABIERTO');
            $table->text('observacion')->nullable();
            $table->timestamps();

            $table->index(['caja_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arqueos_caja');
    }
};
