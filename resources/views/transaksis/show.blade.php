@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Transaksi</h2>

    <p><strong>Kode Invoice:</strong> {{ $transaksi->kode_invoice }}</p>
    <p><strong>Pelanggan:</strong> {{ $transaksi->member->nama }}</p>
    <p><strong>Outlet:</strong> {{ $transaksi->outlet->nama }}</p>
    <p><strong>Tanggal:</strong> {{ $transaksi->tgl }}</p>
    <p><strong>Batas Waktu:</strong> {{ $transaksi->batas_waktu }}</p>
    <p><strong>Status:</strong> {{ ucfirst($transaksi->status) }}</p>
    <p><strong>Dibayar:</strong> {{ ucfirst($transaksi->dibayar) }}</p>
    <p><strong>Kasir:</strong> {{ $transaksi->user->nama }}</p>

    <h5>Detail Paket</h5>
    <table class="table">
        <thead>
            <tr>
                <th>Paket</th>
                <th>Qty</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
                <tr>
                    <td>{{ $detail->paket->nama_paket }} (Rp {{ number_format($detail->paket->harga,0,',','.') }})</td>
                    <td>{{ $detail->qty }}</td>
                    <td>{{ $detail->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Kembali</a>

    <a href="{{ route('transaksis.cetak', $transaksi->id) }}" class="btn btn-success" target="_blank">
        Cetak
    </a>
</div>
@endsection
