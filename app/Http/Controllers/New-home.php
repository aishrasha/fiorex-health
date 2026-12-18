<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewHome extends Controller
{
    public function newhome()
    {
        return view('web_pages/new-home');
    }
}