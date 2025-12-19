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
        Schema::create('tbl_terminal', function (Blueprint $table) {
            $table->id();

            $table->string('nombre',50)->nullable(false);
            $table->string('direccion',100)->nullable(false);
            $table->string('departamento',20)->nullable(false);
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_terminal');
    }
};
