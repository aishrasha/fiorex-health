<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
     protected $fillable = [
        'invoice_number',
        'order_id',
        'customer_name',
        'pickup_address',
        'dropoff_address',
        'parcel_type',
        'delivery_datetime',
        'amount',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public static function generateInvoiceNumber()
    {
        $prefix = "INV-" . date("Y") . "-";
        $last = self::orderBy("id", "desc")->first();
        $number = $last ? intval(substr($last->invoice_number, -3)) + 1 : 1;
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
