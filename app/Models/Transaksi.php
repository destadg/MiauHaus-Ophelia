<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = [
        'user_id', 'kucing_id', 'jenis_layanan', 'paket_layanan',
        'harga_paket', 'diskon', 'total_akhir', 'tanggal_layanan', 'catatan'
    ];

    public function kucing()
    {
        return $this->belongsTo(Kucing::class);
    }
}