<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestSettlement extends Model
{
    protected $table = 'request';

    protected $fillable = [
        'transaction_id',
        'amount',
        'type',
        'status',
        'requested_at',
        'approved_at',
    ];

    public function transaction()
    {
        return $this->belongsTo(TransactionLog::class, 'transaction_id');
    }
}
