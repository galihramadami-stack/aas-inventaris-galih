<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'jenis',        // masuk / keluar
        'tanggal',
        'keterangan'
    ];

    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'transaksi_barang')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}
