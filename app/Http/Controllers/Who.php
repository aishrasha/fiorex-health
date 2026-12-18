<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Who extends Controller
{
    public function who()
    {
        return view('web_pages/who-we-serve');
    }
}
