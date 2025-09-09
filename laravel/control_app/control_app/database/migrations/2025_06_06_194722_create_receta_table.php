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
        Schema::create('receta', function (Blueprint $table) {
            $table->integer('idReceta', true);
            $table->string('descripcion', 100)->nullable();
            $table->decimal('tiempo_duracion', 10, 0)->nullable();
            $table->string('tipo_coccion', 45)->nullable();
            $table->longText('proceso_preparacion')->nullable();
            $table->string('ruta_media', 45)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receta');
    }
};
