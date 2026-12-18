<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GetDemo extends Controller
{
    public function demo()
    {
        return view('web_pages/get-a-demo');
    }
}
