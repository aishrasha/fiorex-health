<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $table = 'alerts';

    protected $fillable = ['order_id', 'user_id', 'type', 'title', 'message', 'is_read']; //	user_id	type	title	message	is_read'	];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
