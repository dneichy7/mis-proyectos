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
        Schema::create('gasto', function (Blueprint $table) {
            $table->integer('idGasto', true);
            $table->integer('idTipoGasto')->index('fk_gasto_nm_tipo_gasto1_idx');
            $table->integer('idAreaGasto')->index('fk_gasto_nm_area_gasto1_idx');
            $table->string('descripcion', 500)->nullable();
            $table->float('monto_fijo')->nullable();
            $table->float('monto_real')->nullable();
            $table->string('fecha_registro', 45)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gasto');
    }
};
