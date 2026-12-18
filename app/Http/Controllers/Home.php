<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faq;

class Home extends Controller
{
    public function home()
    {
        return view('web_pages/home');
    }

    public function newhome()
    {
         $faqs = Faq::where('status', 'active')
                ->orderBy('id', 'asc')
                ->get();
        return view('web_pages/new-home' ,compact('faqs'));
    }
}
