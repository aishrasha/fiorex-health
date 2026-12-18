<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\DB; // ✅ THIS LINE IS MISSING
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
     public function showVerifyPage($id)
    {
        $user = User::where('id', $id)
            ->where('role', 'customer')
            ->firstOrFail();

        // ❌ Already verified
        if ($user->email_verified_at) {
            return redirect('/login')
                ->with('success', 'Account already verified. Please login.');
        }

        // ✅ Generate OTP
        $otp = rand(100000, 999999);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // 📧 Send OTP email
        Mail::raw(
            "Your MEDIGO verification OTP is: {$otp}\n\nThis OTP is valid for 10 minutes.",
            function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('MEDIGO Account Verification OTP');
            }
        );

        return view('auth.verify-otp', compact('user'));
    }

    /* ===========================
       VERIFY OTP
    ============================ */
    public function verifyOtp(Request $request, $id)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('id', $id)
            ->where('role', 'customer')
            ->firstOrFail();

        // ❌ Invalid or expired OTP
        if (
            $user->otp !== $request->otp ||
            Carbon::now()->gt($user->otp_expires_at)
        ) {
            return back()->withErrors([
                'otp' => 'Invalid or expired OTP'
            ]);
        }

        // ✅ Mark email verified
        $user->update([
            'email_verified_at' => now(),
            'otp' => $request->otp,
            'otp_expires_at' => now(),
        ]);

        return redirect('/login')
            ->with('success', 'Your account has been verified successfully. Please login.');
    }

      public function showResetForm(Request $request)
    {
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        // ❌ Already used or invalid
        if (!$record) {
            return view('auth.link-expired', [
                'message' => 'You have already reset your password or link is invalid ❌'
            ]);
        }

        // ⏰ Expiry check (15 min)
        if (\Carbon\Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {

            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();

            return view('auth.link-expired', [
                'message' => 'This reset link has expired ⏰'
            ]);
        }

        // ✅ Valid → show form
        return view('auth.reset-password', [
            'token' => $request->token,
            'email' => $request->email
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$record) {
            return back()->with('error', 'Invalid link');
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('password.success');
    }

}
