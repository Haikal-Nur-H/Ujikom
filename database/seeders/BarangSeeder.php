<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class BarangSeeder extends Seeder
{
    public function run()
    {
        DB::table('barang')->insert([
            ['nama_barang' => 'Roti', 'harga' => 10000, 'stok' => 50, 'jenis_id' => 1],
            ['nama_barang' => 'Teh Botol', 'harga' => 5000, 'stok' => 100, 'jenis_id' => 2],
        ]);
    }
}

