<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
     protected $fillable = [
        'user_id',
        'order_id',
        'amount',
        'earning',
        'transaction_type',
        'description',
        'driver_id',
        'type',
        'status',
    ];

     public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }


      public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }


     public function getStatusTextAttribute()
    {
        return match ($this->status) {
            0 => 'Initial',
            1 => 'Approved',
            2 => 'Rejected',
            3 => 'Requested',
            default => 'Unknown',
        };
    }
}
