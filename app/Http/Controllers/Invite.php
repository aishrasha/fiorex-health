<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Invite extends Controller
{
    public function invite()
    {
        return view('web_pages/invite');
    }
}
