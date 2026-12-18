<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Orders extends Controller
{
    public function orders()
    {
        $user = Auth::user();

        $query = Order::with('driver');

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        // Pending first, then newest
        $orders = $query->orderByRaw("
                CASE WHEN status = 'Pending' THEN 0 ELSE 1 END
            ")
            ->orderBy('created_at', 'desc')
            ->get();

        // $drivers = Driver::where('status', 'available')->get();
        $drivers = Driver::where('status', 'available')
            ->where('available_status', 1)
            ->whereNotNull('license_picture')
            ->where('license_picture', '!=', '')
            ->whereNotNull('license_number')
            ->where('license_number', '!=', '')
            ->whereNotNull('license_expiration')
            ->whereDate('license_expiration', '>', Carbon::today())

            ->get();

        return view('web_pages.orders', compact('orders', 'drivers'));
    }
}
