<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Outlet;

class OutletSeeder extends Seeder
{
    public function run(): void
    {
        Outlet::create([
            'nama' => 'Outlet Pusat',
            'alamat' => 'Jl. Contoh No.1',
            'tlp' => '08123456789',
        ]);
    }
}
