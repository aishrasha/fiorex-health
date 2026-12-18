<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class Login extends Controller
{
    // public function login()
    // {
    //     return view('web_pages/login');
    // }

    public function login()
    {
        // Already logged in
        if (auth()->check()) {

            // Admin
            if (auth()->user()->role === 'customer') {

                return redirect()->route('dashboard');
            }

            // Customer/User
            return redirect()->route('dashboard');
        }

        // Not logged in
        return view('web_pages/login');
    }

    // public function loginSubmit(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (Auth::attempt($request->only('email', 'password'))) {

    //         $user = Auth::user();

    //         // Redirect based on user role
    //         switch ($user->role) {

    //             case 'admin':
    //                 return redirect()->route('dashboard');

    //             case 'customer':
    //                 return redirect()->route('dashboard');

    //             default:
    //                 Auth::logout();
    //                 return back()->withErrors(['error' => 'Unauthorized role.']);
    //         }
    //     }

    //     return back()->withErrors(['error' => 'Invalid Credentials']);
    // }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            // ❌ Block admin login
            if ($user->role === 'admin') {

                Auth::logout();

                return back()->withErrors([
                    'error' => 'Admin login is not allowed.'
                ]);
            }

             if (
            strtolower($user->status ?? '') === 'disabled' ||
            strtolower($user->status ?? '') === 'inactive'
        ) {

            Auth::logout();

            return back()->withErrors([
                'error' => 'Your account has been disabled by management. Please contact support.'
            ])->withInput();
        }


            // ✅ Other roles allowed
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'error' => 'Invalid Credentials'
        ])->withInput();
    }




    // public function adminLogin()
    // {
    //     return view('web_pages/admin-login');
    // }

    public function adminLogin()
    {
        // Already logged in
        if (auth()->check()) {

            // Admin user
            if (auth()->user()->role === 'admin') {

                return redirect()->route('dashboard');
            }

            // Normal customer/user
            return redirect()->route('dashboard');
        }

        // Not logged in
        return view('web_pages.admin-login');
    }

    public function adminLoginSubmit(Request $request)
    {
        // ✅ Validate
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✅ Attempt login
        if (Auth::attempt($request->only('email', 'password'))) {

            $user = Auth::user();

            // 🔥 CHECK ADMIN ROLE
            if ($user->hasRole('Admin')) {

                return redirect()->route('dashboard')
                    ->with('success', 'Welcome Admin!');
            }

            // ❌ NOT ADMIN → logout
            Auth::logout();

            return back()->withErrors([
                'email' => 'Access denied. Only Admin can login here.'
            ]);
        }

        // ❌ INVALID CREDENTIALS
        return back()->withErrors([
            'email' => 'Invalid email or password.'
        ]);
    }
}
