<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('instruktur_kursus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instruktur_id')->constrained()->onDelete('cascade');
            $table->foreignId('kursus_id')->constrained('kursus', 'id_kursus')->onDelete('cascade');
            $table->unique(['instruktur_id', 'kursus_id']);
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('instruktur_kursus');
    }
};
