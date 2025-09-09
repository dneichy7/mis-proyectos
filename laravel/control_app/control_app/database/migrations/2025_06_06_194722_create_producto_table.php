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
        Schema::create('producto', function (Blueprint $table) {
            $table->integer('idProducto', true);
            $table->string('descripción', 100)->nullable();
            $table->date('fecha_creado')->nullable();
            $table->date('fecha_cerrado')->nullable();
            $table->integer('idTtipoProducto')->index('fk_producto_nm_tipo_producto1_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto');
    }
};
