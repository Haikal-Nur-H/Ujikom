@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h1>Tambah Penjualan</h1>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penjualan.store') }}" method="POST">
                    @csrf

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <select name="barang_id" class="form-control" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barangs as $barang)
                                            <option value="{{ $barang->id }}">{{ $barang->nama_barang }}</option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" name="jumlah" class="form-control" min="1" required>
                                </td>

                                <td>
                                    <button type="submit" class="btn btn-success">Simpan</button>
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
