<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AssignScheduledOrdersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;
    public $tries = 1;

    public function handle(): void
    {
        Log::info('🚀 AssignScheduledOrdersJob Running');

        // Find scheduled orders whose time reached
        $orders = Order::where('status', 9)
            ->where('pickup_datetime', '<=', now())
            ->get();

        foreach ($orders as $order) {

            Log::info('➡ Processing Scheduled Order', [
                'order_id' => $order->id
            ]);

            // assign nearest active driver
            AssignNearestDriverJob::dispatch($order->id);

            // update status
            $order->status = Order::STATUS_ASSIGNED; // Driver Assigned
            $order->save();
        }

        // Re-run after 1 minute
        self::dispatch()->delay(now()->addMinute());
    }
}