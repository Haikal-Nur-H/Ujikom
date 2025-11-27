@extends('layouts.master')

@section('title', 'Tambah Jenis')
@section('subtitle', 'Form untuk menambah jenis barang')
@section('breadcrumb', 'Tambah Jenis')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-body">

                <form action="{{ route('jenis.store') }}" method="POST">
                    @csrf

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Jenis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="nama_jenis" class="form-control" required>
                                </td>

                                <td>
                                    <button type="submit" class="btn btn-success">Simpan</button>
                                    <a href="{{ route('jenis.index') }}" class="btn btn-secondary">Kembali</a>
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
