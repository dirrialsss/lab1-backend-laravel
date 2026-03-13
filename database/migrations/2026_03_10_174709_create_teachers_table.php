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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();                                      // ID 
            $table->string('fullname', 100);                   // Прізвище 
            $table->string('position', 100);                   // Посада 
            $table->string('degree', 50)->nullable();          // Ступінь (може бути порожнім)
            $table->string('room_number', 20);                 // Номер аудиторії 
            $table->text('description')->nullable();           // Опис (може бути порожнім)
            $table->timestamps();                               // created_at та updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};