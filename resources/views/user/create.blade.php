@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Tambah User</h1>
            </div>

            <div class="card-body">
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" name="name" class="form-control" required>
                                </td>
                                <td>
                                    <input type="email" name="email" class="form-control" required>
                                </td>
                                <td>
                                    <input type="password" name="password" class="form-control" required>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-success">Simpan</button>
                                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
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
