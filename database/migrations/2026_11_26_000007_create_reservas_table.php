<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habitacion_id')->constrained('habitaciones')->restrictOnDelete();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('recepcion_id')->nullable()->constrained('recepciones')->nullOnDelete();
            $table->date('fecha_entrada');
            $table->time('hora_entrada');
            $table->date('fecha_salida');
            $table->time('hora_salida');
            $table->dateTime('inicio_programado');
            $table->dateTime('fin_programado');
            $table->string('tipo_tarifa', 50)->default('Por Noche');
            $table->decimal('precio_estimado', 10, 2)->default(0);
            $table->decimal('adelanto', 10, 2)->default(0);
            $table->string('color', 20)->nullable();
            $table->string('estado', 30)->default('CONFIRMADA');
            $table->text('observacion')->nullable();
            $table->timestamps();

            $table->index(['habitacion_id', 'inicio_programado', 'fin_programado'], 'reservas_hab_rango_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
