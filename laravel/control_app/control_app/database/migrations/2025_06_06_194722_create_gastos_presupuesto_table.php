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
        Schema::create('gastos_presupuesto', function (Blueprint $table) {
            $table->integer('IdPresupuestoMensual')->index('fk_presupuesto_mensual_has_gasto_presupuesto_mensual1_idx');
            $table->integer('idGasto')->index('fk_presupuesto_mensual_has_gasto_gasto1_idx');

            $table->primary(['IdPresupuestoMensual', 'idGasto']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos_presupuesto');
    }
};
