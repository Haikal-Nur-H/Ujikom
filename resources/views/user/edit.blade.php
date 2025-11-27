@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Table User</h1>
            </div>

            <div class="card-body">
                <form action="{{ route('user.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <input type="text" name="name"
                           value="{{ $user->name }}" class="form-control">
                </td>
                <td>
                    <input type="email" name="email"
                           value="{{ $user->email }}" class="form-control">
                </td>
                <td>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
                    <button class="btn btn-primary">Simpan</button>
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
