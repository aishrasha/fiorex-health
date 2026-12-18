<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTemperature extends Model
{
     protected $table = 'order_temperatures';

    protected $fillable = [
        'temperature_name',
        'min_temperature',
        'max_temperature',
    ];
}
