<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Barang;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    // Tampilkan semua d penjualan
    public function index()
    {
        $detail_penjualan = DetailPenjualan::with(['penjualan', 'barang'])->get();

        return view('detail_penjualan.index', compact('detail_penjualan'));
    }

    // Halaman tambah d
    public function create()
    {
        $penjualan = Penjualan::all();
        $barang = Barang::all();

        return view('detail_penjualan.create', compact('penjualan', 'barang'));
    }

    // Simpan d
    public function store(Request $request)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualan,id',
            'barang_id'    => 'required|exists:barang,id',
            'jumlah'       => 'required|integer|min:1',
        ]);

        // Ambil harga barang
        $barang = Barang::find($request->barang_id);
        $subtotal = $barang->harga * $request->jumlah;

        DetailPenjualan::create([
            'penjualan_id' => $request->penjualan_id,
            'barang_id'    => $request->barang_id,
            'jumlah'       => $request->jumlah,
            'subtotal'     => $subtotal,
        ]);

        return redirect()->route('detail_penjualan.index')->with('success', 'Detail Penjualan berhasil ditambahkan');
    }

    // Halaman edit
    public function edit($id)
    {
        $detail_penjualan = DetailPenjualan::findOrFail($id);
        $penjualan = Penjualan::all();
        $barang = Barang::all();

        return view('detail_penjualan.edit', compact('detail_penjualan','penjualan', 'barang'));
    }

    // Update d
    public function update(Request $request, $id)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualan,id',
            'barang_id'    => 'required|exists:barang,id',
            'jumlah'       => 'required|integer|min:1',
        ]);

        $detail_penjualan = DetailPenjualan::findOrFail($id);

        $barang = Barang::find($request->barang_id);
        $subtotal = $barang->harga * $request->jumlah;

        $detail_penjualan->update([
            'penjualan_id' => $request->penjualan_id,
            'barang_id'    => $request->barang_id,
            'jumlah'       => $request->jumlah,
            'subtotal'     => $subtotal,
        ]);

        return redirect()->route('detail_penjualan.index')->with('success', 'Detail berhasil diperbarui');
    }

    // Hapus d
    public function destroy($id)
    {
        DetailPenjualan::destroy($id);
        return redirect()->route('detail_penjualan.index')->with('success', 'Detail berhasil dihapus');
    }

    // Detail (Show)
    public function show($id)
    {
        $detail_penjualan = DetailPenjualan::with(['penjualan', 'barang'])->findOrFail($id);

        return view('detail_penjualan.show', compact('detail_penjualan'));
    }
}
