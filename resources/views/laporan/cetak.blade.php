<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi</h2>
    <table>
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
            @foreach($transaksis as $transaksi)
                <tr>
                    <td>{{ $transaksi->kode_invoice }}</td>
                    <td>{{ $transaksi->member->nama }}</td>
                    <td>{{ $transaksi->outlet->nama }}</td>
                    <td>{{ $transaksi->tgl }}</td>
                    <td>{{ ucfirst($transaksi->status) }}</td>
                    <td>{{ ucfirst($transaksi->dibayar) }}</td>
                    <td>{{ $transaksi->user->nama }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
