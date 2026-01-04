<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id('id_sertifikat');
            $table->string('no_sertif')->nullable();
            $table->enum('status', ['diproses', 'selesai', 'dihubungi', 'sudah diambil'])->default('diproses');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
