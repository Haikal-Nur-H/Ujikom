@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h1>Table Detail Penjualan</h1>
            </div>

            <div class="card-body">
                <a href="{{ route('detail_penjualan.create') }}" class="btn btn-primary">Tambah</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Penjualan</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($detail_penjualan as $detail_penjualan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail_penjualan->penjualan_id }}</td>
                            <td>{{ $detail_penjualan->barang->nama_barang ?? '-' }}</td>
                            <td>{{ $detail_penjualan->jumlah }}</td>
                            <td>{{ number_format($detail_penjualan->subtotal) }}</td>

                            <td>
                                <a href="{{ route('detail_penjualan.edit', $detail_penjualan->id) }}"
                                   class="btn btn-warning">Edit</a>

                                <form action="{{ route('detail_penjualan.destroy', $detail_penjualan->id) }}" method="POST" class="detail_penjualan-inline"
                                      onsubmit="return confirm('Yakin ingin hapus detail ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
 @endforeach
                    </tbody>

                </table>

            </div>

        </div>
    </div>
</div>
@endsection
