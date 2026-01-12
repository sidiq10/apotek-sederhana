<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'order_id',
        'total_bayar',
        'metode_pembayaran',
        'tanggal_transaksi',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
