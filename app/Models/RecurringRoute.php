<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurringRoute extends Model
{
    protected $table = 'recurring_routes';

    protected $fillable = [
        'facility_id',
        'pickup_time',
        'days',
        'drop_location',
        'latitude',
        'longitude',
        'temperature_type',
        'sla',
        'next_run_date',
        'status',
    ];

    public function facility()
    {
        return $this->belongsTo(Facilitie::class, 'facility_id');
    }
}
