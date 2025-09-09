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
        Schema::create('servicio', function (Blueprint $table) {
            $table->integer('idServicio', true);
            $table->string('descripción', 100)->nullable();
            $table->date('fecha_creado')->nullable();
            $table->date('fecha_cerrado')->nullable();
            $table->integer('idTipoServicio')->index('fk_servicio_nm_tipo_servicio1_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicio');
    }
};
