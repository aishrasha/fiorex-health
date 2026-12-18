<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{

    protected $table = 'wallet_transactions';

     protected $fillable = [
        'wallet_id',
        'order_id',
        'amount',
        'type',
        'source',
        'description'
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
