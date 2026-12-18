<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
      protected $table = 'contacts';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
        'agree_terms',
    ];

    protected $casts = [
    'agree_terms' => 'boolean',
];
}
