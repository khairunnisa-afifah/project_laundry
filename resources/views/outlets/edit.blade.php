@extends('layouts.app')

@section('content')
    <h2>Edit Outlet</h2>

    <form method="POST" action="{{ route('outlets.update', $outlet->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $outlet->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $outlet->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="tlp" class="form-control" value="{{ $outlet->tlp }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('outlets.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
