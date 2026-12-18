<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Team extends Controller
{
    public function team()
    {
        return view('web_pages/our-team');
    }
}
