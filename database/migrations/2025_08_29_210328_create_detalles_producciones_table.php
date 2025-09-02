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
        Schema::create('detalles_producciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produccion_id');
            $table->foreign('produccion_id')->references('id')->on('producciones')->onDelete('cascade');

            $table->unsignedBigInteger('producto_id');
            $table->foreign('producto_id')->references('id')->on('productos')->onDelete('cascade');


            $table->unsignedBigInteger('medida_id');
            $table->foreign('medida_id')->references('id')->on('unidades_medida')->onDelete('cascade');

            $table->decimal('cantidad', 10, 2);
            $table->date('fecha_produccion');
            $table->text('observacion')->nullable();
            $table->string('lote')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalles_producciones');
    }
};
