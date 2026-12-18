<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\RecurringRoute;
use App\Models\Facilitie;
use Carbon\Carbon;
use App\Models\Setting;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;


class ProcessRecurringRoutesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }


    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earth = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a =
            sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) *
            sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earth * $c, 2);
    }

    private function calculatePrice(float $distance, Setting $setting): array
    {
        $config = is_array($setting->pricing_config)
            ? $setting->pricing_config
            : json_decode($setting->pricing_config ?? '[]', true);

        $price = 0;
        $baseFare = 0;
        $ratePerKm = 0;
        $fuelCharge = 0;

        if ($setting->pricing_type === 'FIXED') {
            $price = (float) ($config['rate'] ?? 0);
            $baseFare = $price;
        }

        if ($setting->pricing_type === 'DISTANCE') {
            foreach ($config['slabs'] ?? [] as $slab) {
                $from = (float) ($slab['from_distance'] ?? 0);
                $to = (float) ($slab['to_distance'] ?? 0);

                if ($distance >= $from && $distance <= $to) {
                    $price = (float) ($slab['rate'] ?? 0);
                    $baseFare = $price;
                    break;
                }
            }
        }

        if ($setting->pricing_type === 'INCREMENTAL') {
            $baseDistance = (float) ($config['base_distance'] ?? 0);
            $baseFare = (float) ($config['base_rate'] ?? 0);
            $ratePerKm = (float) ($config['extra_rate_per_km'] ?? 0);

            if ($distance <= $baseDistance) {
                $price = $baseFare;
            } else {
                $price = $baseFare + (($distance - $baseDistance) * $ratePerKm);
            }
        }

        $totalAmount = round($price, 2);
        $driverPercent = (float) ($setting->driver_percent ?? 0);
        $driverAmount = $driverPercent > 0
            ? round(($totalAmount * $driverPercent) / 100, 2)
            : $totalAmount;
        $commissionAmount = round($totalAmount - $driverAmount, 2);

        return [
            'base_fare' => round($baseFare, 2),
            'rate_per_km' => round($ratePerKm, 2),
            'fuel_surcharge' => round($fuelCharge, 2),
            'total_amount' => $totalAmount,
            'commission_amount' => $commissionAmount,
            'driver_amount' => $driverAmount,
            'pricing_type' => $setting->pricing_type,
        ];
    }

    public function handle(): void
    {
        Log::info('🚀 ProcessRecurringRoutesJob Started');

        $today = Carbon::today()->toDateString();
        $time  = Carbon::now()->format('H:i:s');

        Log::info('🕒 Current Check Time', [
            'today' => $today,
            'time'  => $time
        ]);

        // ==========================================
        // FIND TODAY DUE ROUTES
        // ==========================================
        $routes = RecurringRoute::where('status', 'active')
            ->whereDate('next_run_date', $today)
            ->whereTime('pickup_time', '<=', $time)
            ->get();

        Log::info('📋 Routes Found', [
            'count' => $routes->count()
        ]);

        foreach ($routes as $route) {

            Log::info('➡ Processing Route', [
                'route_id' => $route->id,
                'facility_id' => $route->facility_id
            ]);

            // ==========================================
            // FACILITY DATA
            // ==========================================
            $facility = Facilitie::find($route->facility_id);

            if (!$facility) {
                Log::warning('❌ Facility Not Found', [
                    'facility_id' => $route->facility_id
                ]);
                continue;
            }

            Log::info('🏥 Facility Loaded', [
                'facility_name' => $facility->name,
                'address'       => $facility->address
            ]);

            $pickupAddress = $facility->address;
            $pickupLat     = $facility->latitude;
            $pickupLng     = $facility->longitude;

            $dropAddress = $route->drop_location;
            $dropLat     = $route->latitude;
            $dropLng     = $route->longitude;

            Log::info('📍 Pickup / Drop', [
                'pickup' => $pickupAddress,
                'drop'   => $dropAddress
            ]);

            // ==========================================
            // DISTANCE CALCULATE
            // ==========================================
            $distance = $this->calculateDistance(
                $pickupLat,
                $pickupLng,
                $dropLat,
                $dropLng
            );

            Log::info('📏 Distance Calculated', [
                'distance_km' => $distance
            ]);

            // ==========================================
            // PRICE SETTING
            // ==========================================
            $setting = Setting::latest()->first();

            if (!$setting) {
                Log::warning('❌ Pricing Setting Not Found');
                continue;
            }

            $price = $this->calculatePrice((float) $distance, $setting);

            $baseFare = $price['base_fare'];
            $ratePerKm = $price['rate_per_km'];
            $fuelCharge = $price['fuel_surcharge'];
            $totalAmount = $price['total_amount'];
            $commissionAmount = $price['commission_amount'];
            $driverAmount = $price['driver_amount'];

            Log::info('💰 Pricing Calculated', [
                'pricing_type' => $price['pricing_type'],
                'base_fare'   => $baseFare,
                'rate_per_km' => $ratePerKm,
                'fuel'        => $fuelCharge,
                'total'       => $totalAmount,
                'driver_amount' => $driverAmount,
                'commission_amount' => $commissionAmount,
            ]);

            $order = Order::create([
                'order_number'        => Order::generateOrderNumber(),

                'pickup_facility_id'  => $facility->id,
                'pickup_address'      => $pickupAddress,
                'pickup_datetime'     => now(),
                'pickup_lat'          => $pickupLat,
                'pickup_lng'          => $pickupLng,

                'dropoff_address'     => $dropAddress,
                'dropoff_lat'         => $dropLat,
                'dropoff_lng'         => $dropLng,

                'temperature_option_id' => null,
                'package_count'       => 1,

                'distance'           => $distance,
                'base_fare'          => $baseFare,
                'rate_per_km'        => $ratePerKm,
                'fuel_surcharge'     => $fuelCharge,
                'total_amount'       => $totalAmount,
                // 'commission_amount'  => $commissionAmount,
                // 'driver_amount'      => $driverAmount,

                // 'status'             => 'Pending',
                'status' => Order::STATUS_PENDING,
                'pickup'             => 0,
                'placed_by'          => 'system',
                'order_type'         => 'prepaid',
                'cod_amount'         => 0,
                'notes'              => 'Auto created from recurring route #' . $route->id,
            ]);

            Log::info('✅ Order Created Successfully', [
                'order_id'      => $order->id,
                'order_number'  => $order->order_number
            ]);

            Invoice::create([
                'invoice_number' =>
                    'INV-' . date('Ymd') . '-' . str_pad($order->id, 4, '0', STR_PAD_LEFT),
                'order_id' => $order->id,
                'customer_name' => $facility->name ?? 'Recurring Route Customer',
                'pickup_address' => $order->pickup_address,
                'dropoff_address' => $order->dropoff_address,
                'parcel_type' => optional($order->itemType)->name ?? 'Recurring Route',
                'delivery_datetime' => $order->delivery_datetime,
                'amount' => $order->total_amount,
                'status' => 'Paid',
            ]);

            Log::info('🧾 Prepaid Invoice Created', [
                'order_id' => $order->id,
                'amount' => $order->total_amount,
            ]);

           
            AssignNearestDriverJob::dispatch($order->id);

            Log::info('🚚 Driver Assign Job Dispatched', [
                'order_id' => $order->id
            ]);

          
            $route->next_run_date = Carbon::parse($route->next_run_date)->addDay();
            $route->save();

            Log::info('📅 Next Run Updated', [
                'route_id' => $route->id,
                'next_run_date' => $route->next_run_date
            ]);
        }

        Log::info('✅ ProcessRecurringRoutesJob Completed');
    }
}
