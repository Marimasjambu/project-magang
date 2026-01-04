<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketKursusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil mapping kursus: nama_kursus => id_kursus
        $kursusMap = \App\Models\Kursus::pluck('id_kursus', 'nama_kursus');

        // Ambil mapping sistem belajar: jenis => id
        // Pastikan SistemBelajarSeeder sudah dijalankan lebih dulu
        $sistemMap = DB::table('sistem_belajar')->pluck('id', 'jenis');

        // Definisikan paket per kursus di sini.
        // Tinggal tambahkan/ubah/hapus item pada setiap array kursus sesuai kebutuhan Anda.
        // Field yang didukung: jenis_paket, level (null|basic|advance|professional), sistem_belajar (regular|semiprivate|private), jml_pertemuan, harga
        $paketByKursus = [
            'Pengenalan Komputer' => [
                [
                    'jenis_paket' => 'Pengenalan Komputer Dasar',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 500000,
                ],
                [
                    'jenis_paket' => 'Pengenalan Komputer Dasar',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 6,
                    'harga' => 450000,
                ],
                                [
                    'jenis_paket' => 'Pengenalan Komputer Dasar',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 750000,
                ],
            ],

            'Microsoft Office' => [
                [
                    'jenis_paket' => 'Microsoft Office',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 800000,
                ],
                [
                    'jenis_paket' => 'Microsoft Office',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 800000,
                ],
                [
                    'jenis_paket' => 'Microsoft Office',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 800000,
                ],

                [
                    'jenis_paket' => 'Microsoft Word',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 500000,
                ],
                [
                    'jenis_paket' => 'Microsoft Word',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 500000,
                ],
                [
                    'jenis_paket' => 'Microsoft Word',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 500000,
                ],

                [
                    'jenis_paket' => 'Microsoft Powerpoint',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 5,
                    'harga' => 300000,
                ],
                [
                    'jenis_paket' => 'Microsoft Powerpoint',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 5,
                    'harga' => 300000,
                ],
                [
                    'jenis_paket' => 'Microsoft Powerpoint',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 5,
                    'harga' => 300000,
                ],

                [
                    'jenis_paket' => 'Microsoft Excel (1)',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 550000,
                ],
                [
                    'jenis_paket' => 'Microsoft Excel (1)',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 550000,
                ],
                [
                    'jenis_paket' => 'Microsoft Excel (1)',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 550000,
                ],
                
                [
                    'jenis_paket' => 'Microsoft Excel (2)',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 16,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Microsoft Excel (2)',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 16,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Microsoft Excel (2)',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 16,
                    'harga' => 1000000,
                ],
            ],

            'Aplikasi Perkantoran' => [
                [
                    'jenis_paket' => 'Aplikasi Perkantoran',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 24,
                    'harga' => 1500000,
                ],
                [
                    'jenis_paket' => 'Aplikasi Perkantoran',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 24,
                    'harga' => 1500000,
                ],
                [
                    'jenis_paket' => 'Aplikasi Perkantoran',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 24,
                    'harga' => 1500000,
                ],

                [
                    'jenis_paket' => 'Aplikasi Perkantoran Profesional',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 35,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Aplikasi Perkantoran Profesional',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 35,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Aplikasi Perkantoran Profesional',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 35,
                    'harga' => 2000000,
                ],
            ],

            // Di bawah ini disiapkan semua nama kursus lain agar Anda bisa langsung menambahkan jenis paketnya
            'Desain Grafis' => [
                // Contoh:
                [
                    'jenis_paket' => 'Canva',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 5,
                    'harga' => 300000,
                ],
                [
                    'jenis_paket' => 'Canva',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 5,
                    'harga' => 300000,
                ],
                [
                    'jenis_paket' => 'Canva',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 5,
                    'harga' => 300000,
                ],
                [
                    'jenis_paket' => 'Corel Draw',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Corel Draw',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Corel Draw',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Adobe Photoshop',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Adobe Photoshop',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Adobe Photoshop',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Adobe Illustrator',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Adobe Illustrator',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Adobe Illustrator',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Upgrade Skill Praktisi',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Upgrade Skill Praktisi',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Upgrade Skill Praktisi',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 2000000,
                ],
            ],
            'Video Editing' => [
                [
                    'jenis_paket' => 'Adobe Premier Pro',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Adobe Premier Pro',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Adobe Premier Pro',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 2000000,
                ],
            ],
            'Aplikasi Akuntansi' => [
                [
                    'jenis_paket' => 'Accurate',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Accurate',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 1000000,
                ],
                [
                    'jenis_paket' => 'Accurate',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 1000000,
                ],
            ],
            'TKJ (Teknik Komputer dan Jaringan)' => [
                [
                    'jenis_paket' => 'Teknik Komputer dan Jaringan',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Teknik Komputer dan Jaringan',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 2000000,
                ],
                [
                    'jenis_paket' => 'Teknik Komputer dan Jaringan',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 2000000,
                ],
            ],
            'Desain Arsitektur' => [
                [
                    'jenis_paket' => 'AutoCAD',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 1760000,
                ],
                [
                    'jenis_paket' => 'AutoCAD',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 1760000,
                ],
                [
                    'jenis_paket' => 'AutoCAD',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 1760000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + RAB',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 2750000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + RAB',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 2750000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + RAB',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 2750000,
                ],
                [
                    'jenis_paket' => 'Sketchup Basic',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 1650000,
                ],
                [
                    'jenis_paket' => 'Sketchup Basic',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 1650000,
                ],
                [
                    'jenis_paket' => 'Sketchup Basic',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 1650000,
                ],
                [
                    'jenis_paket' => 'Sketchup Standard',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 14,
                    'harga' => 2750000,
                ],
                [
                    'jenis_paket' => 'Sketchup Standard',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 14,
                    'harga' => 2750000,
                ],
                [
                    'jenis_paket' => 'Sketchup Standard',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 14,
                    'harga' => 2750000,
                ],
                [
                    'jenis_paket' => 'Lumion',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 20,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Lumion',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 20,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Lumion',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 20,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + Sketchup',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 3000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + Sketchup',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 3000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + Sketchup',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 3000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + Sketchup &3Ds Max',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 30,
                    'harga' => 5000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + Sketchup & 3Ds Max',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 30,
                    'harga' => 5000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD + Sketchup & 3Ds Max',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 30,
                    'harga' => 5000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD, Sketchup, 3Ds Max, & Lumion',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 50,
                    'harga' => 7000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD, Sketchup, 3Ds Max, & Lumion',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 50,
                    'harga' => 7000000,
                ],
                [
                    'jenis_paket' => 'AutoCAD, Sketchup, 3Ds Max, & Lumion',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 50,
                    'harga' => 7000000,
                ],
                
            ],
            'Aplikasi Statistik' => [
                [
                    'jenis_paket' => 'SPSS Beginner',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 4,
                    'harga' => 250000,
                ],
                [
                    'jenis_paket' => 'SPSS Beginner',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 4,
                    'harga' => 250000,
                ],
                [
                    'jenis_paket' => 'SPSS Beginner',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 4,
                    'harga' => 250000,
                ],
                [
                    'jenis_paket' => 'SPSS Basic',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 600000,
                ],
                [
                    'jenis_paket' => 'SPSS Basic',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 600000,
                ],
                [
                    'jenis_paket' => 'SPSS Basic',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 600000,
                ],
                [
                    'jenis_paket' => 'SPSS Standard',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 850000,
                ],
                [
                    'jenis_paket' => 'SPSS Standard',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 850000,
                ],
                [
                    'jenis_paket' => 'SPSS Standard',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 850000,
                ],
                [
                    'jenis_paket' => 'SPSS professional',
                    'level' => null,
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 26,
                    'harga' => 1400000,
                ],
                [
                    'jenis_paket' => 'SPSS professional',
                    'level' => null,
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 26,
                    'harga' => 1400000,
                ],
                [
                    'jenis_paket' => 'SPSS professional',
                    'level' => null,
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 26,
                    'harga' => 1400000,
                ],
            ],
            'Pemrograman (Desktop)' => [
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 1600000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 1600000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 1600000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'professional',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'professional',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Delphi',
                    'level' => 'professional',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Java',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 1600000,
                ],
                [
                    'jenis_paket' => 'Java',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 1600000,
                ],
                [
                    'jenis_paket' => 'Java',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 1600000,
                ],
                [
                    'jenis_paket' => 'Java',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Java',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Java',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'Electron',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 8,
                    'harga' => 20000000,
                ],
                [
                    'jenis_paket' => 'Electron',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 8,
                    'harga' => 20000000,
                ],
                [
                    'jenis_paket' => 'Electron',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 8,
                    'harga' => 20000000,
                ],
                [
                    'jenis_paket' => 'Electron',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 30000000,
                ],
                [
                    'jenis_paket' => 'Electron',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 30000000,
                ],
                [
                    'jenis_paket' => 'Electron',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 30000000,
                ],
                
            ],
            'Pemrograman (Website)' => [
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 2500000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 15,
                    'harga' => 4500000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 15,
                    'harga' => 4500000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 15,
                    'harga' => 4500000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'professional',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 4000000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'professional',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 4000000,
                ],
                [
                    'jenis_paket' => 'HTML, CSS, JavaScript & PHP',
                    'level' => 'professional',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 4000000,
                ],
            ],
            'Pemrograman (Mobile)' => [
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 4200000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 4200000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 4200000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'professional',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 5400000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'professional',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 5400000,
                ],
                [
                    'jenis_paket' => 'Flutter',
                    'level' => 'professional',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 5400000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 3500000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 4200000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 4200000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 4200000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'professional',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 5400000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'professional',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 5400000,
                ],
                [
                    'jenis_paket' => 'Ionic',
                    'level' => 'professional',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 5400000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'basic',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 10,
                    'harga' => 3000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'basic',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 10,
                    'harga' => 3000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'basic',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 10,
                    'harga' => 3000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'advance',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 4000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'advance',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 4000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'advance',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 4000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'professional',
                    'sistem_belajar' => 'regular',
                    'jml_pertemuan' => 12,
                    'harga' => 5000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'professional',
                    'sistem_belajar' => 'semiprivate',
                    'jml_pertemuan' => 12,
                    'harga' => 5000000,
                ],
                [
                    'jenis_paket' => 'Vue',
                    'level' => 'professional',
                    'sistem_belajar' => 'private',
                    'jml_pertemuan' => 12,
                    'harga' => 5000000,
                ],
            ],
        ];

        // Build rows untuk insert massal berdasarkan mapping di atas
        $rows = [];
        foreach ($paketByKursus as $namaKursus => $pakets) {
            $kursusId = $kursusMap[$namaKursus] ?? null;
            if (!$kursusId) {
                // Nama kursus belum ada di tabel kursus → lewati
                continue;
            }

            foreach ($pakets as $p) {
                // Cari id sistem_belajar berdasarkan nama jenis
                $sistemBelajarId = isset($p['sistem_belajar']) ? ($sistemMap[$p['sistem_belajar']] ?? null) : null;

                $rows[] = [
                    'kursus_id' => $kursusId,
                    'sistem_belajar_id' => $sistemBelajarId,
                    'jenis_paket' => $p['jenis_paket'],
                    'level' => $p['level'] ?? null,
                    'jml_pertemuan' => $p['jml_pertemuan'],
                    'harga' => $p['harga'],
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('paket_kursus')->insert($rows);
        }
    }
}
