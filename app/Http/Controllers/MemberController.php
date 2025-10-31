<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    //Tampilkan daftar pelanggan
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    //Form tambah pelanggan
    public function create()
    {
        return view('members.create');
    }

    //Simpan pelanggan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'tlp' => 'required|string|max:15',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $member = Member::create($request->all());

        logActivity('Tambah Member', 'Menambahkan pelanggan: ' . $member->nama);

        return redirect()->route('members.index')
                         ->with('success', 'Pelanggan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    //Form edit pelanggan
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    //Update data pelanggan
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tlp' => 'required|string|max:15',
        ]);

        $member->update($request->all());

        logActivity('Update Member', 'Mengubah data pelanggan: ' . $member->nama);

        return redirect()->route('members.index')
                         ->with('success', 'Pelanggan berhasil diperbarui');
    }

    //hapus pelanggan
    public function destroy(Member $member)
    {
        $nama = $member->nama;
        $member->delete();

        logActivity('Hapus Member', 'Menghapus pelanggan: ' . $nama);

        return redirect()->route('members.index')
                         ->with('success', 'Pelanggan berhasil dihapus');
    }
}
