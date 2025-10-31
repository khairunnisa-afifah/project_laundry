@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Transaksi</h2>

    <form method="POST" action="{{ route('transaksis.store') }}">
        @csrf

        <!-- Pilih Member -->
        <div class="mb-3">
            <label for="id_member" class="form-label">Pelanggan</label>
            <select name="id_member" id="id_member" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- Pilih Outlet -->
        <div class="mb-3">
            <label for="id_outlet" class="form-label">Outlet</label>
            <select name="id_outlet" id="id_outlet" class="form-control" required>
                <option value="">-- Pilih Outlet --</option>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- Biaya tambahan -->
        <div class="mb-3">
            <label for="biaya_tambahan" class="form-label">Biaya Tambahan</label>
            <input type="number" name="biaya_tambahan" class="form-control" value="0">
        </div>

        <!-- Diskon -->
        <div class="mb-3">
            <label for="diskon" class="form-label">Diskon (%)</label>
            <input type="number" name="diskon" class="form-control" value="0">
        </div>

        <!-- Pajak -->
        <div class="mb-3">
            <label for="pajak" class="form-label">Pajak (Rp)</label>
            <input type="number" name="pajak" class="form-control" value="0">
        </div>

        <!-- Pilih Paket -->
        <h5>Detail Paket</h5>
        <div id="paket-list">
            <div class="row mb-2">
                <div class="col">
                    <select name="paket[0][id]" class="form-control" required>
                        <option value="">-- Pilih Paket --</option>
                        @foreach($pakets as $paket)
                            <option value="{{ $paket->id }}">{{ $paket->nama_paket }} - Rp {{ number_format($paket->harga,0,',','.') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col">
                    <input type="number" name="paket[0][qty]" class="form-control" placeholder="Qty" min="1" required>
                </div>
                <div class="col">
                    <input type="text" name="paket[0][keterangan]" class="form-control" placeholder="Keterangan">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
