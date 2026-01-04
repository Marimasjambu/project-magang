<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('detail_siswa', function (Blueprint $table) {
            $table->decimal('nilai_sikap', 5, 2)->nullable();
            $table->decimal('nilai_tugas', 5, 2)->nullable();
            $table->decimal('nilai_teori', 5, 2)->nullable();
            $table->decimal('nilai_praktik', 5, 2)->nullable();
        });
    }


    public function down(): void
    {
        Schema::table('detail_siswa', function (Blueprint $table) {
            $table->dropColumn(['nilai_sikap', 'nilai_tugas', 'nilai_teori', 'nilai_praktik']);
        });
    }
};
