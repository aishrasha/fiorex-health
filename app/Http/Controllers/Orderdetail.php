<?php
namespace App\Http\Controllers;
use App\Models\Order;

class Orderdetail extends Controller
{
    public function orderdetail($id)
    {
        $order = Order::with('user')->findOrFail($id);
        return view('web_pages/order-detail', compact('order'));
    }

    // OPTIONAL: Reorder functionality
    public function reorder($id)
    {
        $oldOrder = Order::findOrFail($id);

        $newOrder               = $oldOrder->replicate(); // copy data
        $newOrder->status       = 'pending';
        $newOrder->order_number = 'ORD-' . rand(1000, 9999);
        $newOrder->save();

        return redirect()->route('orders.index')->with('success', 'Order successfully reordered.');
    }
}
