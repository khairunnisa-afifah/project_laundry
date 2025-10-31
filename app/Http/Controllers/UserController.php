<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Tampilkan semua pengguna
    public function index()
    {
        $users = User::with('outlet')->get();
        return view('users.index', compact('users'));
    }

    // Form tambah pengguna
    public function create()
    {
        $outlets = Outlet::all();
        return view('users.create', compact('outlets'));
    }

    // Simpan pengguna baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:tb_user,username',
            'password' => 'required|string|min:3',
            'role' => 'required|in:admin,kasir,owner',
            'id_outlet' => 'required|exists:tb_outlet,id',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'id_outlet' => $request->id_outlet,
        ]);

        logActivity('Tambah User', 'Menambahkan user: ' . $user->nama);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan');
    }

    // Form edit pengguna
    public function edit(User $user)
    {
        $outlets = Outlet::all();
        return view('users.edit', compact('user','outlets'));
    }

    // Update pengguna
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:tb_user,username,'.$user->id,
            'role' => 'required|in:admin,kasir,owner',
            'id_outlet' => 'required|exists:tb_outlet,id',
        ]);

        $data = $request->only(['nama','username','role','id_outlet']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        logActivity('Update User', 'Mengubah data user: ' . $user->nama);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui');
    }

    // Hapus pengguna
    public function destroy(User $user)
    {
        $nama = $user->nama;
        $user->delete();

        logActivity('Hapus User', 'Menghapus user: ' . $nama);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus');
    }
}
