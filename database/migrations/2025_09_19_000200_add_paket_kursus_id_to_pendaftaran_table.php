<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            
            $table->unsignedBigInteger('paket_kursus_id')->nullable()->after('kursus_id');
            
            $table->foreign('paket_kursus_id')
                ->references('id_pkt')
                ->on('paket_kursus')
                ->nullOnDelete();
            
            $table->index('paket_kursus_id');
        });
    }


    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['paket_kursus_id']);
            $table->dropIndex(['paket_kursus_id']);
            $table->dropColumn('paket_kursus_id');
        });
    }
};
