<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_obat',
        'harga',
        'stok',
        'deskripsi',
        'jenis',
    ];

    public function kategoriObat()
    {
        return $this->belongsTo(KategoriObat::class, 'kategori_id');
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
