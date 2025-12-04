<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('barcos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100); 
            $table->string('tipo', 100);
            $table->unsignedSmallInteger('capacidad'); // Usamos un entero pequeño para capacidad
            $table->unsignedSmallInteger('año_fabricacion'); // Usamos un entero para el año

            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('barcos');
    }
};
