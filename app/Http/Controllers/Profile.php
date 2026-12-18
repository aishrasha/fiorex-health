<?php
namespace App\Http\Controllers;
use App\Models\Country;

use Illuminate\Http\Request;

class Profile extends Controller
{
    public function profile()
    {
        $countries = Country::all();
        return view('web_pages/complete-profile',compact('countries'));
    }

    

}
