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
        Schema::create('ahorro', function (Blueprint $table) {
            $table->integer('idAhorro', true);
            $table->string('descripcion', 100)->nullable();
            $table->float('monto_fijo')->nullable();
            $table->float('monto_real')->nullable();
            $table->date('fecha_registro')->nullable();
            $table->integer('idTipoAhorro')->index('fk_ahorro_nm_tipo_ahorro1_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ahorro');
    }
};
