<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('penjualan', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('barang_id');  // WAJIB ADA
        $table->integer('jumlah');
        $table->integer('total_harga');
        $table->date('tanggal');
        $table->timestamps();

        $table->foreign('barang_id')->references('id')->on('barang')->onDelete('cascade');
    });
}


    public function down(): void
    {

    Schema::table('detail_penjualan', function (Blueprint $table) {
        $table->dropForeign(['penjualan_id']);
    });

    Schema::dropIfExists('detail_penjualan');

    }
};
