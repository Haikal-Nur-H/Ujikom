@extends('layouts.master')

@section('title', 'Data Jenis Barang')
@section('subtitle', 'Daftar semua jenis barang')
@section('breadcrumb', 'Jenis Barang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h4>Table Jenis Barang</h4>
            </div>

            <div class="card-body">
                <a href="{{ route('jenis.create') }}" class="btn btn-primary mb-3">Tambah Jenis</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($jenis as $j)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $j->nama_jenis }}</td>
                            <td>

                                <form action="{{ route('jenis.destroy', $j->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus {{ $j->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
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
