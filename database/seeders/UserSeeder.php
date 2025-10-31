<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Utama',
            'username' => 'admin',
            'password' => Hash::make('123'),
            'role' => 'admin',
            'id_outlet' => 1, // sesuaikan dengan outlet yg ada
        ]);

        User::create([
            'nama' => 'Kasir Satu',
            'username' => 'kasir',
            'password' => Hash::make('123'),
            'role' => 'kasir',
            'id_outlet' => 1,
        ]);

        User::create([
            'nama' => 'Owner Laundry',
            'username' => 'owner',
            'password' => Hash::make('123'),
            'role' => 'owner',
            'id_outlet' => 1,
        ]);
    }
}
