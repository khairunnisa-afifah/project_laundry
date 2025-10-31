@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Laporan Transaksi</h2>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        @elseif(Auth::user()->role === 'kasir')
            <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
         @elseif(Auth::user()->role === 'owner')
            <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
        @endif
    </div>

    <!-- Form filter tanggal -->
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 mb-3">
        <div class="col-md-4">
            <label>Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label>Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filter</button>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Invoice</th>
                <th>Pelanggan</th>
                <th>Outlet</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Dibayar</th>
                <th>Kasir</th>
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
                    <td>{{ $transaksi->user->nama }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <a href="{{ route('laporan.cetak', request()->all()) }}" class="btn btn-danger" target="_blank">
            Cetak
        </a>
</div>
@endsection
