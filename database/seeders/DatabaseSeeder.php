<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Jenis;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $this->call([
        JenisSeeder::class,
        BarangSeeder::class,
        PenjualanSeeder::class,
        DetailPenjualanSeeder::class,
    ]);
}

}
