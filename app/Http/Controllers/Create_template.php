<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Create_template extends Controller
{
    public function create_template()
    {
        return view('web_pages/create-template');
    }
}
