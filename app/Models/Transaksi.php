<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;

class Transaksi extends Model
{
    protected $fillable = [
        'jenis',
        'kategori',
        'tanggal',
        'deskripsi',
        'nominal',
    ];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'transaksi_id', 'id');
    }
}
