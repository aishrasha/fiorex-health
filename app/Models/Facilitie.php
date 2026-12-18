<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facilitie extends Model
{
    protected $fillable = [
        'name',
        'address',
        'departments',
        'temp_requirement',
        'service_type',
        'type',
        'latitude',
        'longitude'
    ];


  public function users()
{
    return $this->hasMany(User::class, 'facility_id');
}
}
