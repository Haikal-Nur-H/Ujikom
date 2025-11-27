<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class JenisSeeder extends Seeder
{
    public function run()
    {
        DB::table('jenis')->insert([
            ['nama_jenis' => 'Makanan'],
            ['nama_jenis' => 'Minuman'],
        ]);
    }
}

