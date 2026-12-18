<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // public function login(Request $request)
    // {
    //     $user = User::where('email', $request->email)->first();

    //     if (! $user || ! Hash::check($request->password, $user->password)) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Invalid login credentials',
    //         ], 401);
    //     }

    //     // Create token
    //     $token = $user->createToken('api_token')->plainTextToken;

    //     return response()->json([
    //         'status' => true,
    //         'token'  => $token,
    //         'user'   => $user,
    //     ]);
    // }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid login credentials',
            ], 401);
        }

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => ucfirst($user->role) . " login successful",
            'token'   => $token,
            'role'    => $user->role,
            'user'    => $user,
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'customer', // default role (optional)
        ]);

        // Create token
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Registration successful',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    public function registerDriver(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'driver',
        ]);

        Driver::create([
            'user_id'    => $user->id,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
        ]);

        $token = $user->createToken('driver_token', ['driver'])->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Driver registered successfully',
            'token'   => $token,
            'role'    => $user->role,
            'user'    => $user,
        ], 201);
    }

    public function getProfile(Request $request)
    {
        return response()->json([
            'status'  => true,
            'message' => 'User profile fetched successfully',
            'data'    => $request->user(),
        ]);
    }

    /**
     * Update User Profile
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'first_name'       => 'sometimes|string|max:255',
            'last_name'        => 'sometimes|string|max:255',
            'office_phone'     => 'sometimes|string|max:20',
            'ext'              => 'sometimes|string|max:10',
            'mobile_phone'     => 'sometimes|string|max:20',
            'business_tax_id'  => 'sometimes|string|max:50',
            'business_address' => 'sometimes|string|max:500',
            'bio'              => 'sometimes|string|max:500',
            'photo'            => 'sometimes|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Handle Image Upload
        if ($request->hasFile('photo')) {
            $fileName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('users'), $fileName);
            $user->photo = $fileName;
        }

        // Update fields
        $user->update($request->only([
            'first_name',
            'last_name',
            'office_phone',
            'ext',
            'mobile_phone',
            'business_tax_id',
            'business_address',
            'bio',
        ]));

        return response()->json([
            'status'  => true,
            'message' => 'Profile updated successfully',
            'data'    => $user,
        ]);
    }

    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6',
        ]);

        $user = $request->user();

        if (! Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Old password is incorrect',
            ], 400);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'Password changed successfully',
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        // 🔐 Delete current access token
        $user->currentAccessToken()->delete();

        // 📲 If driver → clear FCM token + set offline
        if ($user->role === 'driver' && $user->driverProfile) {
            $user->driverProfile->update([
                'fcm_token'     => null,
                'is_online' => 0, // 👈 Driver OFFLINE on logout
                'status'    => 'unavailable',
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Logged out successfully',
        ]);
    }

}
