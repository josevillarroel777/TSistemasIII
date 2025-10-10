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

            $table->string('matricula',30)->nullable(false);
            $table->string('marca',30);
            $table->string('modelo',30);
            $table->integer('cap_asientos')->nullable(false);
            $table->string('tipo',30);
            $table->boolean('estado')->default(true);
            
            $table->timestamps();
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
