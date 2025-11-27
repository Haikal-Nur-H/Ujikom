<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    // Tampilkan semua jenis
    public function index()
    {
        $jenis = Jenis::all();
        return view('jenis.index', compact('jenis'));
    }

    // Halaman tambah jenis
    public function create()
    {
        return view('jenis.create');
    }

    // Simpan jenis baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255',
        ]);

        Jenis::create([
            'nama_jenis' => $request->nama_jenis,
        ]);

        return redirect()->route('jenis.index')->with('success', 'Jenis berhasil ditambah');
    }

    // Halaman edit jenis
    public function edit($id)
    {
        $jenis = Jenis::findOrFail($id);
        return view('jenis.edit', compact('jenis'));
    }

    // Update jenis
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jenis' => 'required|string|max:255',
        ]);

        $jenis = Jenis::findOrFail($id);

        $jenis->update([
            'nama_jenis' => $request->nama_jenis,
        ]);

        return redirect()->route('jenis.index')->with('success', 'Jenis berhasil diperbarui');
    }

    // Hapus jenis
    public function destroy($id)
    {
        Jenis::destroy($id);
        return redirect()->route('jenis.index')->with('success', 'Jenis berhasil dihapus');
    }

    // Lihat detail jenis
    public function show($id)
    {
        $jenis = Jenis::findOrFail($id);
        return view('jenis.show', compact('jenis'));
    }
}
