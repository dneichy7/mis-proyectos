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
        Schema::create('usuario', function (Blueprint $table) {
            $table->integer('IdUsuario', true);
            $table->float('nombre')->nullable();
            $table->float('apellido1')->nullable();
            $table->float('apellido2')->nullable();
            $table->date('fecha_creado')->nullable();
            $table->date('fecha_eliminado')->nullable();
            $table->integer('IdRol')->index('fk_usuario_rol1_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
