<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Fleet extends Controller
{
    public function fleet()
    {
        return view('web_pages/our-fleet');
    }
}
