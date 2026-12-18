<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Why extends Controller
{
    public function why()
    {
        return view('web_pages/why-fiorex-health');
    }
}
