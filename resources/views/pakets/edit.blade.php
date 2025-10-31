@extends('layouts.app')

@section('content')
    <h2>Edit Paket Laundry</h2>

    <form method="POST" action="{{ route('pakets.update', $paket->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Outlet</label>
            <select name="id_outlet" class="form-control" required>
                <option value="">-- Pilih Outlet --</option>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}"
                        {{ $paket->id_outlet == $outlet->id ? 'selected' : '' }}>
                        {{ $outlet->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jenis</label>
            <select name="jenis" class="form-control">
                <option value="">-- Pilih Jenis --</option>
                <option value="kiloan"   {{ $paket->jenis == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                <option value="selimut"  {{ $paket->jenis == 'selimut' ? 'selected' : '' }}>Selimut</option>
                <option value="bedcover" {{ $paket->jenis == 'bedcover' ? 'selected' : '' }}>Bed Cover</option>
                <option value="gorden"   {{ $paket->jenis == 'gorden' ? 'selected' : '' }}>Gorden</option>
                <option value="karpet"   {{ $paket->jenis == 'karpet' ? 'selected' : '' }}>Karpet</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="nama_paket" class="form-label">Nama Paket</label>
            <select name="nama_paket" id="nama_paket" class="form-control" required>
                <option value="">-- Pilih Paket --</option>
                <option value="Cuci Kering"  data-harga="7000"  {{ $paket->nama_paket == 'Cuci Kering' ? 'selected' : '' }}>Cuci Kering</option>
                <option value="Cuci + Setrika" data-harga="10000" {{ $paket->nama_paket == 'Cuci + Setrika' ? 'selected' : '' }}>Cuci + Setrika</option>
                <option value="Setrika Saja" data-harga="5000"  {{ $paket->nama_paket == 'Setrika Saja' ? 'selected' : '' }}>Setrika Saja</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" name="harga" id="harga" class="form-control"
                   value="{{ $paket->harga }}" readonly>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pakets.index') }}" class="btn btn-secondary">Batal</a>
    </form>

    <script>
        const selectPaket = document.getElementById('nama_paket');
        const inputHarga = document.getElementById('harga');

        // isi harga saat halaman dibuka
        let initialHarga = selectPaket.options[selectPaket.selectedIndex]?.getAttribute('data-harga');
        if (initialHarga) inputHarga.value = initialHarga;

        // update harga jika pilihan paket berubah
        selectPaket.addEventListener('change', function() {
            let harga = this.options[this.selectedIndex].getAttribute('data-harga');
            inputHarga.value = harga ?? '';
        });
    </script>
@endsection
