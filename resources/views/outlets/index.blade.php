@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Outlet</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>

    <a href="{{ route('outlets.create') }}" class="btn btn-primary mb-3">Tambah Outlet</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($outlets as $outlet)
                <tr>
                    <td>{{ $outlet->nama }}</td>
                    <td>{{ $outlet->alamat }}</td>
                    <td>{{ $outlet->tlp }}</td>
                    <td>
                        <a href="{{ route('outlets.edit', $outlet->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('outlets.destroy', $outlet->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin hapus outlet ini?')"
                                class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada data outlet</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
