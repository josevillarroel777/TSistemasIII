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
        Schema::create('tbl_conductor', function (Blueprint $table) {
            $table->id();

            $table->string('dni',20)->nullable();
            $table->string('nombre',50)->nullable();
            $table->string('apellido',50)->nullable();
            $table->integer('celular');
            $table->string('direccion',100)->nullable();
            $table->string('correo_electronico',100);
            // 🔥 estado de nullable() a default true, default(true)->change(modifica una col existente) 
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_conductor');
    }
};
