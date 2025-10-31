@extends('layouts.app')

@section('content')
    <h2>Tambah Paket Laundry</h2>

    <form method="POST" action="{{ route('pakets.store') }}">
        @csrf
        <div class="mb-3">
            <label>Outlet</label>
            <select name="id_outlet" class="form-control" required>
                <option value="">-- Pilih Outlet --</option>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Jenis</label>
            <select name="jenis" class="form-control">
                <option value="">-- Pilih Jenis --</option>
                <option value="Kiloan">Kiloan</option>
                <option value="Selimut">Selimut</option>
                <option value="Bed Cover">Bed Cover</option>
                <option value="Gorden">Gorden</option>
                <option value="Karpet">Karpet</option>
            </select>
        </div>
        <div class="mb-3">
        <label for="nama_paket" class="form-label">Nama Paket</label>
            <select name="nama_paket" id="nama_paket" class="form-control" required>
                <option value="">-- Pilih Paket --</option>
                <option value="Cuci Kering" data-harga="7000">Cuci Kering</option>
                <option value="Cuci + Setrika" data-harga="10000">Cuci + Setrika</option>
                <option value="Setrika Saja" data-harga="5000">Setrika Saja</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control" readonly>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pakets.index') }}" class="btn btn-secondary">Batal</a>
    </form>
    <script>
        document.getElementById('nama_paket').addEventListener('change', function() {
            let harga = this.options[this.selectedIndex].getAttribute('data-harga');
            document.getElementById('harga').value = harga ?? '';
        });
    </script>
@endsection
