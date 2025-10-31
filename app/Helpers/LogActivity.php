<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;


if (!function_exists('logActivity')) {
    function logActivity($activity, $description = null)
    {
        \App\Models\ActivityLog::create([
            'user_id' => Auth::user()->id, // gunakan id user, bukan username
            'activity' => $activity,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }

}
