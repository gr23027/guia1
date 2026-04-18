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
        Schema::create('usuarios', function (Blueprint $table) {
            // id int (Primary Key)
            $table->id(); 
            
            // nombre varchar
            $table->string('nombre'); 
            
            // email varchar (agregamos unique por buena práctica)
            $table->string('email')->unique(); 
            
            // telefono varchar
            $table->string('telefono')->nullable(); 
            
            // Timestamps para created_at y updated_at (opcional pero recomendado)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};