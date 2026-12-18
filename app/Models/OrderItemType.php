<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemType extends Model
{
    protected $table = 'order_item_types';

    protected $fillable = [
        'name',
    ];
}
