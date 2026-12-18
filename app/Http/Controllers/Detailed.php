<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Detailed extends Controller
{
    public function detailed()
    {
        return view('web_pages/blog-detail');
    }
}
