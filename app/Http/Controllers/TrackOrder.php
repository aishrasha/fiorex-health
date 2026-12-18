<?php
namespace App\Http\Controllers;
use App\Models\Order;


class TrackOrder extends Controller
{
    public function trackorder()
    {
        $orders = Order::with(['driver', 'activities'])->where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();

        return view('web_pages/track-order', compact('orders'));
    }
}
