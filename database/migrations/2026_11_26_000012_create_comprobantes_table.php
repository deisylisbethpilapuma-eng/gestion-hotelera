<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_comprobante', 20)->default('BOLETA'); // BOLETA, FACTURA
            $table->string('serie', 10);
            $table->unsignedInteger('correlativo');
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('recepcion_id')->nullable()->constrained('recepciones')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha_emision');
            $table->string('moneda', 5)->default('PEN');
            $table->string('metodo_pago', 80)->default('Efectivo');
            $table->boolean('afectar_caja')->default(false);
            $table->decimal('op_gravadas', 10, 2)->default(0);
            $table->decimal('igv', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('estado_sunat', 20)->default('PENDIENTE'); // PENDIENTE, ACEPTADO, ANULADO
            $table->text('observacion')->nullable();
            $table->timestamps();

            $table->unique(['tipo_comprobante', 'serie', 'correlativo'], 'comprobantes_numero_unico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes');
    }
};
