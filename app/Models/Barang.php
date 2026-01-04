<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'jumlah',
        'kategori_barang',
        'status_kepemilikan',
        'kondisi',
        'tanggal_beli',
        'spesifikasi',
        'foto',
        'keterangan',
        'transaksi_id',
    ];
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    
    public $timestamps = true;

    public function getRouteKeyName()
    {
        return 'id_barang';
    }
}
