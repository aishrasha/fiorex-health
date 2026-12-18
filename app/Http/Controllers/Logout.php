<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Logout extends Controller
{
    // public function logout()
    // {
    //     return view('web_pages/home');
    // }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // return redirect('/login'); // redirect after logout
        return redirect()->route('login')
            ->with('success', 'User logout successfully');
    }

    public function adminlogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // return redirect('/admin/login'); // redirect after logout
        return redirect('/admin/login')
            ->with('success', 'Admin logout successfully');
    }
}
