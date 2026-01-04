<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipSurat extends Model
{
    protected $table = 'arsip_surat'; 
    protected $fillable = [
        'no_surat','kategori_surat','tanggal_surat',
        'pengirim','penerima','dari','kepada',
        'perihal','deskripsi_surat','tanggal_diterima',
        'file_surat',
    ];
}
