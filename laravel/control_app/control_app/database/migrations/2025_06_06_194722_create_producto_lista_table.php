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
        Schema::create('producto_lista', function (Blueprint $table) {
            $table->integer('idListaCompra')->index('fk_producto_has_lista_compras_producto1_idx');
            $table->integer('idProducto')->index('fk_producto_has_lista_compras_lista_compras1_idx');
            $table->integer('cantidad_estimada')->nullable();
            $table->integer('cantidad_real')->nullable();
            $table->float('precio_real')->nullable();

            $table->primary(['idListaCompra', 'idProducto']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_lista');
    }
};
