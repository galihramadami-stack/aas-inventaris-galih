<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama',
        'kategori_id',
        'stok'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function transaksis()
    {
        return $this->belongsToMany(Transaksi::class, 'transaksi_barang')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}
