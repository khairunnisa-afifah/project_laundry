<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasFactory;

    protected $table = 'tb_outlet'; // arahkan ke tabel yg benar
    protected $fillable = ['nama', 'alamat', 'tlp'];
}
