<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $transaksi->kode_invoice }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h2>Invoice: {{ $transaksi->kode_invoice }}</h2>
    <p><strong>Pelanggan:</strong> {{ $transaksi->member->nama }}</p>
    <p><strong>Outlet:</strong> {{ $transaksi->outlet->nama }}</p>
    <p><strong>Tanggal:</strong> {{ $transaksi->tgl }}</p>
    <p><strong>Batas Waktu:</strong> {{ $transaksi->batas_waktu }}</p>
    <p><strong>Status:</strong> {{ ucfirst($transaksi->status) }}</p>
    <p><strong>Pembayaran:</strong> {{ ucfirst($transaksi->dibayar) }}</p>
    <p><strong>Kasir:</strong> {{ $transaksi->user->nama }}</p>

    <h4>Detail Paket</h4>
    <table>
        <thead>
            <tr>
                <th>Paket</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($transaksi->details as $detail)
                @php
                    $subtotal = $detail->qty * $detail->paket->harga;
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $detail->paket->nama_paket }}</td>
                    <td>{{ $detail->qty }}</td>
                    <td>Rp {{ number_format($detail->paket->harga,0,',','.') }}</td>
                    <td>Rp {{ number_format($subtotal,0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total:</strong> Rp {{ number_format($total,0,',','.') }}</p>
    <p><strong>Diskon:</strong> {{ $transaksi->diskon }}%</p>
    <p><strong>Pajak:</strong> Rp {{ number_format($transaksi->pajak,0,',','.') }}</p>
    <p><strong>Biaya Tambahan:</strong> Rp {{ number_format($transaksi->biaya_tambahan,0,',','.') }}</p>
    <p><strong>Grand Total:</strong> Rp {{ number_format($total - ($total * $transaksi->diskon/100) + $transaksi->pajak + $transaksi->biaya_tambahan,0,',','.') }}</p>
</body>
</html>
