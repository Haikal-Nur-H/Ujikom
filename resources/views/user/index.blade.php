@extends('layouts.master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h1>Table User</h1>
            </div>

            <div class="card-body">
 <a href="{{ route('user.create') }}" class="btn btn-primary">Tambah</a>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <a href="{{ route('user.edit', $user->id) }}"
                                   class="btn btn-warning">Edit</a>

                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Yakin ingin hapus {{ $user->name }}?')">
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
