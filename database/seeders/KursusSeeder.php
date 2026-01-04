<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kursus;

class KursusSeeder extends Seeder
{
    public function run(){
        Kursus::insert([
            ['nama_kursus' => 'Pengenalan Komputer'],
            ['nama_kursus' => 'Microsoft Office'],
            ['nama_kursus' => 'Aplikasi Perkantoran'],
            ['nama_kursus' => 'Desain Grafis'],
            ['nama_kursus' => 'Video Editing'],
            ['nama_kursus' => 'Aplikasi Akuntansi'],
            ['nama_kursus' => 'TKJ (Teknik Komputer dan Jaringan)'],
            ['nama_kursus' => 'Desain Arsitektur'],
            ['nama_kursus' => 'Aplikasi Statistik'],
            ['nama_kursus' => 'Pemrograman (Desktop)'],
            ['nama_kursus' => 'Pemrograman (Website)'],
            ['nama_kursus' => 'Pemrograman (Mobile)'],
        ]);
    }
}
