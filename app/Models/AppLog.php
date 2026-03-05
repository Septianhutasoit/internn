<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppLog extends Model
{
    // Tambahkan baris ini:
    protected $fillable = [
        'user_id',
        'action',
        'details',
        'ip_address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
