@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h1>Tambah Detail Penjualan</h1>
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

                <form action="{{ route('detail_penjualan.store') }}" method="POST">
                    @csrf

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Penjualan</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>

                                <!-- pilih penjualan -->
                                <td>
                                    <select name="penjualan_id" class="form-control" required>
                                        <option value="">-- Pilih Penjualan --</option>
                                        @foreach ($penjualan as $p)
                                            <option value="{{ $p->id }}">
                                                {{ $p->kode_transaksi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <!-- pilih barang -->
                                <td>
                                    <select name="barang_id" class="form-control" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barang as $b)
                                            <option value="{{ $b->id }}">
                                                {{ $b->nama_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <!-- jumlah -->
                                <td>
                                    <input type="number" name="jumlah"
                                           class="form-control" required>
                                </td>

                                <!-- tombol -->
                                <td>
                                    <a href="{{ route('detail_penjualan.index') }}"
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
