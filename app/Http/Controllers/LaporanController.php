<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['member', 'outlet', 'user']);

        // filter tanggal jika dipilih
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->latest()->get();

        logActivity('Lihat Laporan', 'User melihat laporan transaksi');

        return view('laporan.index', compact('transaksis'));
    }

    public function cetakPdf(Request $request)
    {
        $query = Transaksi::with(['member', 'outlet', 'user']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->latest()->get();

        $pdf = Pdf::loadView('laporan.cetak', compact('transaksis'));

        logActivity('Cetak Laporan', 'User mencetak laporan transaksi ke PDF');

        return $pdf->download('laporan-transaksi.pdf');
    }
}
