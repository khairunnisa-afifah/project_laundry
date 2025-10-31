@extends('layouts.app')

@section('content')
<h2>Edit Pengguna</h2>

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $user->nama }}" required>
    </div>
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
    </div>
    <div class="mb-3">
        <label>Password (opsional)</label>
        <input type="password" name="password" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
    </div>
    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="form-control" required>
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
            <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Outlet</label>
        <select name="id_outlet" class="form-control" required>
            @foreach($outlets as $outlet)
                <option value="{{ $outlet->id }}" {{ $user->id_outlet == $outlet->id ? 'selected' : '' }}>
                    {{ $outlet->nama }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Perbarui</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
