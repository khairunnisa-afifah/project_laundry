@extends('layouts.app')

@section('content')
    <h2>Tambah Outlet</h2>

    <form method="POST" action="{{ route('outlets.store') }}">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="tlp" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('outlets.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
