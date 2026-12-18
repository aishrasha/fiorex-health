<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_name',
        'vehicle_number',
        'vehicle_type',
        'manufacturer',
        'vehicle_model',
        'vehicle_color',
        'year',
        'current_km',
        'notes',
        'assigned_driver_id',
        'vehicle_picture',
        'status',
    ];

    // public function assignedDriver()
    // {
    //     return $this->belongsTo(Driver::class, 'assigned_driver_id');
    // }

    public function assignedDriver()
    {
        return $this->hasOne(Driver::class, 'vehicle_id', 'id');
    }

}
