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
        Schema::create('nm_tipo_gasto', function (Blueprint $table) {
            $table->integer('idTipoGasto', true);
            $table->string('descripcion', 45)->nullable();
            $table->tinyInteger('tiene_monto_fijo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nm_tipo_gasto');
    }
};
