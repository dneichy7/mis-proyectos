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
        Schema::create('ingredientes_receta', function (Blueprint $table) {
            $table->integer('idReceta')->index('fk_alimento_has_receta_alimento1_idx');
            $table->integer('idAlimento')->index('fk_alimento_has_receta_receta1_idx');
            $table->integer('cantidad_gramos')->nullable();

            $table->primary(['idReceta', 'idAlimento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredientes_receta');
    }
};
