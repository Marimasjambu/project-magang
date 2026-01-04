<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('detail_siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->unsignedBigInteger('pendaftaran_id')->nullable();
            $table->string('nis')->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('nama_ortu');
            $table->string('ijasah')->nullable();
            $table->enum('status', ['aktif', 'lulus', 'alumni', 'berhenti'])->default('aktif');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('pendaftaran_id')->references('id')->on('pendaftaran')->onDelete('set null');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('detail_siswa');
    }
};
