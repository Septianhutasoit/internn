<?php

namespace App\Services;

use App\Models\AppLog;
use Illuminate\Support\Facades\Auth;

class LogService
{
    public static function log($action, $details = null)
    {
        AppLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);
    }
}
