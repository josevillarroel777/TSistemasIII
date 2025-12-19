<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Esta carpeta se crea con el modelo, sirve para crear la tabla en la bd
     */
    public function up(): void
    {
        Schema::create('tbl_bus', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('fkid_conductor')->nullable(false);
            $table->integer('num_bus')->unique(); // Not null y único
            $table->string('matricula', 30)->nullable(false); // Not null
            $table->string('marca', 30)->nullable(false);
            $table->string('modelo', 30)->nullable(); // Opcional
            $table->integer('cap_asientos')->nullable(false);
            $table->string('categoria', 30)->nullable();
            $table->boolean('estado')->default(true);

            $table->timestamps();

            // Si necesitas la relación con la tabla de conductores
            
            // RELACIÓN FOREIGN KEY - SIEMPRE AL FINAL
        /* $table->foreign('fkid_conductor')
              ->references('id')
              ->on('tbl_conductor')
              ->onDelete('set null'); */
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_bus');
    }
};
