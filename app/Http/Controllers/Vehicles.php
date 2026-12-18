<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Vehicles extends Controller
{
    public function vehicles()
    {
        return view('web_pages/vehicles');
    }
  
   
}
