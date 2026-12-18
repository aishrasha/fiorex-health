<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Platform extends Controller
{
    public function platform()
    {
        return view('web_pages/our-platform');
    }

     public function medical_courier_services()
    {
        return view('web_pages/medical-courier-services');
    }

    
}
