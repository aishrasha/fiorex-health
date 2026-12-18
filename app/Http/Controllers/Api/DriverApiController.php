<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use App\Models\OrderActivity;
use App\Models\User;
use App\Models\Config;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\RequestSettlement;
use App\Models\TransactionLog;
use Illuminate\Support\Str;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Mail;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Validator;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class DriverApiController extends Controller
{
    /**
     * Get all drivers
     */
    public function index()
    {
        return response()->json(Driver::with(['vehicle', 'orders'])->get());
    }

    /**
     * Store new driver
     */

    public function store(Request $request)
    {

        // ⭐ COMPREHENSIVE VALIDATION
        $validated = $request->validate([
            // ========== GENERAL INFORMATION ==========
            'first_name'             => 'required|string|min:2|max:50|regex:/^[a-zA-Z\s\-\.\']+$/',
            'last_name'              => 'required|string|min:2|max:50|regex:/^[a-zA-Z\s\-\.\']+$/',
            'date_of_birth'          => 'required|date|before_or_equal:' . \Carbon\Carbon::now()->subYears(18)->format('Y-m-d'),
            'gender'                 => 'required|string|in:Male,Female,Non-binary,Prefer not to say',
            'primary_phone'          => 'required|string|regex:/^\d{10}$/', // US phone format
            'email'                  => 'required|email:rfc,dns|unique:drivers,email|unique:users,email',
            'race_ethnicity'         => 'nullable|string',

            // ========== ADDRESS INFORMATION ==========
            'address_line1'          => 'required|string|min:5|max:100',
            'address_line2'          => 'nullable|string|max:100',
            'city'                   => 'required|string|min:2|max:50|regex:/^[a-zA-Z\s\-\.]+$/',
            'state'                  => 'required|string|in:New York,New Jersey,Connecticut,Pennsylvania,Massachusetts',
            'zip'                    => 'required|string|regex:/^\d{5}(-\d{4})?$/',

            // ========== LICENSE INFORMATION ==========
            'valid_license'          => 'required|string|in:yes,no',
            'license_number'         => 'required_if:valid_license,yes|string|regex:/^[A-Z0-9]{5,20}$/',
            'license_state'          => 'required_if:valid_license,yes|string|in:New York,New Jersey,Pennsylvania',
            'license_expiration'     => 'required_if:valid_license,yes|date|after:' . \Carbon\Carbon::now()->format('Y-m-d'),
            'license_picture'        => 'required_if:valid_license,yes|image|mimes:jpeg,png,jpg|max:2048',

            // ========== INSURANCE INFORMATION ==========
            'applying_with'          => 'required|string|in:ssn,ein',
            'has_auto_insurance'     => 'required|string|in:yes,no',
            'auto_policy_insurer'    => 'required_if:has_auto_insurance,yes|string|min:2|max:100',
            'auto_policy_expiration' => 'required_if:has_auto_insurance,yes|date|after:' . \Carbon\Carbon::now()->format('Y-m-d'),

            // ========== ADDITIONAL INFO ==========
            'has_ez_pass'            => 'required|string|in:yes,no',
            'smartphone_type'        => 'required|string|in:Android,iPhone,Other',
            'vehicle_id'             => 'nullable|exists:vehicles,id',
            'profile_picture'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            // Custom error messages
            'first_name.regex' => 'First name can only contain letters, spaces, hyphens, dots, and apostrophes.',
            'last_name.regex' => 'Last name can only contain letters, spaces, hyphens, dots, and apostrophes.',
            'date_of_birth.before_or_equal' => 'Driver must be at least 18 years old.',
            'primary_phone.regex' => 'Primary phone must be a valid 10-digit US phone number.',
            'email.email' => 'Email must be a valid email address.',
            'email.unique' => 'This email is already registered.',
            'zip.regex' => 'ZIP code must be in format 12345 or 12345-6789.',
            'license_number.regex' => 'License number must be 5-20 alphanumeric characters.',
            'license_expiration.after' => 'License must not be expired.',
            'auto_policy_expiration.after' => 'Auto insurance policy must not be expired.',
            'city.regex' => 'City name can only contain letters, spaces, hyphens, and dots.',
        ]);

        // ⭐ CREATE USER FOR LOGIN
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => bcrypt('123456'), // default password (you can change)
            'role'       => 'driver',         // assign role
        ]);

        // ⭐ FILE UPLOADS
        $profileFile = $request->hasFile('profile_picture')
            ? $request->file('profile_picture')->store('drivers', 'public')
            : null;

        $licenseFile = $request->hasFile('license_picture')
            ? $request->file('license_picture')->store('licenses', 'public')
            : null;

        // ⭐ CREATE DRIVER WITH USER ID
        $driver = Driver::create([
            'user_id'                => $user->id,
            'first_name'             => $request->first_name,
            'last_name'              => $request->last_name,
            'date_of_birth'          => $request->date_of_birth,
            'gender'                 => $request->gender,
            'primary_phone'          => $request->primary_phone,
            'email'                  => $request->email,
            'vehicle_id'             => $request->vehicle_id,
            'race_ethnicity'         => $request->race_ethnicity,
            'address_line1'          => $request->address_line1,
            'address_line2'          => $request->address_line2,
            'city'                   => $request->city,
            'state'                  => $request->state,
            'zip'                    => $request->zip,
            'valid_license'          => $request->valid_license,
            'license_number'         => $request->license_number,
            'license_state'          => $request->license_state,
            'license_expiration'     => $request->license_expiration,
            'profile_picture'        => $profileFile,
            'license_picture'        => $licenseFile,
            'applying_with'          => $request->applying_with,
            'has_auto_insurance'     => $request->has_auto_insurance,
            'auto_policy_insurer'    => $request->auto_policy_insurer,
            'auto_policy_expiration' => $request->auto_policy_expiration,
            'has_ez_pass'            => $request->has_ez_pass,
            'smartphone_type'        => $request->smartphone_type,
        ]);

        return response()->json([
            'message' => 'Driver & User created successfully!',
            'user'    => $user,
            'driver'  => $driver,
        ], 201);
    }

    /**
     * show one driver
     */
    public function show($id)
    {

        $driver = Driver::with(['vehicle', 'orders'])->find($id);

        return $driver
            ? response()->json($driver)
            : response()->json(['error' => 'Driver not found'], 404);
    }


    public function update(Request $request, $id)
    {
        $driver = Driver::with('user')->find($id);

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver not found',
            ], 404);
        }

        // ⭐ VALIDATION
        $request->validate([
            'first_name'             => 'sometimes|string',
            'last_name'              => 'sometimes|string',
            'date_of_birth'          => 'sometimes|date',
            'gender'                 => 'sometimes|string',
            'primary_phone'          => 'sometimes|string',

            'email'                  => 'sometimes|email|unique:drivers,email,' . $driver->id
                . '|unique:users,email,' . $driver->user_id,

            'vehicle_id'             => 'sometimes|exists:vehicles,id',
            'race_ethnicity'         => 'sometimes|string',
            'address_line1'          => 'sometimes|string',
            'address_line2'          => 'sometimes|string',
            'city'                   => 'sometimes|string',
            'state'                  => 'sometimes|string',
            'zip'                    => 'sometimes|string',
            'valid_license'          => 'sometimes|string',
            'license_number'         => 'sometimes|string',
            'license_state'          => 'sometimes|string',
            'license_expiration'     => 'sometimes|date',
            'applying_with'          => 'sometimes|string',
            'has_auto_insurance'     => 'sometimes|string',
            'auto_policy_insurer'    => 'sometimes|string',
            'auto_policy_expiration' => 'sometimes|date',
            'has_ez_pass'            => 'sometimes|string',
            'smartphone_type'        => 'sometimes|string',

            'profile_picture'        => 'sometimes|image|max:2048',
            'license_picture'        => 'sometimes|image|max:2048',
        ]);

        // ⭐ UPDATE DRIVER FIELDS
        $driver->update($request->except(['profile_picture', 'license_picture', 'email']));

        // ⭐ UPDATE USER TABLE ALSO
        if ($request->hasAny(['first_name', 'last_name', 'email'])) {
            $driver->user->update(
                $request->only(['first_name', 'last_name', 'email'])
            );
        }

        // ⭐ FILE UPLOADS
        if ($request->hasFile('profile_picture')) {
            if ($driver->profile_picture) {
                Storage::disk('public')->delete($driver->profile_picture);
            }
            $driver->profile_picture = $request->file('profile_picture')
                ->store('drivers', 'public');
        }

        if ($request->hasFile('license_picture')) {
            if ($driver->license_picture) {
                Storage::disk('public')->delete($driver->license_picture);
            }
            $driver->license_picture = $request->file('license_picture')
                ->store('licenses', 'public');
        }

        $driver->save();

        // ⭐ REFRESH DATA
        $driver->refresh()->load('user');

        // ⭐ EXACT SAME RESPONSE AS GET PROFILE
        return response()->json([
            'status'  => true,
            'message' => 'Driver profile updated successfully',
            'data'    => [
                'id'                     => $driver->id,
                'first_name'             => $driver->user->first_name,
                'last_name'              => $driver->user->last_name,
                'email'                  => $driver->user->email,
                'fcm_token'              => $driver->fcm_token,
                'vehicle_id'             => $driver->vehicle_id,
                'date_of_birth'          => optional($driver->date_of_birth)->toDateString(),
                'profile_picture'        => $driver->profile_picture,
                'license_picture'        => $driver->license_picture,
                'gender'                 => $driver->gender,
                'race_ethnicity'         => $driver->race_ethnicity,
                'primary_phone'          => $driver->primary_phone,
                'address_line1'          => $driver->address_line1,
                'address_line2'          => $driver->address_line2,
                'city'                   => $driver->city,
                'state'                  => $driver->state,
                'zip'                    => $driver->zip,
                'valid_license'          => $driver->valid_license,
                'license_number'         => $driver->license_number,
                'license_state'          => $driver->license_state,
                'license_expiration'     => optional($driver->license_expiration)->toDateString(),
                'license_image'          => null,
                'applying_with'          => $driver->applying_with,
                'has_auto_insurance'     => $driver->has_auto_insurance,
                'auto_policy_insurer'    => $driver->auto_policy_insurer,
                'auto_policy_expiration' => optional($driver->auto_policy_expiration)->toDateString(),
                'has_ez_pass'            => $driver->has_ez_pass,
                'smartphone_type'        => $driver->smartphone_type,
                'status'                 => $driver->status,
            ],
        ]);
    }

    /**
     * delete
     */
    public function destroy(Request $request)
    {

        $id = auth()->user()->id;

        $driver = Driver::where('user_id', $id)->first();

        if (! $driver) {
            return response()->json(['error' => 'Driver not found'], 404);
        }

        if ($driver->profile_picture) {
            Storage::disk('public')->delete($driver->profile_picture);
        }
        if ($driver->license_picture) {
            Storage::disk('public')->delete($driver->license_picture);
        }

        $driver->delete();

        return response()->json(['message' => 'Driver deleted successfully.']);
    }

    /**
     * Assign order to driver
     */
    // public function assignOrder(Request $request, $id)
    // {

    //     $request->validate([
    //         'order_id' => 'required|exists:orders,id',
    //     ]);

    //     $driver = Driver::find($id);
    //     if (! $driver) {
    //         return response()->json(['error' => 'Driver not found'], 404);
    //     }

    //     $order = Order::find($request->order_id);

    //     $order->update([
    //         'driver_id' => $driver->id,
    //         'status'    => 'Driver Assigned',
    //     ]);

    //     OrderActivity::create([
    //         'order_id' => $order->id,
    //         'status'   => 'Driver Assigned',
    //         'notes'    => "Assigned API to {$driver->first_name}",
    //         'activity_time' => now(),
    //     ]);

    //     return response()->json(['message' => 'Order assigned to driver']);
    // }

    // public function assignOrder(Request $request, $id)
    // {
    //     $request->validate([
    //         'order_id' => 'required|exists:orders,id',
    //         'notes'    => 'nullable|string',
    //     ]);

    //     $driver = Driver::find($id);

    //     if (! $driver) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Driver not found',
    //         ], 404);
    //     }

    //     $order = Order::find($request->order_id);

    //     $order->driver_id = $driver->id;
    //     $order->status    = 'Driver Assigned';
    //     $order->notes     = $request->notes;
    //     $order->save();

    //     OrderActivity::create([
    //         'order_id' => $order->id,
    //         'status'   => 'Driver Assigned',
    //         'notes'    => "Assigned via API to {$driver->first_name}",
    //         'activity_time' => now(),
    //     ]);

    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Order assigned to driver successfully',
    //         'data'    => $order,
    //     ]);
    // }

    public function assignOrder(Request $request, $id)
    {
        // Validate request
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        // Check driver exists
        $driver = Driver::find($id);
        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver not found',
            ], 404);
        }

        // Fetch and update order
        $order = Order::findOrFail($request->order_id);
        $order->update([
            'driver_id' => $driver->id,
            'status'    => 'Driver Assigned',
        ]);

        // Create timeline activity
        OrderActivity::create([
            'order_id' => $order->id,
            'status'   => 'Driver Assigned',
            'notes'    => "Order assigned to {$driver->first_name} {$driver->last_name}",
            'activity_time' => now(),
        ]);

        // ========== SEND FCM NOTIFICATION ==========
        $fcm = app(\App\Services\FcmService::class);

        $response = null;
        if ($driver->fcm_token) {
            $response = $fcm->sendToToken(
                $driver->fcm_token,
                'New Order Assigned',
                "Order #" . ($order->order_number ?? $order->id) . " has been assigned to you.",
                [
                    'type'     => 'order_assigned',
                    'order_id' => $order->id,
                ]
            );
        }

        // Response
        return response()->json([
            'status'       => true,
            'message'      => 'Order assigned successfully and notification sent',
            'fcm_sent'     => $response ? true : false,
            'fcm_response' => $response,
            'data'         => [
                'order_id'     => $order->id,
                'driver_id'    => $driver->id,
                'order_status' => $order->status,
            ],
        ]);
    }

    //fiorex
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email'     => 'required|email',
    //         'password'  => 'required',
    //         'fcm_token' => 'nullable|string',
    //     ]);

    //     $user = User::where('email', $request->email)
    //         ->where('role', 'driver')
    //         ->first();

    //     if (! $user || ! Hash::check($request->password, $user->password)) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Invalid login credentials',
    //         ], 401);
    //     }

    //     $driver = Driver::where('user_id', $user->id)->first();
    //     if (! $driver) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Driver record not found!',
    //         ], 400);
    //     }

    //     $driver->status = 'available';

    //     if ($request->fcm_token) {
    //         $driver->fcm_token = $request->fcm_token;
    //     }

    //     $driver->save();

    //     // Generate token
    //     $token = $user->createToken('driver_api_token')->plainTextToken;

    //     // Format driver data directly in "data"
    //     $driverResponse = [
    //         'id'                     => $user->id,
    //         'first_name'             => $user->first_name,
    //         'last_name'              => $user->last_name,
    //         'email'                  => $user->email,
    //         'token'                  => $token,
    //         'fcm_token'              => $driver->fcm_token,

    //         // Driver fields start here
    //         'vehicle_id'             => $driver->vehicle_id,
    //         'date_of_birth'          => $driver->date_of_birth ? $driver->date_of_birth->format('Y-m-d') : null,
    //         'profile_picture'        => $driver->profile_picture,
    //         'license_picture'        => $driver->license_picture,
    //         // 'address'                => $driver->address,
    //         'gender'                 => $driver->gender,
    //         'race_ethnicity'         => $driver->race_ethnicity,
    //         'primary_phone'          => $driver->primary_phone,
    //         'address_line1'          => $driver->address_line1,
    //         'address_line2'          => $driver->address_line2,
    //         'city'                   => $driver->city,
    //         'state'                  => $driver->state,
    //         'zip'                    => $driver->zip,
    //         'valid_license'          => $driver->valid_license,
    //         'license_number'         => $driver->license_number,
    //         'license_state'          => $driver->license_state,
    //         'license_expiration'     => $driver->license_expiration ? $driver->license_expiration->format('Y-m-d') : null,
    //         'license_image'          => $driver->license_image,
    //         'applying_with'          => $driver->applying_with,
    //         'has_auto_insurance'     => $driver->has_auto_insurance,
    //         'auto_policy_insurer'    => $driver->auto_policy_insurer,
    //         'auto_policy_expiration' => $driver->auto_policy_expiration ? $driver->auto_policy_expiration->format('Y-m-d') : null,
    //         'has_ez_pass'            => $driver->has_ez_pass,
    //         'smartphone_type'        => $driver->smartphone_type,
    //         'status'                 => $driver->status,
    //         'online_status'          => $driver->is_online,
    //     ];

    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Driver login successful',
    //         'data'    => $driverResponse,
    //     ]);
    // }


    // public function login(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [

    //         'email'     => 'required|email',
    //         'password'  => 'required|min:8',
    //         'fcm_token' => 'nullable|string',

    //     ], [

    //         'email.required'    => 'Email is required',
    //         'email.email'       => 'Enter valid email address',
    //         'password.required' => 'Password field is required',
    //         'password.min'      => 'Password must be at least 8 characters long',

    //     ]);

    //     if ($validator->fails()) {

    //         return response()->json([
    //             'status' => false,
    //             'message' => $validator->errors()->first(),
    //             'data' => (object)[]
    //         ], 400);
    //     }

    //     // =========================
    //     // ✅ FIND DRIVER USER
    //     // =========================
    //     $user = User::where('role', 'driver')
    //         ->where('email', $request->email)
    //         ->first();

    //     if (!$user) {

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Driver with this email does not exist',
    //             'data' => (object)[]
    //         ], 400);
    //     }

    //     // =========================
    //     // ❌ PASSWORD CHECK
    //     // =========================
    //     if (!Hash::check($request->password, $user->password)) {

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Incorrect password',
    //             'data' => (object)[]
    //         ], 400);
    //     }

    //     // =========================
    //     // ✅ DRIVER PROFILE
    //     // =========================
    //     $driver = Driver::where('user_id', $user->id)->first();

    //     if (!$driver) {

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Driver profile not found',
    //             'data' => (object)[]
    //         ], 400);
    //     }

    //     // =========================
    //     // ✅ UPDATE FCM TOKEN
    //     // =========================
    //     if ($request->fcm_token) {

    //         $driver->update([
    //             'fcm_token' => $request->fcm_token
    //         ]);
    //     }

    //     // =========================
    //     // ✅ TOKEN CREATE
    //     // =========================
    //     $token = $user->createToken('driver_api_token')->plainTextToken;

    //     // =========================
    //     // ✅ SAME RESPONSE FORMAT
    //     // =========================
    //     return response()->json([

    //         'status' => true,
    //         'message' => 'Driver login successful',

    //         'data' => [

    //             'id' => $driver->id,
    //             'first_name' => $user->first_name,
    //             'last_name' => $user->last_name,
    //             'email' => $user->email,

    //             'country_code' => ltrim($driver->country_code, '+'),
    //             'phone' => $driver->primary_phone,

    //             'token' => $token,
    //             'fcm_token' => $driver->fcm_token,
    //             'salary_type' => $driver->salary_type,
    //             'vehicle_id' => $driver->vehicle_id,
    //             'profile_picture' => $driver->profile_picture,
    //             'license_picture' => $driver->license_picture,
    //             'city' => $driver->city,
    //             'state' => $driver->state,
    //             'zip' => $driver->zip,
    //             'valid_license' => $driver->valid_license,
    //             'license_number' => $driver->license_number,

    //             'license_expiration' =>
    //             $driver->license_expiration
    //                 ? $driver->license_expiration->format('Y-m-d')
    //                 : null,

    //             'license_image' => $driver->license_image,
    //             'status' => $driver->status,
    //             'is_online' => $driver->is_online,
    //             'available_status' => $driver->available_status,

    //         ]

    //     ]);
    // }

    public function login(Request $request)
    {
        // =========================
        // ✅ VALIDATION
        // =========================
        $validator = Validator::make($request->all(), [
            'phone'        => 'required|numeric|min:12',
            'country_code' => 'required|numeric',
            'password'     => 'required|min:8',
            'fcm_token'    => 'nullable|string',
        ], [
            'phone.required'        => 'Phone is required',
            'phone.numeric'         => 'Phone must contain only numbers',
            'country_code.required' => 'Country code is required',
            'password.required'     => 'Password field is required',
            'password.min'          => 'Password must be at least 8 characters long',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'data'   => (object)[],
            ], 400);
        }

        // =========================
        // ✅ GET INPUTS (FIXED)
        // =========================
        $phone = $request->phone;
        $countryCode = $request->country_code; // normalize +91 → 91

        // =========================
        // ✅ FIND USER + DRIVER
        // =========================
        $user = User::where('role', 'driver')
            ->where(function ($q) use ($phone, $countryCode, $request) {

                $q->where('email', $request->phone)

                    ->orWhereHas('driverProfile', function ($q2) use ($phone, $countryCode) {
                        $q2->where('primary_phone', $phone)
                            ->whereIn('country_code', [
                                $countryCode,
                                '+' . $countryCode
                            ]);
                    });
            })
            ->first();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'Driver with this phone does not exist',
                'data'   => (object)[],
            ], 400);
        }

        // =========================
        // ❌ WRONG PASSWORD
        // =========================
        if (! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Incorrect password',
                'data'   => (object)[],
            ], 400);
        }

        // =========================
        // ✅ GET DRIVER DETAILS
        // =========================
        $driver = Driver::where('user_id', $user->id)->first();

        if (! $driver) {
            return response()->json([
                'status' => false,
                'message' => 'Driver record not found',
                'data'   => (object)[],
            ], 400);
        }

        // =========================
        // ✅ UPDATE FCM TOKEN
        // =========================
        if ($request->fcm_token) {
            $driver->update([
                'fcm_token' => $request->fcm_token,
            ]);
        }

        // =========================
        // ✅ CREATE TOKEN
        // =========================
        $token = $user->createToken('driver_api_token')->plainTextToken;

        // =========================
        // ✅ SUCCESS RESPONSE
        // =========================
        return response()->json([
            'status'  => true,
            'message' => 'Driver login successful',
            'data'    => [
                'id' => $driver->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,

                // ✅ COUNTRY CODE + PHONE
                'country_code' => ltrim($driver->country_code, '+'),
                'phone' => $driver->primary_phone,

                'token' => $token,
                'fcm_token' => $driver->fcm_token,
                'salary_type' => $driver->salary_type,
                'vehicle_id' => $driver->vehicle_id,
                'profile_picture' => $driver->profile_picture,
                'license_picture' => $driver->license_picture,
                'city' => $driver->city,
                'state' => $driver->state,
                'zip' => $driver->zip,
                'valid_license' => $driver->valid_license,
                'license_number' => $driver->license_number,
                'license_expiration' => $driver->license_expiration
                    ? $driver->license_expiration->format('Y-m-d') : null,
                'license_image' => $driver->license_image,
                'status' => $driver->status,
                'is_online' => $driver->is_online,
                'available_status' => $driver->available_status,
            ],
        ]);
    }



    public function getProfile(Request $request)
    {
        $user = $request->user(); // Authenticated user

        if (! $user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthorized',
                'data'    => [],
            ], 400);
        }

        $driver = $user->driverProfile;

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver profile not found',
                'data'    => [],
            ], 400);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Driver login successful',
            'data'    => [
                'id'                     => $driver->id,
                'first_name'             => $driver->first_name,
                'last_name'              => $driver->last_name,
                'email'                  => $user->email,
                'fcm_token'              => $driver->fcm_token,
                'vehicle_id'             => $driver->vehicle_id,
                // 'date_of_birth'          => $driver->date_of_birth ? $driver->date_of_birth->format('Y-m-d') : null,
                'profile_picture'        => $driver->profile_picture,
                'license_picture'        => $driver->license_picture,
                // 'gender'                 => $driver->gender,
                'salary_type'            => $driver->salary_type, // ✅ ADDED
                // 'order_type'             => $driver->order_type,  // ✅ ADDED
                // 'race_ethnicity'         => $driver->race_ethnicity,
                'primary_phone'          => $driver->primary_phone,
                'address_line1'          => $driver->address_line1,
                // 'address_line2'          => $driver->address_line2,
                'city'                   => $driver->city,
                'state'                  => $driver->state,
                'zip'                    => $driver->zip,
                'valid_license'          => $driver->valid_license,
                'license_number'         => $driver->license_number,
                // 'license_state'          => $driver->license_state,
                'license_expiration'     => $driver->license_expiration ? $driver->license_expiration->format('Y-m-d') : null,
                'license_image'          => $driver->license_image,
                'driver_cod_limit'       => $driver->cod_limit,
                'driver_cod_exceed' => $driver->cod_collected,
                // 'applying_with'          => $driver->applying_with,
                // 'has_auto_insurance'     => $driver->has_auto_insurance,
                // 'auto_policy_insurer'    => $driver->auto_policy_insurer,
                // 'auto_policy_expiration' => $driver->auto_policy_expiration ? $driver->auto_policy_expiration->format('Y-m-d') : null,
                // 'has_ez_pass'            => $driver->has_ez_pass,
                // 'smartphone_type'        => $driver->smartphone_type,
                'status'                 => $driver->status,
                'is_online'              => $driver->is_online,
                'available_status'       => $driver->available_status,
            ],
        ]);
    }


    // public function updateProfile(Request $request)
    // {
    //     $user   = $request->user();
    //     $driver = $user->driverProfile;

    //     if (! $driver) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Driver profile not found',
    //         ], 404);
    //     }

    //     // ✅ VALIDATION
    //     $request->validate([
    //         'first_name'             => 'sometimes|string|max:255',
    //         'last_name'              => 'sometimes|string|max:255',
    //         'date_of_birth'          => 'sometimes|date',
    //         'gender'                 => 'sometimes|string',
    //         'race_ethnicity'         => 'sometimes|string',
    //         'primary_phone'          => 'sometimes|string|max:20',
    //         'email'                  => 'sometimes|email',

    //         'address_line1'          => 'sometimes|string',
    //         'address_line2'          => 'sometimes|string',
    //         'city'                   => 'sometimes|string',
    //         'state'                  => 'sometimes|string',
    //         'zip'                    => 'sometimes|string',

    //         'valid_license'          => 'sometimes|string',
    //         'license_number'         => 'sometimes|string',
    //         'license_state'          => 'sometimes|string',
    //         'license_expiration'     => 'sometimes|date',

    //         'applying_with'          => 'sometimes|string',
    //         'has_auto_insurance'     => 'sometimes|string',
    //         'auto_policy_insurer'    => 'sometimes|string',
    //         'auto_policy_expiration' => 'sometimes|date',
    //         'has_ez_pass'            => 'sometimes|string',
    //         'smartphone_type'        => 'sometimes|string',

    //         // File validations
    //         'profile_picture'        => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
    //         'license_image'          => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
    //     ]);

    //     // ✅ UPDATE USER TABLE (name + email)
    //     if ($request->hasAny(['first_name', 'last_name', 'email'])) {
    //         $user->update(
    //             $request->only(['first_name', 'last_name', 'email'])
    //         );
    //     }

    //     // ✅ PROFILE PICTURE UPLOAD
    //     if ($request->hasFile('profile_picture')) {
    //         $fileName = time() . '_profile.' . $request->profile_picture->extension();
    //         $request->profile_picture->move(public_path('drivers/profile'), $fileName);
    //         $driver->profile_picture = 'drivers/profile/' . $fileName;
    //     }

    //     // ✅ LICENSE IMAGE UPLOAD
    //     if ($request->hasFile('license_image')) {
    //         $fileName = time() . '_license.' . $request->license_image->extension();
    //         $request->license_image->move(public_path('drivers/license'), $fileName);
    //         $driver->license_image = 'drivers/license/' . $fileName;
    //     }

    //     // ✅ UPDATE DRIVER FIELDS
    //     $driver->update(
    //         $request->except(['profile_picture', 'license_image', 'first_name', 'last_name', 'email'])
    //     );

    //     // 🔁 REFRESH
    //     $driver->refresh();

    //     // ✅ EXACT SAME RESPONSE AS LOGIN API
    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Driver login successful',
    //         'data'    => [
    //             'id'                     => $user->id,
    //             'first_name'             => $user->first_name,
    //             'last_name'              => $user->last_name,
    //             'email'                  => $user->email,
    //             'fcm_token'              => $driver->fcm_token,
    //             'vehicle_id'             => $driver->vehicle_id,
    //             'date_of_birth'          => $driver->date_of_birth
    //                 ? $driver->date_of_birth->format('Y-m-d')
    //                 : null,
    //             'profile_picture'        => $driver->profile_picture,
    //             'license_picture'        => $driver->license_picture,
    //             'gender'                 => $driver->gender,
    //             'race_ethnicity'         => $driver->race_ethnicity,
    //             'primary_phone'          => $driver->primary_phone,
    //             'address_line1'          => $driver->address_line1,
    //             'address_line2'          => $driver->address_line2,
    //             'city'                   => $driver->city,
    //             'state'                  => $driver->state,
    //             'zip'                    => $driver->zip,
    //             'valid_license'          => $driver->valid_license,
    //             'license_number'         => $driver->license_number,
    //             'license_state'          => $driver->license_state,
    //             'license_expiration'     => $driver->license_expiration
    //                 ? $driver->license_expiration->format('Y-m-d')
    //                 : null,
    //             'license_image'          => $driver->license_image,
    //             'applying_with'          => $driver->applying_with,
    //             'has_auto_insurance'     => $driver->has_auto_insurance,
    //             'auto_policy_insurer'    => $driver->auto_policy_insurer,
    //             'auto_policy_expiration' => $driver->auto_policy_expiration
    //                 ? $driver->auto_policy_expiration->format('Y-m-d')
    //                 : null,
    //             'has_ez_pass'            => $driver->has_ez_pass,
    //             'smartphone_type'        => $driver->smartphone_type,
    //             'status'                 => $driver->status,
    //             'is_online'              => $driver->is_online,
    //             'available_status'       => $driver->available_status,

    //         ],
    //     ]);
    // }

    public function updateProfile(Request $request)
    {
        DB::beginTransaction();

        try {
            $user   = $request->user();
            $driver = $user->driverProfile;

            if (! $driver) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Driver profile not found',
                    'data'    => [],
                ], 400);
            }

            // ✅ VALIDATION
            $request->validate([
                'first_name'             => 'sometimes|string|max:255',
                'last_name'              => 'sometimes|string|max:255',
                // 'date_of_birth'          => 'sometimes|date',
                // 'gender'                 => 'sometimes|string',
                // 'race_ethnicity'         => 'sometimes|string',
                'primary_phone'          => 'sometimes|string|max:20',
                'email'                  => 'sometimes|email',

                'address_line1'          => 'sometimes|string',
                // 'address_line2'          => 'sometimes|string',
                'city'                   => 'sometimes|string',
                'state'                  => 'sometimes|string',
                'zip'                    => 'sometimes|string',

                'valid_license'          => 'sometimes|string',
                'license_number'         => 'sometimes|string',
                // 'license_state'          => 'sometimes|string',
                'license_expiration'     => 'sometimes|date',

                // 'applying_with'          => 'sometimes|string',
                // 'has_auto_insurance'     => 'sometimes|string',
                // 'auto_policy_insurer'    => 'sometimes|string',
                // 'auto_policy_expiration' => 'sometimes|date',
                // 'has_ez_pass'            => 'sometimes|string',
                // 'smartphone_type'        => 'sometimes|string',

                'profile_picture'        => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
                'license_image'          => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // ✅ UPDATE USER TABLE
            if ($request->hasAny(['first_name', 'last_name', 'email'])) {
                $user->update(
                    $request->only(['first_name', 'last_name', 'email'])
                );
            }

            // ✅ PROFILE PICTURE UPLOAD
            if ($request->hasFile('profile_picture')) {

                if ($driver->profile_picture && Storage::disk('public')->exists($driver->profile_picture)) {
                    Storage::disk('public')->delete($driver->profile_picture);
                }

                $driver->profile_picture = $request->file('profile_picture')
                    ->store('drivers', 'public');
            }

            // ✅ LICENSE IMAGE UPLOAD
            if ($request->hasFile('license_picture')) {

                if ($driver->license_picture && Storage::disk('public')->exists($driver->license_picture)) {
                    Storage::disk('public')->delete($driver->license_picture);
                }

                $driver->license_picture = $request->file('license_picture')
                    ->store('license', 'public');
            }

            // ✅ UPDATE DRIVER FIELDS
            $driver->fill(
                $request->except([
                    'profile_picture',
                    'license_picture',
                    'first_name',
                    'last_name',
                    'email',
                ])
            );

            $driver->save();
            DB::commit();
            $driver->refresh();

            // ✅ SUCCESS RESPONSE (UNCHANGED ❗❗❗)
            return response()->json([
                'status'  => true,
                'message' => 'Driver login successful',
                'data'    => [
                    'id'                     => $driver->id,
                    'first_name'             => $user->first_name,
                    'last_name'              => $user->last_name,
                    'email'                  => $user->email,
                    'fcm_token'              => $driver->fcm_token,
                    'vehicle_id'             => $driver->vehicle_id,
                    // 'date_of_birth'          => $driver->date_of_birth
                    //     ? $driver->date_of_birth->format('Y-m-d')
                    //     : null,
                    'profile_picture'        => $driver->profile_picture,
                    'license_picture'        => $driver->license_picture,
                    // 'gender'                 => $driver->gender,
                    // 'race_ethnicity'         => $driver->race_ethnicity,
                    'primary_phone'          => $driver->primary_phone,
                    'address_line1'          => $driver->address_line1,
                    // 'address_line2'          => $driver->address_line2,
                    'city'                   => $driver->city,
                    'state'                  => $driver->state,
                    'zip'                    => $driver->zip,
                    'valid_license'          => $driver->valid_license,
                    'license_number'         => $driver->license_number,
                    'license_state'          => $driver->license_state,
                    'license_expiration'     => $driver->license_expiration
                        ? $driver->license_expiration->format('Y-m-d')
                        : null,
                    'license_image'          => $driver->license_image,
                    // 'applying_with'          => $driver->applying_with,
                    // 'has_auto_insurance'     => $driver->has_auto_insurance,
                    // 'auto_policy_insurer'    => $driver->auto_policy_insurer,
                    // 'auto_policy_expiration' => $driver->auto_policy_expiration
                    //     ? $driver->auto_policy_expiration->format('Y-m-d')
                    //     : null,
                    // 'has_ez_pass'            => $driver->has_ez_pass,
                    // 'smartphone_type'        => $driver->smartphone_type,
                    'status'                 => $driver->status,
                    'is_online'              => $driver->is_online,
                    'available_status'       => $driver->available_status,
                ],
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Driver Profile Update Failed', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong while updating profile',
                'data'    => [],
            ], 400);
        }
    }

    public function changePassword(Request $request)
    {
        $validator = validator($request->all(), [
            'old_password' => ['required'],
            'new_password' => [
                'required',
                'string',
                'min:8', // ✅ only length check
                'max:64',
            ],
        ], [
            'new_password.min' => 'New password must be at least 8 characters long',
        ]);

        // ❌ Validation failed
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'data' => [],
            ], 400);
        }

        $user = $request->user();

        // ❌ Old password mismatch
        if (! Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Old password is incorrect',
                'data' => [],
            ], 400);
        }

        // ❌ Prevent same password reuse
        if (Hash::check($request->new_password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'New password must be different from old password',
                'data' => [],
            ], 400);
        }

        // ✅ Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'Password changed successfully',
        ]);
    }


    public function getOrders(Request $request)
    {
        $driver = $request->user()->driverProfile;

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver profile not found',
                'data'    => [],
            ], 400);
        }

        $orders = Order::where('driver_id', $driver->id)->get();

        // ⭐ If NO orders found
        if ($orders->isEmpty()) {
            return response()->json([
                'status'  => true,
                'message' => 'No orders assigned to this driver yet.',
                'data'    => [],
            ]);
        }

        // ⭐ Orders found
        return response()->json([
            'status'  => true,
            'message' => 'Assigned orders retrieved successfully.',
            'data'    => $orders,
        ]);
    }



    public function updateIsOnline(Request $request)
    {
        $request->validate([
            'is_online' => 'required|in:0,1',
        ]);

        $driver = $request->user()->driverProfile;

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver profile not found',
            ], 404);
        }

        $driver->update([
            'is_online' => $request->is_online,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Online status updated successfully',
            'data'    => [
                'is_online' => $driver->is_online,
            ],
        ]);
    }

    // public function updateAvailableStatus(Request $request)
    // {
    //     $request->validate([
    //         'available_status' => 'required|in:0,1',
    //     ]);

    //     $driver = $request->user()->driverProfile;

    //     if (! $driver) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Driver profile not found',
    //         ], 404);
    //     }

    //     $driver->update([
    //         'available_status' => $request->available_status,
    //     ]);

    //     return response()->json([
    //         'status'  => true,
    //         'message' => 'Availability status updated successfully',
    //         'data'    => [
    //             'available_status' => $driver->available_status,
    //         ],
    //     ]);
    // }

    public function updateAvailableStatus(Request $request)
    {
        $request->validate([
            'available_status' => 'required|in:0,1',
        ]);

        $driver = $request->user()->driverProfile;

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver profile not found',
                'data'    => [],
            ], 400);
        }

        // Convert 0/1 to text
        $statusText = $request->available_status == 1
            ? 'Available'
            : 'Unavailable';

        // Update DB with TEXT
        $driver->update([
            'available_status' => $request->available_status,
            'status' => $statusText,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Availability status updated successfully',
            'data'    => [
                // 'status' => $driver->status,
                'available_status' => $driver->available_status,
            ],
        ], 200);
    }


    // public function OrderHistory(Request $request)
    // {
    //     try {

    //         $driver = $request->user()->driverProfile;

    //         if (!$driver) {
    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Driver profile not found',
    //             ], 404);
    //         }

    //         // ======================================
    //         // ONLY COMPLETED ORDERS
    //         // status = 7
    //         // ======================================
    //         $orders = Order::with([
    //             'user:id,first_name,last_name,email,photo',
    //             'activities'
    //         ])
    //             ->where('driver_id', $driver->id)
    //             ->where('status', 7)
    //             ->latest()
    //             ->get();

    //         if ($orders->isEmpty()) {
    //             return response()->json([
    //                 'status'  => true,
    //                 'message' => 'No completed order history found.',
    //                 'data'    => [],
    //             ]);
    //         }

    //         $formattedOrders = $orders->map(function ($order) {

    //             $customerImage = null;

    //             if ($order->user && $order->user->photo) {
    //                 $customerImage =
    //                     asset('storage/profile/' . $order->user->photo);
    //             }

    //             return [

    //                 'order_id'      => $order->id,
    //                 'order_number'  => $order->order_number,
    //                 'status'        => (int) $order->status,

    //                 // Customer Info
    //                 "customer_name" => $order->user
    //                     ? $order->user->first_name . ' ' .
    //                     $order->user->last_name
    //                     : null,

    //                 "customer_email" =>
    //                 $order->user->email ?? null,

    //                 "customer_image" =>
    //                 $customerImage,

    //                 // Pickup Info
    //                 "pickup_phone"   => $order->pickup_phone,
    //                 "pickup_contact" => $order->pickup_contact,
    //                 'pickup_address' => $order->pickup_address,
    //                 'pickup_datetime' => $order->pickup_datetime,
    //                 'pickup_steps'   => $order->pickup_steps ?? [],

    //                 // Dropoff Info
    //                 'dropoff_address'  => $order->dropoff_address,
    //                 "dropoff_contact"  => $order->dropoff_contact,
    //                 'dropoff_datetime' => $order->delivery_datetime,
    //                 'dropoff_steps'    => $order->dropoff_steps ?? [],

    //                 // Package Info
    //                 'package_count' => $order->package_count,
    //                 'industry_id'   => (int) $order->industry_id,
    //                 'service_id'    => (int) $order->service_id,
    //                 'item_type_id'  => (int) $order->item_type_id,
    //                 'temperature_option_id' =>
    //                 (int) $order->temperature_option_id,

    //                 // Pricing
    //                 'payment_method' => $order->payment_method,
    //                 'distance_km'    => $order->distance,
    //                 'base_fare'      => $order->base_fare,
    //                 'rate_per_km'    => $order->rate_per_km,
    //                 'fuel_surcharge' => $order->fuel_surcharge,
    //                 'total_amount'   => $order->total_amount,

    //                 'created_at' =>
    //                 $order->created_at->toDateTimeString(),

    //                 // Activities
    //                 // 'activities' =>
    //                 // $order->activities->map(function ($activity) {
    //                 //     return [
    //                 //         'status' => $activity->status,
    //                 //         'notes'  => $activity->notes,
    //                 //         'activity_time' =>
    //                 //         $activity->activity_time,
    //                 //     ];
    //                 // }),
    //             ];
    //         });

    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Completed order history fetched successfully.',
    //             'data'    => $formattedOrders,
    //         ]);
    //     } catch (\Exception $e) {

    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Something went wrong.',
    //         ], 500);
    //     }
    // }


    public function OrderHistory(Request $request)
    {
        /* -------------------------------------------------
     | 1️⃣ AUTH USER
     ------------------------------------------------- */
        $userId = auth()->id();

        /* -------------------------------------------------
     | 2️⃣ FETCH DRIVER
     ------------------------------------------------- */
        $driver = Driver::where('user_id', $userId)->first();

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver not authenticated',
                'data'    => [],
            ], 400);
        }

        /* -------------------------------------------------
     | 3️⃣ LIMIT & OFFSET
     ------------------------------------------------- */
        $limit  = max((int) $request->get('limit', 10), 1);
        $offset = max((int) $request->get('offset', 0), 0);

        /* -------------------------------------------------
     | 4️⃣ ONLY COMPLETED ORDERS
     ------------------------------------------------- */
        $orders = Order::where('driver_id', $driver->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->orderByDesc('created_at')
            ->get();

        /* -------------------------------------------------
     | 5️⃣ PAGINATION
     ------------------------------------------------- */
        $total = $orders->count();
        $paginatedOrders = $orders->slice($offset, $limit);

        /* -------------------------------------------------
     | 6️⃣ TRANSFORM RESPONSE DATA (UNCHANGED)
     ------------------------------------------------- */
        $data = $paginatedOrders->map(function ($order) {

            $deliveryFee = (float) ($order->total_amount ?? 0);
            $codAmount   = (float) ($order->cod_amount ?? 0);

            return [
                'id'              => $order->id,
                'order_number'    => $order->order_number,
                // 'customer_name'   => $order->customer_name,
                // 'customer_email'  => $order->customer_email,
                'pickup_country_code' => $order->pickup_country_code,
                'pickup_contact_number' => $order->pickup_phone,
                'pickup_facility_name' => optional($order->pickupFacility)->name,
                'pickup_department' => $order->pickup_department,
                'pickup_steps' => array_values(array_filter($order->pickup_steps ?? [])),
                'pickup_contact_name' => $order->contact_name,
                'pickup_address'  => $order->pickup_address,
                'pickup_lat'      => $order->pickup_lat,
                'pickup_lng'      => $order->pickup_lng,
                'pickup_datetime' =>  $order->pickup_datetime
                    ? Carbon::parse($order->pickup_datetime)->format('d/m/Y h:i A')
                    : null,
                'dropoff_country_code' => $order->dropoff_country_code,
                'dropoff_contact_number' => $order->dropoff_contact,
                'dropoff_facility_name' => optional($order->dropoffFacility)->name,
                'dropoff_department' => $order->dropoff_department,
                'dropoff_steps' => array_values(array_filter($order->dropoff_steps ?? [])),
                'dropoff_recipient_name' => $order->recipient_name,
                'dropoff_address' => $order->dropoff_address,
                'dropoff_lat'     => $order->dropoff_lat,
                'dropoff_lng'     => $order->dropoff_lng,
                'signature_required' => (int) $order->signature_required,
                'photo_required' => (int) $order->photo_required,
                'temperature_required' => (int) $order->temperature_required,
                // 'item_type_id' => $order->item_type_id,
                'specimen_details' => optional($order->itemType)->name,
                // 'temperature_option_id' => $order->temperature_option_id,
                'temperature_details' => optional($order->temperature)->temperature_name,
                // 'industry_id' => $order->industry_id,
                'industry' => optional($order->industry)->name,
                // 'service_id' => $order->service_id,
                'service' => optional($order->service)->name,
                'sla_type' => match (strtolower(optional($order->service)->name ?? '')) {
                    'stat' => 'Emergency',
                    'scheduled' => 'Scheduled',
                    'routed' => 'Routed',
                    default => '-',
                },
                'package_count' => $order->package_count,
                // 'delivery_option_id' => $order->delivery_option_id,
                // 'delivery_option_name' => optional($order->deliveryOption)->delivery_name,
                // 'delivery_datetime' => $order->delivery_datetime,
                // 'address_line1'   => $order->address_line1,
                // 'address_line2'   => $order->address_line2,
                'delivery_note'   => $order->notes,
                'distance'        => number_format((float) ($order->distance ?? 0), 2, '.', ''),
                'status'          => $order->status,
                'driver_id'       => $order->driver_id,
                'order_type'      => $order->order_type,
                // 'delivery_fee'    => number_format($deliveryFee, 2, '.', ''),
                // 'cod_amount'      => number_format($codAmount, 2, '.', ''),
                'total_amount'    => number_format(($deliveryFee + $codAmount), 2, '.', ''),
                // 'created_at' => $order->created_at,
                // 'updated_at' => $order->updated_at,
                'created_at' => $order->created_at
                    ->timezone('America/New_York')
                    ->format('Y-m-d h:i A'),

                'updated_at' => $order->updated_at
                    ->timezone('America/New_York')
                    ->format('Y-m-d h:i A'),


            ];
        });

        /* -------------------------------------------------
     | 7️⃣ EMPTY DATA HANDLING (UNCHANGED)
     ------------------------------------------------- */
        if ($data->isEmpty()) {
            return response()->json([
                'status'  => true,
                'message' => 'Order history record not found',
                'limit'   => $limit,
                'offset'  => $offset,
                'total'   => 0,
                'data'    => [],
            ]);
        }

        /* -------------------------------------------------
     | 8️⃣ SUCCESS RESPONSE (UNCHANGED)
     ------------------------------------------------- */
        return response()->json([
            'status'  => true,
            'message' => 'Driver order history fetched successfully',
            'limit'   => $limit,
            'offset'  => $offset,
            'total'   => $total,
            'data'    => $data,
        ]);
    }


    public function updateLocation(Request $request, FirebaseService $firebase)
    {
        /* ================= VALIDATION ================= */
        $validator = Validator::make($request->all(), [
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid request data',
                'data'  => [],
                // 'data'    => null,
            ], 400);
        }

        /* ================= DRIVER AUTH ================= */
        $driver = Driver::where('user_id', auth()->id())->first();

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver not authenticated',
                'data'    => [],
            ], 400);
        }

        /* ================= DB UPDATE ================= */
        Location::updateOrCreate(
            ['driver_id' => $driver->id],
            [
                'latitude'   => $request->latitude,
                'longitude'  => $request->longitude,
                'updated_at' => now(),
            ]
        );

        /* ================= FIREBASE UPDATE ================= */
        $firebase->database()
            ->getReference("drivers/{$driver->id}")
            ->update([
                'latitude'   => (string) $request->latitude,
                'longitude'  => (string) $request->longitude,
                'updated_at' => now()->toDateTimeString(),
            ]);

        /* ================= FINAL RESPONSE ================= */
        return response()->json([
            'status'  => true,
            'message' => 'Location updated successfully',
            'data'    => [
                'latitude'  => (string) $request->latitude,
                'longitude' => (string) $request->longitude,
            ],
        ], 200);
    }


    // public function getOrderById(Request $request, $id)
    // {
    //     try {

    //         $driver = $request->user()->driverProfile;

    //         if (!$driver) {
    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Driver profile not found',
    //             ], 404);
    //         }

    //         // ======================================
    //         // GET DRIVER OWN ORDER ONLY
    //         // ======================================
    //         $order = Order::with([
    //             'user:id,first_name,last_name,email,photo',
    //             'activities'
    //         ])
    //             ->where('driver_id', $driver->id)
    //             ->where('id', $id)
    //             ->first();

    //         if (!$order) {
    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Order not found.',
    //             ], 404);
    //         }

    //         $customerImage = null;

    //         if ($order->user && $order->user->photo) {
    //             $customerImage =
    //                 asset('storage/profile/' . $order->user->photo);
    //         }

    //         $data = [

    //             'order_id'      => $order->id,
    //             'order_number'  => $order->order_number,
    //             'status'        => (int) $order->status,

    //             // Customer
    //             'customer_name' => $order->user
    //                 ? $order->user->first_name . ' ' .
    //                 $order->user->last_name
    //                 : null,

    //             'customer_email' =>
    //             $order->user->email ?? null,

    //             'customer_image' =>
    //             $customerImage,

    //             // Pickup
    //             'pickup_phone'    => $order->pickup_phone,
    //             'pickup_contact'  => $order->pickup_contact,
    //             'pickup_address'  => $order->pickup_address,
    //             'pickup_lat'      => $order->pickup_lat,
    //             'pickup_lng'      => $order->pickup_lng,
    //             'pickup_datetime' => $order->pickup_datetime,
    //             'pickup_steps'    => $order->pickup_steps ?? [],

    //             // Dropoff
    //             'dropoff_address'  => $order->dropoff_address,
    //             'dropoff_contact'  => $order->dropoff_contact,
    //             'dropoff_lat'      => $order->dropoff_lat,
    //             'dropoff_lng'      => $order->dropoff_lng,
    //             'dropoff_datetime' => $order->delivery_datetime,
    //             'dropoff_steps'    => $order->dropoff_steps ?? [],

    //             // Package
    //             'package_count' => $order->package_count,
    //             'industry_id'   => (int) $order->industry_id,
    //             'service_id'    => (int) $order->service_id,
    //             'item_type_id'  => (int) $order->item_type_id,
    //             'temperature_option_id' =>
    //             (int) $order->temperature_option_id,

    //             // Pricing
    //             'payment_method' => $order->payment_method,
    //             'distance_km'    => $order->distance,
    //             'base_fare'      => $order->base_fare,
    //             'rate_per_km'    => $order->rate_per_km,
    //             'fuel_surcharge' => $order->fuel_surcharge,
    //             'total_amount'   => $order->total_amount,

    //             'notes' => $order->notes,

    //             'created_at' =>
    //             $order->created_at->toDateTimeString(),

    //             // Activities
    //             'activities' =>
    //             $order->activities->map(function ($activity) {
    //                 return [
    //                     'status' => $activity->status,
    //                     'notes'  => $activity->notes,
    //                     'activity_time' =>
    //                     $activity->activity_time,
    //                 ];
    //             }),
    //         ];

    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Order fetched successfully.',
    //             'data'    => $data,
    //         ]);
    //     } catch (\Exception $e) {

    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Something went wrong.',
    //         ], 500);
    //     }
    // }

    // public function getOrderByNumber(Request $request, $order_number)
    // {
    //     try {

    //         $driver = $request->user()->driverProfile;

    //         // ======================================
    //         // DRIVER CHECK
    //         // ======================================
    //         if (!$driver) {
    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Driver profile not found.',
    //                 'data'    => (object)[]
    //             ], 404);
    //         }

    //         // ======================================
    //         // VALIDATE ORDER NUMBER FORMAT
    //         // ORD-20260429-0003
    //         // ======================================
    //         if (!preg_match('/^ORD-\d{8}-\d{4}$/', $order_number)) {
    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Invalid order number format.',
    //                 'data'    => (object)[]
    //             ], 400);
    //         }

    //         // ======================================
    //         // GET DRIVER OWN ORDER
    //         // ======================================
    //         $order = Order::with([
    //             'user:id,first_name,last_name,email,photo',
    //             'activities'
    //         ])
    //             ->where('driver_id', $driver->id)
    //             ->where('order_number', $order_number)
    //             ->first();

    //         if (!$order) {
    //             return response()->json([
    //                 'status'  => false,
    //                 'message' => 'Order not found.',
    //                 'data'    => (object)[]
    //             ], 400);
    //         }

    //         // ======================================
    //         // CUSTOMER IMAGE
    //         // ======================================
    //         $customerImage = null;

    //         if ($order->user && $order->user->photo) {
    //             $customerImage =
    //                 asset('storage/profile/' . $order->user->photo);
    //         }

    //         // ======================================
    //         // RESPONSE DATA
    //         // ======================================
    //         $data = [

    //             'order_id'      => $order->id,
    //             'order_number'  => $order->order_number,
    //             'status'        => (int) $order->status,

    //             // Customer
    //             'customer_name' => $order->user
    //                 ? $order->user->first_name . ' ' .
    //                 $order->user->last_name
    //                 : null,

    //             'customer_email' =>
    //             $order->user->email ?? null,

    //             'customer_image' =>
    //             $customerImage,

    //             // Pickup
    //             'pickup_phone'    => $order->pickup_phone,
    //             'pickup_contact'  => $order->pickup_contact,
    //             'pickup_address'  => $order->pickup_address,
    //             'pickup_lat'      => $order->pickup_lat,
    //             'pickup_lng'      => $order->pickup_lng,
    //             'pickup_datetime' => $order->pickup_datetime,
    //             'pickup_steps'    => $order->pickup_steps ?? [],

    //             // Dropoff
    //             'dropoff_address'  => $order->dropoff_address,
    //             'dropoff_contact'  => $order->dropoff_contact,
    //             'dropoff_lat'      => $order->dropoff_lat,
    //             'dropoff_lng'      => $order->dropoff_lng,
    //             'dropoff_datetime' => $order->delivery_datetime,
    //             'dropoff_steps'    => $order->dropoff_steps ?? [],

    //             // Package
    //             'package_count' => $order->package_count,
    //             'industry_id'   => (int) $order->industry_id,
    //             'service_id'    => (int) $order->service_id,
    //             'item_type_id'  => (int) $order->item_type_id,
    //             'temperature_option_id' =>
    //             (int) $order->temperature_option_id,

    //             // Pricing
    //             'payment_method' => $order->payment_method,
    //             'distance_km'    => $order->distance,
    //             'base_fare'      => $order->base_fare,
    //             'rate_per_km'    => $order->rate_per_km,
    //             'fuel_surcharge' => $order->fuel_surcharge,
    //             'total_amount'   => $order->total_amount,

    //             'notes' => $order->notes,

    //             'created_at' =>
    //             $order->created_at->toDateTimeString(),
    //         ];

    //         return response()->json([
    //             'status'  => true,
    //             'message' => 'Order fetched successfully.',
    //             'data'    => $data,
    //         ]);
    //     } catch (\Throwable $e) {

    //         Log::error('Driver Order Fetch Failed', [
    //             'error' => $e->getMessage(),
    //             'line'  => $e->getLine(),
    //         ]);

    //         return response()->json([
    //             'status'  => false,
    //             'message' => 'Something went wrong.',
    //             'data'    => (object)[]
    //         ], 400);
    //     }
    // }


    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        // ❌ Basic validation fail
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
                'data' => []
            ], 400);
        }

        // ❌ Check email exists manually
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Email not found ❌',
                'data' => []
            ], 400);
        }


        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => now()
            ]
        );

        $resetLink = url('/reset-password?token=' . $token . '&email=' . urlencode($request->email));

        // ✅ Send mail with 2 params
        // Mail::to($request->email)->send(
        //     new ResetPasswordMail($resetLink, $user)
        // );

        return response()->json([
            'status' => true,
            'message' => 'Reset password link sent to your email',
            'data' => [],

        ], 200);
    }


    public function codHistory(Request $request)
    {
        $user = auth()->user();

        if (!$user || !$user->driverProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized user',
                'data' => null,
            ], 401);
        }

        $driver = $user->driverProfile;

        /* ================= REQUEST INPUTS ================= */
        $type      = $request->type;
        $limit     = $request->limit ?? 10;
        $offset    = $request->offset ?? 0;
        $fromDate  = $request->from_date;
        $toDate    = $request->to_date;

        $visibleStatuses = [0, 1, 2, 3];

        /* ================= CASH IN HAND ================= */
        $cashInHandQuery = TransactionLog::where('driver_id', $driver->id)
            ->where('type', 'cod')
            ->whereIn('status', $visibleStatuses);

        if ($fromDate) {
            $cashInHandQuery->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $cashInHandQuery->whereDate('created_at', '<=', $toDate);
        }

        $cashInHand = $cashInHandQuery->sum('amount');

        /* ================= COD RESPONSE ================= */
        if ($type === 'cod') {

            $query = TransactionLog::with('order')
                ->where('driver_id', $driver->id)
                ->where('type', 'cod')
                ->whereIn('status', $visibleStatuses);

            if ($fromDate) {
                $query->whereDate('created_at', '>=', $fromDate);
            }

            if ($toDate) {
                $query->whereDate('created_at', '<=', $toDate);
            }

            $total = $query->count();

            $transactions = $query->latest()
                ->offset($offset)
                ->limit($limit)
                ->get()
                ->map(function ($txn) {

                    $order = $txn->order;

                    $deliveryFee = (float) ($txn->amount ?? 0); // COD delivery fee
                    $orderAmount = (float) (optional($order)->total_amount ?? 0); // Order total
                    $grandTotal  = $deliveryFee + $orderAmount;

                    $statusText = 'Unknown';

                    if ($txn->status == 0) {
                        $statusText = 'Initial';
                    } elseif ($txn->status == 1) {
                        $statusText = 'Approved';
                    } elseif ($txn->status == 2) {
                        $statusText = 'Rejected';
                    } elseif ($txn->status == 3) {
                        $statusText = 'Requested';
                    }

                    return [
                        'transaction_id' => $txn->id,
                        'order_number'   => optional($txn->order)->order_number,
                        'amount'         => $txn->amount,
                        // 'delivery_fee'   => $deliveryFee,
                        'delivery_fee'   => number_format($orderAmount, 2, '.', ''),
                        'total_amount'   => number_format($grandTotal, 2, '.', ''),
                        'type'           => $txn->type,
                        'description'    => $txn->description,
                        'status'         => $txn->status,
                        'status_text'    => $statusText,
                        'created_at' => $txn->created_at
                            ->timezone('America/New_York')
                            ->format('Y-m-d h:i:s A'),
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'COD transaction history fetched successfully',
                'data' => [
                    'cash_in_hand' => $cashInHand,
                    'limit'        => (int) $limit,
                    'offset'       => (int) $offset,
                    'total'        => $total,
                    'transactions' => $transactions
                ]
            ]);
        }

        /* ================= DRIVER SUMMARY ================= */
        $summary = [
            'salary_type' => $driver->salary_type,
            'cod_limit'   => $driver->cod_limit,
        ];

        if ($driver->salary_type === 'per_order') {

            // $monthlyEarning = TransactionLog::where('driver_id', $driver->id)
            //     ->whereMonth('created_at', now()->month)
            //     ->sum('earning');

            // $summary['wallet_balance']  = $driver->wallet;
            // $summary['monthly_earning'] = $monthlyEarning;
            // $summary['total_earning']   = $driver->wallet;

            $earningQuery = TransactionLog::where('driver_id', $driver->id);

            if ($fromDate) {
                $earningQuery->whereDate('created_at', '>=', $fromDate);
            }

            if ($toDate) {
                $earningQuery->whereDate('created_at', '<=', $toDate);
            }

            $dateWiseEarning = $earningQuery->sum('earning');


            $monthlyEarning = TransactionLog::where('driver_id', $driver->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('earning');

            $summary['wallet_balance']  = $driver->wallet;
            $summary['monthly_earning'] = $monthlyEarning;
            $summary['total_earning']   = ($fromDate || $toDate)
                ? number_format($dateWiseEarning, 2, '.', '')
                : number_format($driver->wallet, 2, '.', '');
        } else {

            $summary['monthly_salary'] = $driver->monthly_salary;
            $summary['total_earning']  = $driver->monthly_salary;
        }

        /* ================= ALL TRANSACTIONS ================= */
        $query = TransactionLog::with('order')
            ->where('driver_id', $driver->id)
            ->whereIn('type', ['cod', 'prepaid']);

        if ($fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $total = $query->count();

        $summary['total'] = $total;

        $transactions = $query->latest()
            ->offset($offset)
            ->limit($limit)
            ->get()
            ->map(function ($txn) use ($driver) {

                $data = [
                    'transaction_id' => $txn->id,
                    'order_number'   => optional($txn->order)->order_number,
                    'amount'         => $txn->amount,
                    'type'           => $txn->type,
                    'description'    => $txn->description,
                    'created_at'     => $txn->created_at->format('Y-m-d H:i:s'),
                ];

                if ($driver->salary_type === 'per_order') {
                    $data['earning'] = $txn->earning;
                }

                return $data;
            });

        return response()->json([
            'success' => true,
            'message' => 'Transaction history fetched successfully',
            'data' => [
                'driver_summary' => $summary,
                'limit'          => (int) $limit,
                'offset'         => (int) $offset,
                'transactions'   => $transactions,
                // 'total'          => $total
            ]
        ]);
    }


    public function requestCodClearance(Request $request)
    {
        $request->validate([
            'order_numbers'   => 'required|array|min:1',
            'order_numbers.*' => 'required|string|exists:orders,order_number',

            'proof_image'     => 'required|array|min:1',
            'proof_image.*'   => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = auth()->user();

        if (!$user || !$user->driverProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $driver = $user->driverProfile;

        $createdRequests = [];
        $skippedOrders   = [];

        DB::beginTransaction();

        try {

            $uploadedImages = [];

            if ($request->hasFile('proof_image')) {
                foreach ($request->file('proof_image') as $image) {
                    $path = $image->store('cod_proofs', 'public');
                    $uploadedImages[] = $path;
                }
            }

            foreach ($request->order_numbers as $orderNumber) {

                $order = Order::where('order_number', $orderNumber)
                    ->where('driver_id', $driver->id)
                    ->first();

                if (!$order) {
                    $skippedOrders[] = $orderNumber;
                    continue;
                }

                $transaction = TransactionLog::where('order_id', $order->id)
                    ->where('driver_id', $driver->id)
                    ->where('type', 'cod')
                    ->whereIn('status', [0, 2]) // Pending OR Rejected
                    ->first();

                if (!$transaction) {
                    $skippedOrders[] = $orderNumber;
                    continue;
                }

                // block only if already requested and waiting
                $exists = RequestSettlement::where('transaction_id', $transaction->id)
                    ->where('status', 3)
                    ->exists();

                if ($exists) {
                    $skippedOrders[] = $orderNumber;
                    continue;
                }

                // if rejected before, mark old rejected records closed
                RequestSettlement::where('transaction_id', $transaction->id)
                    ->where('status', 2)
                    ->update([
                        'updated_at' => now()
                    ]);

                $transaction->update([
                    'status' => 3 // Requested again
                ]);

                $order->update([
                    'proof_image' => $uploadedImages
                ]);

                // RequestSettlement::create([
                //     'transaction_id' => $transaction->id,
                //     'amount'         => $transaction->amount,
                //     'type'           => 'driver',
                //     'status'         => 3,
                //     'requested_at'   => now(),
                //     'proof_image'    => json_encode($uploadedImages),
                // ]);

                $oldRejected = RequestSettlement::where('transaction_id', $transaction->id)
                    ->where('status', 2)
                    ->latest()
                    ->first();

                if ($oldRejected) {

                    $oldRejected->update([
                        'status'       => 3,
                        'requested_at' => now(),
                        'proof_image'  => json_encode($uploadedImages),
                        'updated_at'   => now(),
                    ]);
                } else {

                    /* ==========================================
                   OLD INSERT CODE SAME
                ========================================== */
                    RequestSettlement::create([
                        'transaction_id' => $transaction->id,
                        'amount'         => $transaction->amount,
                        'type'           => 'driver',
                        'status'         => 3,
                        'requested_at'   => now(),
                        'proof_image'    => json_encode($uploadedImages),
                    ]);
                }

                $createdRequests[] = [
                    'order_number' => $orderNumber,
                    'amount'       => $transaction->amount,
                    'status'       => 3,
                    'status_text'  => 'Requested Again'
                ];
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'COD clearance request processed successfully',
                'data' => [
                    'requested' => $createdRequests,
                    'skipped'   => $skippedOrders
                ]
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }


    public function getInfo(Request $request)
    {
        // Cache settings for 1 hour
        $settings = Cache::remember('app_settings', 3600, function () {
            return Config::pluck('value', 'key')->toArray();
        });

        $user = $request->user();
        $driver = $user?->driverProfile;

        return response()->json([
            'success' => true,
            'message' => 'App settings fetched successfully',
            'data' => [
                'radius_meter'        => (int) ($settings['radius_meter'] ?? 100),
                'acceptance_time'     => (int) ($settings['acceptance_time'] ?? 15),

                // Driver Extra Info
                'valid_license'      => $driver->valid_license ?? null,
                'license_number'     => $driver->license_number ?? null,
                'license_expiration' => $driver && $driver->license_expiration
                    ? $driver->license_expiration->format('Y-m-d')
                    : null,
                'license_image'      => $driver->license_image ?? null,
                'driver_cod_limit'   => $driver->cod_limit ?? 0,
                'driver_cod_exceed'  => $driver->cod_collected ?? 0,
            ],
        ], 200);
    }


    public function getSingleOrder(Request $request, $orderNumber)
    {
        /* ================= DRIVER AUTH ================= */
        $driver = Driver::where('user_id', auth()->id())->first();

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver not authenticated',
                'data'    => [],
            ], 400);
        }

        $order = Order::where('order_number', $orderNumber)
            ->where('driver_id', $driver->id)
            ->first();

        if (!$order) {
            return response()->json([
                'status'  => false,
                'message' => 'Order not found or not assigned to this driver',
                'data'    => [],
            ], 400);
        }

        // $data = [

        //     'id'              => $order->id,
        //     'order_number'    => $order->order_number,
        //     'user_id'         => $order->user_id,

        //     'customer_name'   => $order->contact_name,
        //     'customer_email'  => $order->customer_email,

        //     'address_line1'   => $order->address_line1,
        //     'address_line2'   => $order->address_line2,
        //     'delivery_note'   => $order->delivery_note,

        //     'pickup_address'  => $order->pickup_address,
        //     'pickup_lat'      => $order->pickup_lat,
        //     'pickup_lng'      => $order->pickup_lng,

        //     'dropoff_address' => $order->dropoff_address,
        //     'dropoff_lat'     => $order->dropoff_lat,
        //     'dropoff_lng'     => $order->dropoff_lng,

        //     'status'          => $order->status,
        //     'driver_id'       => $order->driver_id,
        //     'order_type'      => $order->order_type,

        //     'distance'        => number_format((float) ($order->distance ?? 0), 2, '.', ''),
        //     'delivery_fee'    => number_format((float) ($order->total_amount ?? 0), 2, '.', ''),
        //     'cod_amount'      => number_format((float) ($order->cod_amount ?? 0), 2, '.', ''),
        //     'total_amount'    => number_format(
        //         (float) (($order->total_amount ?? 0) + ($order->cod_amount ?? 0)),
        //         2,
        //         '.',
        //         ''
        //     ),

        //     'created_at'      => $order->created_at,
        //     'updated_at'      => $order->updated_at,

        // ];

        $data = [

            'id'              => $order->id,
            'order_number'    => $order->order_number,
            // 'user_id'         => $order->user_id,
            // 'customer_name'   => $order->customer_name,
            // 'customer_email'  => $order->customer_email,
            'pickup_country_code' => $order->pickup_country_code,
            'pickup_contact_number' => $order->pickup_phone,
            'pickup_facility_name' => optional($order->pickupFacility)->name,
            'pickup_department' => $order->pickup_department,
            'pickup_steps' => array_values(array_filter($order->pickup_steps ?? [])),
            'pickup_contact_name' => $order->contact_name,
            'pickup_address'  => $order->pickup_address,
            'pickup_lat'      => $order->pickup_lat,
            'pickup_lng'      => $order->pickup_lng,
            'pickup_datetime' =>  $order->pickup_datetime
                ? Carbon::parse($order->pickup_datetime)->format('d/m/Y h:i A')
                : null,
            'dropoff_country_code' => $order->dropoff_country_code,
            'dropoff_contact_number' => $order->dropoff_contact,
            'dropoff_facility_name' => optional($order->dropoffFacility)->name,
            'dropoff_department' => $order->dropoff_department,
            'dropoff_steps' => array_values(array_filter($order->dropoff_steps ?? [])),
            'dropoff_recipient_name' => $order->recipient_name,
            'dropoff_address' => $order->dropoff_address,
            'dropoff_lat'     => $order->dropoff_lat,
            'dropoff_lng'     => $order->dropoff_lng,
            'signature_required' => (int) $order->signature_required,
            'photo_required' => (int) $order->photo_required,
            'temperature_required' => (int) $order->temperature_required,
            // 'item_type_id' => $order->item_type_id,
            'specimen_details' => optional($order->itemType)->name,
            // 'temperature_option_id' => $order->temperature_option_id,
            'temperature_details' => optional($order->temperature)->temperature_name,
            // 'industry_id' => $order->industry_id,
            'industry' => optional($order->industry)->name,
            // 'service_id' => $order->service_id,
            'service' => optional($order->service)->name,
            'sla_type' => match (strtolower(optional($order->service)->name ?? '')) {
                'stat' => 'Emergency',
                'scheduled' => 'Scheduled',
                'routed' => 'Routed',
                default => '-',
            },
            'package_count' => $order->package_count,
            // 'delivery_option_id' => $order->delivery_option_id,
            // 'delivery_option_name' => optional($order->deliveryOption)->delivery_name,
            // 'delivery_datetime' => $order->delivery_datetime,
            // 'address_line1'   => $order->address_line1,
            // 'address_line2'   => $order->address_line2,
            'delivery_note'   => $order->notes,
            'distance'        => number_format((float) ($order->distance ?? 0), 2, '.', ''),
            'status'          => $order->status,
            'driver_id'       => $order->driver_id,
            'order_type'      => $order->order_type,
            // 'delivery_fee' => number_format((float) ($order->total_amount ?? 0), 2, '.', ''),
            // 'cod_amount'   => number_format((float) ($order->cod_amount ?? 0), 2, '.', ''),
            'total_amount' => number_format(
                (float) (($order->total_amount ?? 0) + ($order->cod_amount ?? 0)),
                2,
                '.',
                ''
            ),

            // 'created_at' => $order->created_at,
            // 'updated_at' => $order->updated_at,
            'created_at' => $order->created_at
                ->timezone('America/New_York')
                ->format('Y-m-d h:i A'),

            'updated_at' => $order->updated_at
                ->timezone('America/New_York')
                ->format('Y-m-d h:i A'),


        ];

        /* SUCCESS */
        return response()->json([
            'status'  => true,
            'message' => 'Order fetched successfully',
            'data'    => $data,
        ], 200);
    }


    public function getOrdersByDriver(Request $request)
    {
        Log::info('🚀 getOrdersByDriver API called');

        $userId = auth()->id();

        $driver = Driver::where('user_id', $userId)->first();

        if (! $driver) {
            return response()->json([
                'status'  => false,
                'message' => 'Driver not authenticated',
                'data'    => [],
            ], 400);
        }



        $orders = Order::where('driver_id', $driver->id)
            ->whereNotIn('status', [7, 8]) // Cancelled, Completed hide
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'id'              => $order->id,
                    'order_number'    => $order->order_number,
                    // 'user_id'         => $order->user_id,
                    // 'customer_name'   => $order->customer_name,
                    // 'customer_email'  => $order->customer_email,
                    'pickup_country_code' => $order->pickup_country_code,
                    'pickup_contact_number' => $order->pickup_phone,
                    'pickup_facility_name' => optional($order->pickupFacility)->name,
                    'pickup_department' => $order->pickup_department,
                    'pickup_steps' => array_values(array_filter($order->pickup_steps ?? [])),
                    'pickup_contact_name' => $order->contact_name,
                    'pickup_address'  => $order->pickup_address,
                    'pickup_lat'      => $order->pickup_lat,
                    'pickup_lng'      => $order->pickup_lng,
                    'pickup_datetime' =>  $order->pickup_datetime
                        ? Carbon::parse($order->pickup_datetime)->format('d/m/Y h:i A')
                        : null,
                    'dropoff_country_code' => $order->dropoff_country_code,
                    'dropoff_contact_number' => $order->dropoff_contact,
                    'dropoff_facility_name' => optional($order->dropoffFacility)->name,
                    'dropoff_department' => $order->dropoff_department,
                    'dropoff_steps' => array_values(array_filter($order->dropoff_steps ?? [])),
                    'dropoff_recipient_name' => $order->recipient_name,
                    'dropoff_address' => $order->dropoff_address,
                    'dropoff_lat'     => $order->dropoff_lat,
                    'dropoff_lng'     => $order->dropoff_lng,
                    'signature_required' => (int) $order->signature_required,
                    'photo_required' => (int) $order->photo_required,
                    'temperature_required' => (int) $order->temperature_required,
                    // 'item_type_id' => $order->item_type_id,
                    'specimen_details' => optional($order->itemType)->name,
                    // 'temperature_option_id' => $order->temperature_option_id,
                    'temperature_details' => optional($order->temperature)->temperature_name,
                    // 'industry_id' => $order->industry_id,
                    'industry' => optional($order->industry)->name,
                    // 'service_id' => $order->service_id,
                    'service' => optional($order->service)->name,
                    'sla_type' => match (strtolower(optional($order->service)->name ?? '')) {
                        'stat' => 'Emergency',
                        'scheduled' => 'Scheduled',
                        'routed' => 'Routed',
                        default => '-',
                    },
                    'package_count' => $order->package_count,
                    // 'delivery_option_id' => $order->delivery_option_id,
                    // 'delivery_option_name' => optional($order->deliveryOption)->delivery_name,
                    // 'delivery_datetime' => $order->delivery_datetime,
                    // 'address_line1'   => $order->address_line1,
                    // 'address_line2'   => $order->address_line2,
                    'delivery_note'   => $order->notes,
                    'distance'        => number_format((float) ($order->distance ?? 0), 2, '.', ''),
                    'status'          => $order->status,
                    'driver_id'       => $order->driver_id,
                    'order_type'      => $order->order_type,
                    // 'delivery_fee' => number_format((float) ($order->total_amount ?? 0), 2, '.', ''),
                    // 'cod_amount'   => number_format((float) ($order->cod_amount ?? 0), 2, '.', ''),
                    'total_amount' => number_format(
                        (float) (($order->total_amount ?? 0) + ($order->cod_amount ?? 0)),
                        2,
                        '.',
                        ''
                    ),

                    // 'created_at' => $order->created_at,
                    // 'updated_at' => $order->updated_at,
                    'created_at' => $order->created_at
                        ->timezone('America/New_York')
                        ->format('Y-m-d h:i A'),

                    'updated_at' => $order->updated_at
                        ->timezone('America/New_York')
                        ->format('Y-m-d h:i A'),

                ];
            });


        if ($orders->isEmpty()) {
            return response()->json([
                'status'  => true,
                'message' => 'No active orders found for this driver',
                'data'    => [],
            ]);
        }
        return response()->json([
            'status'  => true,
            'message' => 'Order fetched successfully',
            'data'    => $orders,
        ]);
    }
}
