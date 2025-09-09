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
        Schema::create('presupuesto_mensual', function (Blueprint $table) {
            $table->integer('IdPresupuestoMensual', true);
            $table->float('ingreso')->nullable();
            $table->float('diezmo')->nullable();
            $table->float('ofrenda')->nullable();
            $table->date('fecha_registro')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presupuesto_mensual');
    }
};
