<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceLog extends Model
{
    protected $fillable = ['vehicle_id', 'amount', 'cost', 'date', 'mileage', 'description'];
}
