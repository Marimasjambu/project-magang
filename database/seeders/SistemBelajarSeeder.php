<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;   
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SistemBelajarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sistem_belajar')->insert([
            ['jenis' => 'Regular'],
            ['jenis' => 'Semiprivate'],
            ['jenis' => 'Private'],
        ]);
    }
}
