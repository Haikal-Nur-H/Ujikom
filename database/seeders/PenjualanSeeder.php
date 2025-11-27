<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class PenjualanSeeder extends Seeder
{
    public function run()
    {
        DB::table('penjualan')->insert([
          ['nama_barang' => 'Chuba','jumlah' => 90,],
          ['nama_barang' => 'Roti mas','jumlah' => 70,],
        ]);
    }
}

