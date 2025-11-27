@extends('layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h1>Edit Detail Penjualan</h1>
            </div>

            <div class="card-body">
                <form action="{{ route('detail_penjualan.update', $detail_penjualan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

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

                                <td>
                                    <select name="penjualan_id" class="form-control" required>
                                        @foreach ($penjualan as $p)
                                            <option value="{{ $p->id }}"
                                                {{ $detail_penjualan->penjualan_id == $p->id ? 'selected' : '' }}>
                                                {{ $p->kode_transaksi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <select name="barang_id" class="form-control" required>
                                        @foreach ($barang as $b)
                                            <option value="{{ $b->id }}"
                                                {{ $detail_penjualan->barang_id == $b->id ? 'selected' : '' }}>
                                                {{ $b->nama_barang }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="number" name="jumlah"
                                           value="{{ $detail_penjualan->jumlah }}"
                                           class="form-control" required>
                                </td>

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
