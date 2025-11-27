<?php

namespace App\Models;

use App\Models\Penjualan;
use App\Models\Barang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'barang_id',
        'jumlah',
        'total_harga',
        'tanggal'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
