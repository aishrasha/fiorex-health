<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Order;
use App\Models\OrderActivity;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;



class DriverController extends Controller
{

    public function driver()
    {

        $drivers = Driver::with(['vehicle', 'orders'])->get();

        $vehicles = Vehicle::whereNull('assigned_driver_id')->get();

        $orders = Order::with('driver')->get();

        return view('web_pages.driver', compact('drivers', 'vehicles', 'orders'));
    }

    public function driverDetails($id)
    {
        $driver = Driver::with('vehicle')->findOrFail($id);

        return view('web_pages.driver-details', compact('driver'));
    }

    public function addDriver()
    {
        // $vehicles = Vehicle::where('status', 'active')->get();
        $vehicles = Vehicle::whereNull('assigned_driver_id')
            ->where('status', 'active')
            ->orderBy('vehicle_type')
            ->get();
        $countries = Country::orderBy('name')->get();

        return view('web_pages.add-driver', compact('vehicles', 'countries'));
    }

    public function edit($id)
    {
        $driver   = Driver::findOrFail($id);
        // $vehicles = Vehicle::where('status', 'active')->get();
        // $vehicles = Vehicle::whereNull('assigned_driver_id')
        //     ->where('status', 'active')
        //     ->orderBy('vehicle_type')
        //     ->get();
        $vehicles = Vehicle::where(function ($query) use ($driver) {

            $query->whereNull('assigned_driver_id')
                ->orWhere('assigned_driver_id', $driver->id);
        })
            ->where('status', 'active')
            ->orderBy('vehicle_type')
            ->get();

        $countries = Country::orderBy('name')->get();
        $states = State::where('country_id', $driver->country_id)->get();
        $cities = City::where('state_id', $driver->state_id)->get();
        $orderTypes = $driver->order_type ?? [];
        $codLimit = $driver->cod_limit;
        return view('web_pages.edit-driver', compact('driver', 'vehicles', 'countries', 'states', 'cities', 'orderTypes', 'codLimit'));
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            Log::info('Incoming Driver Request', $request->all());

            //  $request->merge([
            //     'valid_license'      => 'yes',
            //     'license_number'     => 'DL042011016543',
            //     'license_expiration' => '2030-03-27',
            // ]);

            // ⭐ VALIDATION
            $request->validate([
                'first_name'             => 'required|string',
                'last_name'              => 'required|string',
                'primary_phone'          => 'required|string',
                'email'                  => 'required|email|unique:users,email|unique:drivers,email',
                'address_line1'          => 'required|string',
                'zip'                    => 'nullable|string',
                'valid_license'          => 'required|string',
                'license_number'     => 'required_if:valid_license,yes|nullable|string',
                'license_expiration' => 'required_if:valid_license,yes|nullable|date|after:today',
                'vehicle_id'             => 'nullable|exists:vehicles,id',
                'salary_type'            => 'required|in:per_order,monthly',
                'order_type'         => 'required|array',
                'order_type.*'       => 'in:cod,prepaid',
                'cod_limit'          => 'nullable|numeric|min:0',
                'profile_picture'        => 'nullable|image|mimes:jpg,jpeg,png',
                'license_picture'        => 'nullable|image|mimes:jpg,jpeg,png',
            ]);

            // ⭐ 1. Create USER
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'email'      => $request->email,
                'password'   => bcrypt($request->password),
                'role'       => 'driver',
            ]);

            $lastDriver = Driver::latest('id')->first();

            if ($lastDriver && $lastDriver->driver_code) {
                $number = (int) str_replace('DR-', '', $lastDriver->driver_code);
                $newNumber = $number + 1;
            } else {
                $newNumber = 1;
            }

            $driverCode = 'DR-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            // ⭐ 2. Upload files

            $profilePicture = $request->file('profile_picture')
                ? $request->file('profile_picture')->store('drivers', 'public')
                : null;

            $licensePicture = null;
            if ($request->valid_license === 'yes' && $request->hasFile('license_picture')) {
                $licensePicture = $request->file('license_picture')->store('licenses', 'public');
            }

            $monthlySalary = null;

            if ($request->salary_type === 'monthly') {
                $monthlySalary = 25000;
            }

            // ⭐ 3. Create DRIVER
            $driver = Driver::create([
                'driver_code'         => $driverCode,
                'user_id'                => $user->id,
                'first_name'             => $request->first_name,
                'last_name'              => $request->last_name,
                'primary_phone'          => $request->primary_phone,
                'country_code'  => $request->country_code,
                'email'                  => $request->email,
                'address_line1'          => $request->address_line1,
                'country_id'             => $request->country_id,
                'state_id'               => $request->state_id,
                'city_id'                => $request->city_id,
                'zip'                    => $request->zip,
                'valid_license'          => $request->valid_license,
                'license_number'     => $request->valid_license === 'yes'
                    ? $request->license_number
                    : null,
                'license_expiration' => $request->valid_license === 'yes'
                    ? $request->license_expiration
                    : null,

                'license_picture'    => $licensePicture,
                'profile_picture'    => $profilePicture,
                'vehicle_id'             => $request->vehicle_id,
                'salary_type'            => $request->salary_type,
                'monthly_salary'    => $monthlySalary,
                'order_type'         => $request->order_type,
                'cod_limit'          => in_array('cod', $request->order_type)
                    ? ($request->cod_limit ?? 500)
                    : 0,
                // ✅ defaults (IMPORTANT)
                'status'                 => 'Activation Required',
                // 'status'                 =>$request->status,
                'is_online'         => 0,
                'available_status'  => 0,
            ]);




            // ⭐ 4. Assign vehicle
            if ($request->filled('vehicle_id')) {
                $vehicle = Vehicle::find($request->vehicle_id);
                if ($vehicle) {
                    $vehicle->assigned_driver_id = $driver->id;
                    $vehicle->save();
                }
            }

            DB::commit();

            return redirect()
                ->route('drivers')
                ->with('success', 'Driver added successfully!');
        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Driver creation failed', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return back()->withErrors([
                'error' => $e->getMessage()
            ])->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        Log::info($request->all());
        $driver = Driver::findOrFail($id);
        $user   = $driver->user; // linked user

        // ⭐ VALIDATION (update rules)
        $request->validate([
            'first_name'             => 'required|string',
            'last_name'              => 'required|string',
            'primary_phone'          => 'required|string',
            'email'                  => 'required|email|unique:users,email,' . $user->id,
            'address_line1'          => 'required|string',
            'zip'                    => 'nullable|string',
            'valid_license'     => 'required|in:yes,no',
            'license_number'     => 'required_if:valid_license,yes|nullable|string',
            'license_expiration' => 'required_if:valid_license,yes|nullable|date|after:today',
            'vehicle_id'             => 'nullable|exists:vehicles,id',
            'profile_picture'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'license_picture'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'zone_id'                => 'nullable|exists:zones,id',
            'order_type'         => 'required|array',
            'order_type.*'       => 'in:cod,prepaid',
            'cod_limit'          => 'nullable|numeric|min:0',
            'password' =>
            'nullable|string|min:8|max:15|confirmed',

            'password_confirmation' =>
            'nullable|required_with:password',
            // 'password'           => 'nullable|string|min:8|confirmed',
        ]);

        // ⭐ UPDATE USER TABLE
        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            // 'password'    => bcrypt($request->password),
            'password'   => !empty($request->password)
                ? bcrypt($request->password)
                : $user->password,
        ]);

        // ⭐ HANDLE IMAGE UPLOADS
        if ($request->hasFile('profile_picture')) {
            if ($driver->profile_picture) {
                Storage::disk('public')->delete($driver->profile_picture);
            }
            $driver->profile_picture = $request->file('profile_picture')->store('drivers', 'public');
        }
        $licensePicture = $driver->license_picture;

        // ✅ LICENSE IMAGE
        if ($request->valid_license === 'yes' && $request->hasFile('license_picture')) {

            if ($driver->license_picture) {
                Storage::disk('public')->delete($driver->license_picture);
            }

            $licensePicture = $request->file('license_picture')
                ->store('licenses', 'public');
        }

        // ❌ CLEAR LICENSE DATA IF NO
        if ($request->valid_license === 'no') {

            if ($driver->license_picture) {
                Storage::disk('public')->delete($driver->license_picture);
            }

            $licensePicture = null;

            $driver->license_number     = null;
            $driver->license_expiration = null;
        }

        $monthlySalary = null;

        if ($request->salary_type === 'monthly') {
            $monthlySalary = 25000;
        }

        // ⭐ UPDATE DRIVER FIELDS
        $driver->update([
            'first_name'             => $request->first_name,
            'last_name'              => $request->last_name,
            'primary_phone'          => $request->primary_phone,
            'country_code'  => $request->country_code,

            'email'                  => $request->email,
            'address_line1'          => $request->address_line1,
            'country_id'    => $request->country_id,
            'state_id'      => $request->state_id,
            'city_id'       => $request->city_id,
            'zip'                    => $request->zip,
            'valid_license'          => $request->valid_license,
            'license_number'     => $request->valid_license === 'yes'
                ? $request->license_number
                : null,

            'license_expiration' => $request->valid_license === 'yes'
                ? $request->license_expiration
                : null,
            'vehicle_id'             => $request->vehicle_id,
            'salary_type'            => $request->salary_type,
            'order_type'         => $request->order_type,
            'cod_limit'          => in_array('cod', $request->order_type)
                ? ($request->cod_limit ?? 500)
                : 0,
            'license_picture' => $licensePicture,
            // ✅ defaults (IMPORTANT)
            // 'status'                 => 'Available',
            // // 'status'                 =>$request->status,
            // 'is_online'              => 0,
            // 'available_status'       => 1,
        ]);



        // if ($request->vehicle_id) {
        //     Vehicle::where('id', $request->vehicle_id)
        //         ->update(['assigned_driver_id' => $driver->id]);
        // }

        Vehicle::where('assigned_driver_id', $driver->id)
            ->update([
                'assigned_driver_id' => null
            ]);

        // ASSIGN NEW VEHICLE
        if ($request->vehicle_id) {

            Vehicle::where('id', $request->vehicle_id)
                ->update([
                    'assigned_driver_id' => $driver->id
                ]);
        }

        return redirect()->route('drivers')->with('success', 'Driver updated successfully!');
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $driver = Driver::findOrFail($id);

            // Delete related user first
            if ($driver->user) {
                $driver->user->delete();
            }

            // Delete driver
            $driver->delete();

            DB::commit();

            return back()->with('success', 'Driver deleted successfully.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Something went wrong.');
        }
    }

    public function assignOrderModalData($driverId)
    {
        $driver = Driver::findOrFail($driverId);

        // Orders that are unassigned OR assigned to this driver
        $orders = Order::whereNull('driver_id')
            ->orWhere('driver_id', $driverId)
            ->get();

        return response()->json([
            'driver' => $driver,
            'orders' => $orders,
        ]);
    }


    // public function assignOrder(Request $request, $orderNumber)
    // {
    //     Log::info('Driver assigned request', $request->all());

    //     $request->validate([
    //         'driver_id' => 'required|exists:drivers,id',
    //     ]);

    //     $order = Order::where('order_number', $orderNumber)->firstOrFail();

    //     // =========================================
    //     // GET DRIVER
    //     // =========================================
    //     $driver = Driver::with('user')
    //         ->findOrFail($request->driver_id);

    //     // =========================================
    //     // DRIVER ORDER TYPES
    //     // =========================================
    //     $driverTypes = $driver->order_type ?? [];

    //     // if stored as json string
    //     if (is_string($driverTypes)) {
    //         $driverTypes = json_decode($driverTypes, true);
    //     }

    //     $driverTypes = array_map('strtolower', $driverTypes);

    //     // ORDER TYPE
    //     $orderType = strtolower($order->order_type ?? '');

    //     // =========================================
    //     // VALIDATION
    //     // =========================================
    //     if (!in_array($orderType, $driverTypes)) {

    //         return redirect()
    //             ->back()
    //             ->with(
    //                 'error',
    //                 'Driver does not support this order type. Please assign another driver.'
    //             );
    //     }


    //     $order->driver_id = $request->driver_id;
    //     $order->status = 2; // Assigned
    //     $order->save();

    //     /* ================= SEND NOTIFICATION ================= */
    //     $driver = Driver::with('user')->find($request->driver_id);

    //     if ($driver && $driver->fcm_token) {
    //         Log::info('Preparing notification for assigned driver', [
    //             'driver_id' => $driver->id,
    //             'driver_name' => optional($driver->user)->first_name,
    //             'fcm_token' => $driver->fcm_token,
    //             'order_number' => $order->order_number,
    //         ]);

    //         $fcm = new FcmService();

    //         $fcm->sendToToken(
    //             $driver->fcm_token,
    //             '🚚 Order Assigned',
    //             'Admin has assigned you Order #' . $order->order_number,
    //             [
    //                 'push_type' => 'Driver Assigned',
    //                 // 'order_id'     => $order->id,
    //                 'order_number' => $order->order_number,
    //                 'assigned_by' => 'admin',
    //             ]
    //         );
    //     }

    //     Log::info('Driver assigned successfully', [
    //         'order_number' => $orderNumber,
    //         'driver_id' => $request->driver_id,
    //     ]);

    //     return redirect()
    //         ->back()
    //         ->with('success', 'Driver assigned successfully');
    // }

    public function assignOrder(Request $request, $orderNumber)
    {
        Log::info('Driver assigned request', $request->all());

        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
        ]);

        // =========================================
        // GET ORDER
        // =========================================
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        Log::info('Order found', [
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
            'order_type'   => $order->order_type,
        ]);

        // =========================================
        // GET DRIVER
        // =========================================
        $driver = Driver::with('user')->findOrFail($request->driver_id);

        Log::info('Driver found', [
            'driver_id'   => $driver->id,
            'driver_name' => optional($driver->user)->first_name,
            'order_types' => $driver->order_type,
            'fcm_token'   => $driver->fcm_token,
        ]);

        // =========================================
        // DRIVER ORDER TYPES
        // =========================================
        $driverTypes = $driver->order_type ?? [];

        // IF STORED AS JSON STRING
        if (is_string($driverTypes)) {
            $driverTypes = json_decode($driverTypes, true);
        }

        $driverTypes = array_map('strtolower', $driverTypes);

        // =========================================
        // ORDER TYPE
        // =========================================
        $orderType = strtolower($order->order_type ?? '');

        Log::info('Checking order type compatibility', [
            'order_type'   => $orderType,
            'driver_types' => $driverTypes,
        ]);

        // =========================================
        // VALIDATION
        // =========================================
        if (!in_array($orderType, $driverTypes)) {

            Log::error('Driver does not support this order type', [
                'order_type'   => $orderType,
                'driver_types' => $driverTypes,
            ]);

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Driver does not support this order type. Please assign another driver.'
                );
        }

        // =========================================
        // ASSIGN DRIVER
        // =========================================
        $order->driver_id = $request->driver_id;
        $order->status = 2; // Assigned
        $order->save();

        Log::info('Driver assigned successfully in order', [
            'order_number' => $order->order_number,
            'driver_id'    => $request->driver_id,
        ]);

        // =========================================
        // SEND NOTIFICATION
        // =========================================
        try {

            $driver = Driver::with('user')->find($request->driver_id);

            Log::info('Driver fetched again for notification', [
                'driver_data' => $driver
            ]);

            // =========================================
            // CHECK DRIVER
            // =========================================
            if (!$driver) {

                Log::error('Driver not found while sending notification');
            } elseif (!$driver->fcm_token) {

                Log::error('FCM token missing', [
                    'driver_id' => $driver->id
                ]);
            } else {

                Log::info('Preparing notification', [
                    'driver_id'    => $driver->id,
                    'driver_name'  => optional($driver->user)->first_name,
                    'fcm_token'    => $driver->fcm_token,
                    'order_number' => $order->order_number,
                ]);

                // =========================================
                // SEND FIREBASE PUSH
                // =========================================
                $fcm = new FcmService();

                Log::info('Calling FCM Service');

                $response = $fcm->sendToToken(
                    $driver->fcm_token,
                    '🚚 Order Assigned',
                    'Admin has assigned you Order #' . $order->order_number,
                    [
                        'push_type'   => 'Driver Assigned',
                        'order_number' => $order->order_number,
                        'assigned_by' => 'admin',
                    ]
                );

                Log::info('FCM notification sent successfully', [
                    'response' => $response
                ]);
            }
        } catch (\Exception $e) {

            Log::error('FCM Notification Error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);
        }

        // =========================================
        // FINAL SUCCESS
        // =========================================
        return redirect()
            ->back()
            ->with('success', 'Driver assigned successfully');
    }



    public function toggleStatus($id)
    {
        $driver = Driver::find($id);

        if (!$driver) {
            return redirect()->back()->with('error', 'Driver not found.');
        }

        // Toggle logic
        if ($driver->status === 'active' || $driver->status === 'Available') {
            $driver->status = 'inactive';
            $message = 'Driver deactivated successfully.';
        } else {
            $driver->status = 'active';
            $message = 'Driver activated successfully.';
        }

        $driver->save();

        return redirect()->back()->with('success', $message);
    }


    public function inactive($id)
    {
        $driver = Driver::findOrFail($id);

        $driver->status = 'Unavailable'; // ✅ FIXED
        $driver->available_status = 0;
        $driver->save();

        return back()->with('success', 'Driver has been Inactive successfully');
    }

    public function active($id)
    {
        $driver = Driver::findOrFail($id);

        $driver->status = 'Available'; // ✅ FIXED
        $driver->available_status = 1;
        $driver->save();

        return back()->with('success', 'Driver has been activated successfully');
    }

    public function checkEmail(Request $request)
    {
        $exists = User::where('email', $request->email)
            ->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }
}
