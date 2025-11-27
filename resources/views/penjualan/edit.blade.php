@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h1>Edit Penjualan</h1>
            </div>

            <div class="card-body">
                <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <select name="barang_id" class="form-control" required>
                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}"
                                                {{ $penjualan->barang_id == $barang->id ? 'selected' : '' }}>
                                                {{ $barang->nama_barang }} (Rp {{ number_format($barang->harga,0,',','.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" name="jumlah" value="{{ $penjualan->jumlah }}"
                                           class="form-control" min="1" required>
                                </td>

                                <td>
                                    <input type="text" class="form-control" value="Rp {{ number_format($penjualan->total_harga,0,',','.') }}" readonly>
                                </td>

                                <td>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection
