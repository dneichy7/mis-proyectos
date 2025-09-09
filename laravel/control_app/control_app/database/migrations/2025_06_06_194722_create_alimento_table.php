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
        Schema::create('alimento', function (Blueprint $table) {
            $table->integer('idAlimento', true);
            $table->string('nombre', 100)->nullable();
            $table->integer('cantidad_gramos')->nullable();
            $table->string('tipo_macronutriente', 100)->nullable();
            $table->integer('cantidad_proteina_gramos')->nullable();
            $table->integer('cantidad_carbohidratos_gramos')->nullable();
            $table->integer('cantidad_grasa_gramos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alimento');
    }
};
