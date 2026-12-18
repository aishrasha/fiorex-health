<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Http;


class ContactController extends Controller
{
    public function contact()
    {
        return view('web_pages.contact');
    }

    public function store(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'first_name'  => 'required|string|max:100|regex:/^[^<>]*$/',
            'last_name'   => 'required|string|max:100|regex:/^[^<>]*$/',
            'email'       => 'required|email|max:150',
            'phone'       => 'nullable|string|max:20|regex:/^[^<>]*$/',
            'message'     => 'required|string|max:1000|regex:/^[^<>]*$/',
            'agree_terms' => 'required',
            'g-recaptcha-response' => 'required'
        ]);

        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        if (! $response->json('success')) {
            return back()
                ->withErrors(['g-recaptcha-response' => 'Captcha verification failed.'])
                ->withInput();
        }


        // ✅ Save to database
        Contact::create([
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'message'     => $request->message,
            'agree_terms' => true
        ]);

        // ✅ Redirect back with success message
        return redirect()->back()->with('success', 'Your request has been submitted successfully!');
    }
}
