<?php

namespace App\Models;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'user_id',
        'driver_code',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'race_ethnicity',
        'primary_phone',
        'email',
        'address_line1',
        'address_line2',

        'zip',
        'country_id',
        'state_id',
        'city_id',
        'vehicle_id',
        'valid_license',
        'license_number',
        'license_state',
        'license_expiration',
        'license_picture',
        'applying_with',
        'has_auto_insurance',
        'auto_policy_insurer',
        'auto_policy_expiration',
        'has_ez_pass',
        'smartphone_type',
        'profile_picture',
        'license_picture',
        'status',
        'fcm_token',
        'is_online',
        'available_status',
        'order_type',
        'salary_type',
        'cod_limit',
        'wallet',
        'cod_collected',
        'monthly_salary',
        'country_code',
    ];

    public function assignedVehicle()
    {
        return $this->hasOne(Vehicle::class, 'assigned_driver_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    protected $casts = [
        'date_of_birth'          => 'date',
        'license_expiration'     => 'date',
        'auto_policy_expiration' => 'date',
        'order_type' => 'array',
    ];

    // App\Models\Driver.php

    public function orders()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
}
