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
        Schema::create('tbl_pasajero', function (Blueprint $table) {
            $table->id();

            $table->string('dni',20)->nullable(false); //Not null
            $table->string('nombre',50)->nullable(false);
            $table->string('apellido',50)->nullable(false);
            $table->integer('celular')->nullable(); //opcional
            $table->string('correo_electronico',100)->nullable(false);
            $table->date('fecha_nacimiento')->nullable(false);
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_pasajero');
    }
};
