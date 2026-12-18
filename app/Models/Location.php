<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations'; // ⭐ FIX

    protected $fillable = [
        'driver_id',
        'latitude',
        'longitude',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
