<?php

namespace App\Jobs;

use App\Models\Driver;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AssignNearestDriverJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $orderId;

    /**
     * Create a new job instance.
     */
    public function __construct($orderId)
    {
        $this->orderId = $orderId;
    }

    private function driverSupportsOrderType(Driver $driver, string $orderType): bool
    {
        $driverTypes = $driver->order_type ?? [];

        if (is_string($driverTypes)) {
            $decoded = json_decode($driverTypes, true);
            $driverTypes = json_last_error() === JSON_ERROR_NONE
                ? $decoded
                : [$driverTypes];
        }

        if (!is_array($driverTypes)) {
            $driverTypes = [];
        }

        $driverTypes = array_map('strtolower', $driverTypes);

        return in_array($orderType, $driverTypes, true);
    }

    public function handle(): void
    {
        $order = Order::find($this->orderId);

        if (!$order) return;

        $orderType = strtolower($order->order_type ?? '');

        if (!in_array($orderType, ['cod', 'prepaid'], true)) {
            Log::warning('Auto assignment skipped: invalid order type', [
                'order_id' => $order->id,
                'order_type' => $order->order_type,
            ]);
            return;
        }

        $drivers = Driver::where('available_status', 1)
            ->where('status', 'available')
            ->get();

        $driver = $drivers->first(function (Driver $driver) use ($orderType) {
            return $this->driverSupportsOrderType($driver, $orderType);
        });

        if (!$driver) {
            Log::warning('Auto assignment skipped: no available driver supports order type', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'order_type' => $orderType,
            ]);
            return;
        }

        // ================= UPDATE ORDER =================
        $order->driver_id = $driver->id;
        $order->status = Order::STATUS_ASSIGNED; // ✅ FIXED (use constant)
        $order->save();

        // ================= SEND NOTIFICATION =================
        if ($driver && $driver->fcm_token) {

            Log::info('Preparing notification for assigned driver (JOB)', [
                'driver_id' => $driver->id,
                'fcm_token' => $driver->fcm_token,
                'order_number' => $order->order_number,
            ]);

            $fcm = app(FcmService::class);

            // ✅ SAME AS YOUR MAIN FUNCTION
            $fcm->sendToToken(
                $driver->fcm_token,
                '🚚 Order Assigned',
                'Admin has assigned you Order #' . $order->order_number,
                [
                    'push_type'    => 'Driver Assigned', // ✅ FIXED
                    'order_number' => $order->order_number,
                    'assigned_by'  => 'system', // or 'admin'
                    'order_type'   => $orderType,
                ]
            );
        }

        Log::info('Auto driver assigned successfully (JOB)', [
            'order_id' => $order->id,
            'driver_id' => $driver->id,
            'order_type' => $orderType,
            'driver_types' => $driver->order_type,
        ]);
    }
}
