<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Blogs extends Controller
{
    public function blogs()
    {
        return view('web_pages/blogs');
    }
}
