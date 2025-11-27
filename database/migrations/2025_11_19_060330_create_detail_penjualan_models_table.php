<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('detail_penjualan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('penjualan_id')->constrained('penjualan')->onDelete('cascade');
        $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
        $table->integer('jumlah');
        $table->integer('subtotal');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('detail_penjualan', function (Blueprint $table) {
        // Drop FK berdasarkan kolom saja (paling aman)
        $table->dropForeign(['penjualan_id']);
        $table->dropForeign(['barang_id']);
    });

    // Drop tabel detail_penjualan
    Schema::dropIfExists('detail_penjualan');

}

};
