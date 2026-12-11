<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_pago', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80)->unique();
            $table->string('categoria', 40)->default('BILLETERA'); // EFECTIVO, BILLETERA, TARJETA, TRANSFERENCIA
            $table->string('titular', 150)->nullable();
            $table->string('numero_cuenta', 80)->nullable();
            $table->string('banco', 80)->nullable();
            $table->string('instrucciones', 255)->nullable();
            $table->string('qr_ruta', 255)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_pago');
    }
};
