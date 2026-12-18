<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Notification extends Controller
{
    public function notification()
    {
        return view('web_pages/notifications');
    }
}
