<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlet;

class OutletController extends Controller
{
    //List outlet
    public function index()
    {
        $outlets = Outlet::all();
        return view('outlets.index', compact('outlets'));
    }

    //form tambah
    public function create()
    {
        return view('outlets.create');
    }

    //simpan outlet baru
    public function store(Request $request)
    {
         $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
        ]);

        $outlet = Outlet::create($request->all());

        logActivity('Tambah Outlet', 'Menambahkan outlet: ' . $outlet->nama);

        return redirect()->route('outlets.index')
                         ->with('success', 'Outlet berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    //form edit
    public function edit(Outlet $outlet)
    {
        return view('outlets.edit', compact('outlet'));
    }

    //update outlet
    public function update(Request $request, Outlet $outlet)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
        ]);

        $outlet->update($request->all());

        logActivity('Update Outlet', 'Mengubah outlet: ' . $outlet->nama);

        return redirect()->route('outlets.index')
                         ->with('success', 'Outlet berhasil diperbarui');
    }

    //hapus outlet
    public function destroy(Outlet $outlet)
    {
        $nama = $outlet->nama;
        $outlet->delete();

        logActivity('Hapus Outlet', 'Menghapus outlet: ' . $nama);

        return redirect()->route('outlets.index')
                         ->with('success', 'Outlet berhasil dihapus');
    }
}
