<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comprobantes', function (Blueprint $table) {
            if (Schema::hasColumn('comprobantes', 'estado_sunat')) {
                $table->renameColumn('estado_sunat', 'estado');
            }
        });

        Schema::table('comprobantes', function (Blueprint $table) {
            $table->string('estado', 20)->default('EMITIDO')->change();
        });
    }

    public function down(): void
    {
        Schema::table('comprobantes', function (Blueprint $table) {
            if (Schema::hasColumn('comprobantes', 'estado')) {
                $table->renameColumn('estado', 'estado_sunat');
            }
        });
    }
};
