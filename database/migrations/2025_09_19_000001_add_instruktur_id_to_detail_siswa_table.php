<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('detail_siswa', function (Blueprint $table) {
            
            $table->unsignedBigInteger('instruktur_id')->nullable()->after('user_id');

            
            $table->foreign('instruktur_id')
                ->references('id')
                ->on('instrukturs')
                ->nullOnDelete();
        });
    }


    public function down(): void
    {
        Schema::table('detail_siswa', function (Blueprint $table) {
            $table->dropForeign(['instruktur_id']);
            $table->dropColumn('instruktur_id');
        });
    }
};
