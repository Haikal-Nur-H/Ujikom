@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h1>Edit Data Barang</h1>
            </div>

            <div class="card-body">
                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>jenis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="nama_barang"
                                           value="{{ $barang->nama_barang }}"
                                           class="form-control" required>
                                </td>

                                <td>
                                    <input type="number" name="harga"
                                           value="{{ $barang->harga }}"
                                           class="form-control" required>
                                </td>

                                <td>
                                    <input type="number" name="stok"
                                           value="{{ $barang->stok }}"
                                           class="form-control" required>
                                </td>

                                <td>
                                    <input type="text" name="jenis"
                                           value="{{ $barang->jenis }}"
                                           class="form-control">
                                </td>

                                <td>
                                    <a href="{{ route('barang.index') }}"
                                       class="btn btn-secondary">
                                        Kembali
                                    </a>

                                    <button type="submit" class="btn btn-primary">
                                        Simpan
                                    </button>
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
