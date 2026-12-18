<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Privacy extends Controller
{
    public function privacy()
    {
        return view('web_pages/privacy-policy');
    }

    public function appprivacy()
    {
        return view('web_pages/app-privacy-policy');
    }
}
