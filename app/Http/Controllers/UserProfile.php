<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Country;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;


class UserProfile extends Controller
{
    public function userprofile()
    {
        $countries = Country::select('id', 'name', 'code','mobile_length')
            ->orderBy('name', 'ASC')
            ->get();
        $profile = User::find(auth()->user()->id);
        return view('web_pages/my-profile', compact('countries','profile'));
    }

    public function updateProfile(Request $request)
    {
        Log::info($request->all());
        $user = auth()->user();

        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'photo'      => 'nullable|image',
        ]);

        // Image Upload
        if ($request->hasFile('photo')) {
            $imageName = time() . '.' . $request->photo->getClientOriginalExtension();
            $request->photo->storeAs('profile', $imageName, 'public');

            // Optional: delete old image if exists
            if ($user->photo && Storage::disk('public')->exists('profile/' . $user->photo)) {
                Storage::disk('public')->delete('profile/' . $user->photo);
            }

            $user->photo = $imageName;
        }

        // Update Fields
        $user->first_name       = $request->first_name;
        $user->last_name        = $request->last_name;
        $user->email            = $request->email; // <-- Added email update
        // $user->office_phone     = $request->office_phone;
        // $user->ext              = $request->ext;
        $user->mobile_phone     = $request->mobile_phone;
        // $user->business_tax_id  = $request->business_tax_id;
        $user->business_address = $request->business_address;
        $user->bio              = $request->bio;

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $request->validate(
            [
                'current_password'          => 'required',
                'new_password'             => 'required|string|min:8|max:15|confirmed',
            ],
            [
                'current_password.required' => 'Current password is required.',

                'new_password.required' => 'New password is required.',
                'new_password.min'      => 'New password must be at least 8 characters.',
                'new_password.max'      => 'New password must not exceed 15 characters.',
                'new_password.confirmed' => 'Confirm password does not match.',
            ]
        );

        $user = auth()->user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.'
            ])->withInput();
        }

        // Prevent same password reuse
        if (Hash::check($request->new_password, $user->password)) {
            return back()->withErrors([
                'new_password' => 'New password cannot be same as current password.'
            ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
