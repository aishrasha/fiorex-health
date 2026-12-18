<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Subscriptions extends Controller
{
    public function subscription()
    {
        return view('web_pages/subscriptions');
    }
    public function subscriptionEdit()
    {
        return view('web_pages/subscription-edit');
    }
}
