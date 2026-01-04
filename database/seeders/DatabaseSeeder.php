<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DetailSiswa;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call other seeders
        $this->call([
            SistemBelajarSeeder::class,
            KursusSeeder::class,
            PaketKursusSeeder::class,
        ]);

        User::updateOrInsert(
            ['email' => 'admin@admin.com'], // Kriteria pencarian
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now()
            ]
        );

        // Menambahkan Siswa jika belum ada atau update jika ada
        User::updateOrInsert(
            ['email' => 'siswa@coba.com'],
            [
                'name' => 'Siswa',
                'password' => Hash::make('siswa123'),
                'role' => 'siswa',
                'email_verified_at' => now()
            ]
        );

       // Menambahkan Instruktur jika belum ada atau update jika ada
        User::updateOrInsert(
            ['email' => 'instruktur@coba.com'],
            [
                'name' => 'Instruktur',
                'password' => Hash::make('instruktur123'),
                'role' => ' instruktur',
                'email_verified_at' => now()
            ]
        );
        User::updateOrInsert(
            ['email' => 'atasan@coba.com'],
            [
                'name' => 'atasan',
                'password' => Hash::make('atasan123'),
                'role' => 'atasan',
                'email_verified_at' => now()
            ]
        );
    }
}
