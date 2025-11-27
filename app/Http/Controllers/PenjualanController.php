<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Barang;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::all(); // tidak perlu with('barang')
        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
{
    $barangs = Barang::all(); // supaya $barangs tersedia di view
    return view('penjualan.create', compact('barangs'));
}

    public function store(Request $request)
{
    $request->validate([
        'barang_id' => 'required|exists:barang,id',
        'jumlah' => 'required|integer|min:1',
    ]);

    $barang = Barang::find($request->barang_id);
    $total_harga = $barang->harga * $request->jumlah;

    Penjualan::create([
        'barang_id' => $request->barang_id,
        'jumlah' => $request->jumlah,
        'total_harga' => $total_harga,
        'tanggal' => now(),
    ]);

    return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambah');
}

    public function edit($id)
{
    $penjualan = Penjualan::findOrFail($id);
    $barangs = Barang::all(); // supaya $barangs tersedia jika view butuh
    return view('penjualan.edit', compact('penjualan', 'barangs'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'total_harga' => 'required|integer',
        ]);

        $penjualan = Penjualan::findOrFail($id);

        $penjualan->update([
            'nama_barang' => $request->nama_barang,
            'jumlah' => $request->jumlah,
            'total_harga' => $request->total_harga,
        ]);

        return redirect()->route('penjualan.index')
                         ->with('success', 'Penjualan berhasil diperbarui');
    }

    public function destroy($id)
    {
        Penjualan::destroy($id);
        return redirect()->route('penjualan.index')
                         ->with('success', 'Penjualan berhasil dihapus');
    }

    public function show($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        return view('penjualan.show', compact('penjualan'));
    }
}
