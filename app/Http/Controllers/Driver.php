<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Driver extends Controller
{
    public function driver()
    {
        return view('web_pages/drivers');
    }
    public function driverDetails()
    {
        return view('web_pages/driver-details');
    }
    // public function becomeADriver()
    // {
    //     return view('web_pages/become-a-driver');
    // }
    public function addDriver()
    {
        return view('web_pages/add-driver');
    }
}
