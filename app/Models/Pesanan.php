<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Layanan;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelanggan',
        'layanan_id',
        'status',
        'tanggal_pemesanan',
        'bukti_pembayaran',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
