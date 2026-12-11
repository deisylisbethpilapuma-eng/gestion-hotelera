<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recepciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habitacion_id')->constrained('habitaciones')->restrictOnDelete();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha_entrada');
            $table->time('hora_entrada');
            $table->date('fecha_salida');
            $table->time('hora_salida');
            $table->string('tipo_tarifa', 50)->default('Por Noche');
            $table->decimal('precio', 10, 2)->default(0);
            $table->decimal('adelanto', 10, 2)->default(0);
            $table->decimal('saldo', 10, 2)->default(0);
            $table->boolean('es_cortesia')->default(false);
            $table->text('observacion')->nullable();
            $table->unsignedTinyInteger('estado')->default(0); // 0=Hospedado, 1=Finalizado, 2=Cancelado
            $table->timestamp('fecha_checkout_real')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recepciones');
    }
};
