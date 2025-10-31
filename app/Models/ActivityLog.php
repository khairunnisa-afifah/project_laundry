<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity',
        'description',
        'ip_address',
    ];

    public $timestamps = false; //  karena  cuma punya created_at, bukan updated_at

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
