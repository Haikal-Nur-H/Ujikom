<?php

namespace App\Models;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    // 1️⃣ Nama tabel (opsional, Laravel otomatis menebak)
    // protected $table = 'produk';

    // 2️⃣ Kolom yang bisa diisi massal
    protected $table = 'barang';

    protected $fillable = [
        'nama_barang',
        'stok',
        'harga',
        'jenis_id'
    ];

    // 3️⃣ Relasi ke Detail Penjualan
    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'barang_id');
    }
}
