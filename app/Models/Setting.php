<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [

        'pricing_type',
        'pricing_config',
        'price',
        'commission_percent',
        'driver_percent'

    ];

    protected $casts = [

        'pricing_config'     => 'array',
        'price'             => 'array',
        'commission_percent' => 'decimal:2',
        'driver_percent'     => 'decimal:2',

    ];
}
