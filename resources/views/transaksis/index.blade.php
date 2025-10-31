@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Transaksi</h2>
         @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        @elseif(Auth::user()->role === 'kasir')
            <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        @endif
    </div>

<a href="{{ route('transaksis.create') }}" class="btn btn-primary mb-3">Tambah Transaksi</a>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Invoice</th>
                <th>Member</th>
                <th>Outlet</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Dibayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $transaksi)
                <tr>
                    <td>{{ $transaksi->kode_invoice }}</td>
                    <td>{{ $transaksi->member->nama }}</td>
                    <td>{{ $transaksi->outlet->nama }}</td>
                    <td>{{ $transaksi->tgl }}</td>
                    <td>{{ ucfirst($transaksi->status) }}</td>
                    <td>{{ ucfirst($transaksi->dibayar) }}</td>
                    <td>
                        <a href="{{ route('transaksis.show', $transaksi->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('transaksis.edit', $transaksi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
