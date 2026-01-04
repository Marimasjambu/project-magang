<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('sesi_les', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $t->date('tanggal');                 // 1 baris = 1 sesi pada tanggal ini
            $t->time('jam_mulai')->nullable();   // ambil dari kolom 'jam' pendaftaran
            $t->time('jam_selesai')->nullable(); // opsional
            $t->string('status')->default('scheduled'); // scheduled/done/cancelled
            $t->timestamps();

            $t->unique(['pendaftaran_id', 'tanggal']);
            $t->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_les');
    }
};
