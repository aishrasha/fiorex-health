<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Term extends Controller
{
    public function term()
    {
        return view('web_pages/terms');
    }

      public function appterm()
    {
        return view('web_pages/terms-conditions-app');
    }
}
