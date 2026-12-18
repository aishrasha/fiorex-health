<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Analytics extends Controller
{
    public function analytics()
    {
        return view('web_pages/analytics');
    }
}
