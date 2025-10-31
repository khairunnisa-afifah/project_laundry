<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Outlet;

class PaketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pakets = Paket::with('outlet')->get();
        return view('pakets.index', compact('pakets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $outlets = Outlet::all();
        return view('pakets.create', compact('outlets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'jenis' => 'required|in:Kiloan,Selimut,Bed Cover,Gorden,Karpet',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|numeric',
        ]);

        $paket = Paket::create($request->all());

        logActivity('Tambah Paket', 'Menambahkan paket: ' . $paket->nama_paket);

        return redirect()->route('pakets.index')
                         ->with('success', 'Paket berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Paket $paket)
    {
        $outlets = Outlet::all();
        return view('pakets.edit', compact('paket','outlets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'id_outlet' => 'required|exists:tb_outlet,id',
            'jenis' => 'required|in:Kiloan,Selimut,Bed Cover,Gorden,Karpet',
            'nama_paket' => 'required|string|max:100',
            'harga' => 'required|numeric',
        ]);

        $paket->update($request->all());

        logActivity('Update Paket', 'Mengubah paket: ' . $paket->nama_paket);

        return redirect()->route('pakets.index')
                         ->with('success', 'Paket berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paket $paket)
    {
        $nama = $paket->nama_paket;
         $paket->delete();

         logActivity('Hapus Paket', 'Menghapus paket: ' . $nama);

        return redirect()->route('pakets.index')
                         ->with('success', 'Paket berhasil dihapus');
    }
}
