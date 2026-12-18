<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderActivity extends Model
{
     protected $fillable = ['order_id', 'status', 'location', 'notes', 'activity_time'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
