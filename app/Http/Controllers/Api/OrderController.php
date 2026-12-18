<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TransactionLog;
use App\Models\Location;
use App\Models\Alert;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Driver;
use App\Models\OrderActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function apiUpdateStatus(Request $request, string $orderNumber)
    {
        Log::info('========== API UPDATE STATUS START ==========');

        // ================= AUTH CHECK =================
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

        // ================= VALIDATION =================
        $validator = Validator::make($request->all(), [
            'status'    => 'required|integer|in:' . implode(',', array_keys(Order::STATUS)),
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'notes'     => 'nullable|string',

            // EXTRA FIELDS
            'signature_image'      => 'nullable',
            'recipient_image'      => 'nullable',
            'delivery_temperature' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // ================= FETCH ORDER =================
        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        // ================= STATUS CHECK =================
        // ❌ Cancelled removed
        if ($order->status == Order::STATUS_COMPLETED) {
            return response()->json([
                'success' => false,
                'message' => 'Order already completed',
            ], 400);
        }

        $driverId = $order->driver_id;

        // ================= DELIVERED =================
        if ((int)$request->status === Order::STATUS_DELIVERED) {

            if ($order->signature_required && empty($request->signature_image)) {
                return response()->json(['success' => false, 'message' => 'Signature required'], 400);
            }

            if ($order->photo_required && empty($request->recipient_image)) {
                return response()->json(['success' => false, 'message' => 'Recipient image required'], 400);
            }

            if ($order->temperature_required && empty($request->delivery_temperature)) {
                return response()->json(['success' => false, 'message' => 'Temperature required'], 400);
            }

            // if ($request->hasFile('signature_image')) {
            //     $order->signature_image = $request->file('signature_image')->store('orders/signature', 'public');
            // }

            if (!empty($request->signature_image)) {

                $image = $request->signature_image;

                // REMOVE BASE64 HEADER
                $image = preg_replace(
                    '#^data:image/\w+;base64,#i',
                    '',
                    $image
                );

                // DECODE
                $imageData = base64_decode($image);

                if ($imageData !== false) {

                    // FILE NAME
                    $fileName =
                        'signature_' .
                        time() .
                        '.png';

                    // STORAGE PATH
                    $path =
                        'orders/signature/' .
                        $fileName;

                    // SAVE IMAGE
                    Storage::disk('public')
                        ->put($path, $imageData);

                    // STORE PATH IN DB
                    $order->signature_image = $path;
                }
            }

            if ($request->hasFile('recipient_image')) {
                $order->recipient_image = $request->file('recipient_image')->store('orders/recipient', 'public');
            }

            $order->delivery_temperature = $request->delivery_temperature;
            $order->delivered_at = now();
        }

        // ================= UPDATE STATUS =================
        $order->status = $request->status;
        $order->save();

        // ================= ACTIVITY =================
        $activity = OrderActivity::create([
            'order_id' => $order->id,
            'status'   => $request->status,
            'notes'    => $request->notes,
            'location' => json_encode([
                'lat' => $request->latitude,
                'lng' => $request->longitude,
            ]),
            'activity_time' => now(),
        ]);

        // ================= DRIVER LOCATION =================
        if ($driverId) {
            Location::updateOrCreate(
                ['driver_id' => $driverId],
                [
                    'latitude'  => $request->latitude,
                    'longitude' => $request->longitude,
                ]
            );
        }


        // DELIVERY COMPLETE
        if ($request->status == Order::STATUS_DELIVERED) {

            Alert::create([

                'order_id' => $order->id,

                'user_id' => $order->user_id,

                'type' => 'delivery_complete',

                'title' => 'Delivery Completed',

                'message' =>
                'Order #' . $order->id .
                    ' delivered successfully.',

                'is_read' => 0,
            ]);
        }

        // TEMPERATURE BREACH
        if (
            !empty($request->delivery_temperature)
            &&
            $request->delivery_temperature > 8
        ) {

            Alert::create([

                'order_id' => $order->id,

                'user_id' => $order->user_id,

                'type' => 'temperature_breach',

                'title' => 'Temperature Breach',

                'message' =>
                'Temperature exceeded safe limit for Order #' .
                    $order->id,

                'is_read' => 0,
            ]);
        }

        // DELAY ALERT
        if ($request->status == Order::STATUS_COMPLETED) {

            $minutesTaken =
                $order->created_at->diffInMinutes(now());

            // MORE THAN 30 MINUTES
            if ($minutesTaken > 30) {

                Alert::create([

                    'order_id' => $order->id,

                    'user_id' => $order->user_id,

                    'type' => 'delay_alert',

                    'title' => 'Delivery Delayed',

                    'message' =>
                    'Order #' . $order->id .
                        ' took ' . $minutesTaken .
                        ' minutes to complete.',

                    'is_read' => 0,
                ]);
            }
        }


        // ==================================================
        // 🔥 COMPLETED STATUS (SETTING BASED PRICING)
        // ==================================================
        if ($request->status == Order::STATUS_COMPLETED && $driverId) {

            $driver = Driver::find($driverId);

            if ($driver) {

                $distance = (float) $order->distance;

                // GET SETTING
                $setting = \App\Models\Setting::latest()->first();

                $config = is_array($setting->price)
                    ? $setting->price
                    : json_decode($setting->price, true);

                $totalAmount = 0;

                // PRICING LOGIC
                switch ($setting->pricing_type) {

                    case 'FIXED':
                        $totalAmount = $config['rate'] ?? 0;
                        break;

                    case 'DISTANCE':
                        foreach ($config['slabs'] ?? [] as $slab) {
                            if ($distance >= $slab['from_distance'] && $distance <= $slab['to_distance']) {
                                $totalAmount = $slab['rate'];
                                break;
                            }
                        }
                        break;

                    case 'INCREMENTAL':
                        $baseDistance = $config['base_distance'] ?? 0;
                        $baseRate     = $config['base_rate'] ?? 0;
                        $extraRate    = $config['extra_rate_per_km'] ?? 0;

                        if ($distance <= $baseDistance) {
                            $totalAmount = $baseRate;
                        } else {
                            $extraKm = $distance - $baseDistance;
                            $totalAmount = $baseRate + ($extraKm * $extraRate);
                        }
                        break;
                }

                // DRIVER %
                $driverAmount =
                    ($totalAmount * $setting->driver_percent) / 100;

                // CREDIT DRIVER
                if ($driverAmount > 0 && $driver->salary_type === 'per_order') {
                    $driver->increment('wallet', $driverAmount);
                }

                if (strtolower($order->order_type) === 'cod') {

                    // ✅ USE TOTAL AMOUNT
                    $codAmount = (float) $order->total_amount;

                    if ($codAmount > 0) {

                        // 🔐 prevent duplicate COD entry
                        $exists = TransactionLog::where('order_id', $order->id)
                            ->where('type', 'cod')
                            ->exists();

                        if (!$exists) {

                            TransactionLog::create([
                                'order_id'  => $order->id,
                                'amount'    => $codAmount,
                                'earning'   => $driverAmount,
                                'driver_id' => $driver->id,
                                'type'      => 'cod',
                                'status'    => 0,
                            ]);

                            // 🔥 IMPORTANT: update cod_collected
                            $driver->increment('cod_collected', $codAmount);

                            Log::info('COD collected updated', [
                                'driver_id' => $driver->id,
                                'amount'    => $codAmount,
                                'total_cod' => $driver->fresh()->cod_collected
                            ]);
                        }
                    }
                } else {

                    $amount = (float) $totalAmount;

                    if ($amount > 0) {

                        // 🔐 prevent duplicate prepaid entry
                        $exists = TransactionLog::where('order_id', $order->id)
                            ->where('type', 'prepaid')
                            ->exists();

                        if (!$exists) {

                            TransactionLog::create([
                                'user_id'  => $order->user_id,
                                'order_id' => $order->id,
                                'amount'   => $amount,
                                'earning'  => $driverAmount,
                                'driver_id' => $driver->id,
                                'type'     => 'prepaid',
                                'status'   => 1,
                            ]);

                            Log::info('Prepaid transaction created', [
                                'order_id' => $order->id,
                                'amount'   => $amount
                            ]);
                        }
                    }
                }
            }
        }

        Log::info('========== API UPDATE STATUS END ==========');

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully',
            'data' => [
                'order_number' => $order->order_number,
                'status_code'  => $order->status,
                'status_text'  => $order->status_label,
                'time'         => $activity->activity_time->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}
