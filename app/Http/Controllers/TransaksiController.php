<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['member','outlet','user'])->latest()->get();
        return view('transaksis.index', compact('transaksis'));
    }

    public function create()
    {
        $members = Member::all();
        $pakets  = Paket::all();
        $outlets = Outlet::all();
        return view('transaksis.create', compact('members','pakets','outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_member' => 'required',
            'id_outlet' => 'required',
            'paket' => 'required|array',
            'paket.*.id' => 'required',
            'paket.*.qty' => 'required|numeric|min:1',
        ]);

        $invoice = 'INV-' . time();

        $transaksi = Transaksi::create([
            'kode_invoice' => $invoice,
            'id_outlet' => $request->id_outlet,
            'id_member' => $request->id_member,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(3),
            'tgl_bayar' => null,
            'status' => 'baru',
            'dibayar' => 'belum_dibayar',
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
            'id_user' => Auth::user()->id, // ✅ simpan ID user, bukan username   // pakai facade // 🔑 penting: simpan ID user, bukan username
        ]);


        foreach ($request->paket as $p) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_paket' => $p['id'],
                'qty' => $p['qty'],
                'keterangan' => $p['keterangan'] ?? null,
            ]);
        }

        logActivity('Tambah Transaksi', 'Menambahkan transaksi dengan kode: ' . $transaksi->kode_invoice);

        return redirect()->route('transaksis.index')->with('success','Transaksi berhasil ditambahkan');
    }


    public function show($id)
    {
        $transaksi = Transaksi::with(['member', 'outlet', 'user', 'details.paket'])->findOrFail($id);

        return view('transaksis.show', compact('transaksi'));
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksis.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:dibayar,belum_dibayar',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status' => $request->status,
            'dibayar' => $request->dibayar,
            'tgl_bayar' => $request->dibayar == 'dibayar' ? now() : null,
        ]);

        logActivity('Update Transaksi', 'Update transaksi dengan kode: ' . $transaksi->kode_invoice);

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil diupdate');
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with(['member','outlet','user','details.paket'])->findOrFail($id);

        $pdf = Pdf::loadView('transaksis.cetak', compact('transaksi'));

        logActivity('Cetak Invoice', 'Mencetak invoice: ' . $transaksi->kode_invoice);

        return $pdf->download('Invoice-' . $transaksi->kode_invoice . '.pdf');
    }

}
