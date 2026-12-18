<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderActivity;
use Carbon\Carbon;
use App\Models\Facilitie;
use App\Models\Location;


class OrderTemplate extends Controller
{
    // public function ordertemplate()
    // {
    //     $orders = Order::with(['driver', 'service'])
    //         ->whereIn('status', [
    //             'Driver Assigned',
    //             'Accepted',
    //             'Picked Up',
    //             'In Transit',
    //             'On Going'
    //         ])
    //         ->latest()
    //         ->get();

    //     foreach ($orders as $order) {

    //         // ❌ If Pending → no ETA
    //         if ($order->status == 'Pending') {
    //             $order->eta = '---';
    //             continue;
    //         }

    //         $start = Carbon::parse($order->created_at);

    //         // Get completed time
    //         $completed = OrderActivity::where('order_id', $order->id)
    //             ->where('status', 'Completed')
    //             ->value('activity_time');

    //         // Decide end time
    //         $end = $completed
    //             ? Carbon::parse($completed)
    //             : now(); // running only for active orders

    //         $seconds = $start->diffInSeconds($end);

    //         $minutes = floor($seconds / 60);
    //         $remainingSeconds = $seconds % 60;

    //         // Format
    //         if ($minutes > 0) {
    //             $order->eta = $minutes . ' min ' . $remainingSeconds . ' sec';
    //         } else {
    //             $order->eta = $remainingSeconds . ' sec';
    //         }

    //         // Running label only if not completed
    //         if (!$completed) {
    //             $order->eta .= ' (Running)';
    //         }
    //     }

    //     $facilities = Facilitie::all();
    //     return view('web_pages/order-templates', compact('orders', 'facilities'));
    // }

    public function ordertemplate()
{
    $orders = Order::with([
        'driver',
        'service',
        'activities',
        'pickupFacility',
        'dropoffFacility',
        'temperature',
    ])

        ->whereIn('status', [

            Order::STATUS_ASSIGNED,
            Order::STATUS_ARRIVED_PICKUP,
            Order::STATUS_PICKED,
            Order::STATUS_IN_TRANSIT,
            Order::STATUS_ARRIVED_DROP,
        ])

        ->latest()
        ->get();

    foreach ($orders as $order) {

        // Pending / Created
        if ($order->status == Order::STATUS_PENDING) {

            $order->eta = '---';
            continue;
        }

        $start = Carbon::parse($order->created_at);

        // Completed time
        $completed = OrderActivity::where('order_id', $order->id)

            ->where('status', Order::STATUS_COMPLETED)

            ->value('activity_time');

        // End time
        $end = $completed
            ? Carbon::parse($completed)
            : now();

        $seconds = $start->diffInSeconds($end);

        $minutes = floor($seconds / 60);

        $remainingSeconds = $seconds % 60;

        // Format ETA
        if ($minutes > 0) {

            $order->eta =
                $minutes . ' min ' .
                $remainingSeconds . ' sec';

        } else {

            $order->eta =
                $remainingSeconds . ' sec';
        }

        // Running label
        if (!$completed) {

            $order->eta .= ' (Running)';
        }

        $order->driver_location = $order->driver_id
            ? Location::where('driver_id', $order->driver_id)->first()
            : null;
    }

    $facilities = Facilitie::all();

    return view(
        'web_pages/order-templates',
        compact('orders', 'facilities')
    );
}
}
