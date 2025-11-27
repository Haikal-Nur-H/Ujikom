<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class DetailPenjualanSeeder extends Seeder
{
    public function run()
    {
        DB::table('detail_penjualan')->insert([
            [
                'penjualan_id' => 1,
                'barang_id' => 1,
                'jumlah' => 2,
                'subtotal' => 20000
            ],
            [
                'penjualan_id' => 2,
                'barang_id' => 2,
                'jumlah' => 1,
                'subtotal' => 5000
            ],
        ]);
    }
}
