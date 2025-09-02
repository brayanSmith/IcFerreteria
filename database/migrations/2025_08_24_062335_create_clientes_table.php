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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();

            $table->string('n_documento');
            $table->string('razon_social')->nullable();
            $table->string('nombre');
            $table->string('municipio')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->unique();

            $table->string('comercial')->nullable();
            $table->string('tipo_cliente')->default('remisionado');

            $table->string('novedad')->default('ninguna');
            $table->string('sector')->nullable();
            $table->string('rut')->nullable();
            $table->string('camara_comercio')->nullable();
            $table->string('estados')->nullable();

            $table->foreign('ruta')->references('id')->on('rutas')->onDelete('set null')->nullable();
            $table->unsignedBigInteger('ruta')->nullable();

            $table->timestamps();
        });

        Schema::create('rutas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_ruta')->unique();
            $table->string('municipio')->nullable();
            $table->string('alistamiento')->nullable();
            $table->string('despacho')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
        Schema::dropIfExists('rutas');
    }
};
