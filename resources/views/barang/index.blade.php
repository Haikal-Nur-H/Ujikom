@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Table Barang</h1>
            </div>
            <div class="card-body">
                <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah</a>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($barang as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $b->nama_barang }}</td>
                            <td>{{ $b->harga }}</td>
                            <td>{{ $b->Stok }}</td>
                            <td>{{ $b->Jenis }}</td>
                            <td>
                                <a href="{{ route('barang.edit', $b->id) }}"
                                   class="btn btn-warning">Edit</a>

                                <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Yakin ingin hapus {{ $b->nama_barang }}?')">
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
