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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();

            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');
            $table->unsignedBigInteger('categoria_id');

            $table->foreign('sub_categoria_id')->references('id')->on('sub_categorias')->onDelete('set null');
            $table->unsignedBigInteger('sub_categoria_id')->nullable();

            $table->decimal('precio_costo', 8, 2);
            $table->decimal('precio_ferretero', 8, 2);
            $table->decimal('precio_mayorista', 8, 2);
            $table->decimal('precio_detal', 8, 2);

            $table->string('imagen')->nullable();
            $table->string('enunciado')->nullable();
            $table->timestamps();
        });

        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('sub_categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('sub_categorias');
    }
};
