@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Transaksi</h2>

    <form method="POST" action="{{ route('transaksis.update', $transaksi->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="baru" {{ $transaksi->status == 'baru' ? 'selected' : '' }}>Baru</option>
                <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>Diambil</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="dibayar" class="form-label">Pembayaran</label>
            <select name="dibayar" id="dibayar" class="form-control">
                <option value="belum_dibayar" {{ $transaksi->dibayar == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="dibayar" {{ $transaksi->dibayar == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
