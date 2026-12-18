<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Medical extends Controller
{
    public function medical()
    {
        return view('web_pages/medical-courier');
    }
}
