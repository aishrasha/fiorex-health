<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\RecurringRoute;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\State;
use App\Models\Alert;
use App\Models\City;
use App\Models\Location;
use App\Models\Facilitie;
use App\Models\OrderTemperature;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;
use Kreait\Firebase\Firestore;
use Carbon\Carbon;
use App\Models\OrderActivity;

class OrderController extends Controller
{

    public function store(Request $request)
    {
        // ✅ VALIDATION OUTSIDE TRY
        Log::info($request->all());

        $validated = $request->validate(
            [
                'pickup_address'  => 'required|string|max:255',
                'pickup_phone'    => 'nullable|digits_between:8,15',
                'pickup_contact'  => 'nullable|string|max:100',
                'pickup'          => 'required|in:0,1',
                'pickup_datetime' => 'date|required',
                'pickup_country_code' => 'required|string|max:10',
                'dropoff_country_code' => 'required|string|max:10',

                'dropoff_address' => 'required|string|max:255|different:pickup_address',
                'dropoff_phone'   => 'nullable|digits_between:8,15',
                'dropoff_contact' => 'nullable|string|max:100',
                // 'delivery_datetime' => 'nullable|date|after_or_equal:pickup_datetime',

                'package_count'   => 'required|integer|min:1|max:500',

                'item_type_id'          => 'required|exists:order_item_types,id',
                'temperature_option_id' => 'required|exists:order_temperatures,id',
                'industry_id'           => 'required|exists:order_industries,id',
                'service_id'            => 'required|exists:order_services,id',
                // 'delivery_option_id'    => 'required|exists:order_deliveries,id',

                'pickup_facility_id'  => 'required|exists:facilities,id',
                'dropoff_facility_id' => 'required|exists:facilities,id',
                'pickup_department'   => 'required|string|max:255',
                'dropoff_department'  => 'required|string|max:255',
                'contact_name'        => 'nullable|string|max:255',
                'recipient_name'      => 'nullable|string|max:255',

                'distance'      => 'nullable|numeric|min:0',
                'total_amount'  => 'nullable|numeric|min:0',
                'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                //  'order_type' => 'required|in:prepaid,cod',
                // 'cod_amount' => 'required_if:order_type,cod|nullable|numeric|min:1',
            ],

             [

        'pickup_facility_id.required' =>
            'Please select pickup facility.',

        'pickup_department.required' =>
            'Please select pickup department.',

        'pickup_address.required' =>
            'Please enter pickup address.',

        'pickup_phone.digits_between' =>
            'Pickup phone number must be between 8 to 15 digits.',

        'pickup_datetime.required' =>
            'Please select pickup date & time.',

        'industry_id.required' =>
            'Please select industry type.',

        'service_id.required' =>
            'Please select service type.',

        'item_type_id.required' =>
            'Please select specimen type.',

        'temperature_option_id.required' =>
            'Please select temperature option.',

        'package_count.required' =>
            'Please enter package count.',

        'package_count.min' =>
            'Package count must be at least 1.',

        'package_count.max' =>
            'Package count cannot exceed 500.',

        'dropoff_facility_id.required' =>
            'Please select drop-off facility.',

        'dropoff_department.required' =>
            'Please select drop-off department.',

        'dropoff_address.required' =>
            'Please enter drop-off address.',

        'dropoff_phone.digits_between' =>
            'Recipient phone number must be between 8 to 15 digits.',

            'dropoff_address.different' =>
            'Pickup and drop-off address cannot be same. Please change drop-off address.',
             ]
            
        );

        try {

            Log::info('Incoming Order Request:', $request->all());

            $setting = \App\Models\Setting::latest()->first();

            if (!$setting) {
                return back()->with('error', 'Price setting not configured.');
            }

            $distanceCharge =
                $request->distance * $setting->price_per_km;

            $totalAmount =
                $setting->base_fare +
                $distanceCharge +
                $setting->fuel_surcharge;

            if ($totalAmount < $setting->minimum_charge) {
                $totalAmount = $setting->minimum_charge;
            }

            $commissionAmount =
                ($totalAmount * $setting->commission_percent) / 100;

            $driverAmount =
                $totalAmount - $commissionAmount;


            $pickupSteps =
                array_values(array_filter($request->pickup_steps ?? []));

            $dropoffSteps =
                array_values(array_filter($request->dropoff_steps ?? []));


            $attachments = [];

            if ($request->hasFile('attachments')) {

                foreach ($request->file('attachments') as $file) {

                    $attachments[] =
                        $file->store('orders/attachments', 'public');
                }
            }

            $pickupDatetime = Carbon::parse($request->pickup_datetime);
            $status = 0; // Pending default

            // If scheduled future time
            if ($request->pickup == 1 && $pickupDatetime->addMinutes(5)) {
                $status = 9; // Scheduled
            }

            if ($request->service_id == 3) {

                $route = RecurringRoute::where('status', 'active')
                    ->where('facility_id', $request->pickup_facility_id)
                    ->first();

                if ($route) {

                    $pickupDatetime = Carbon::parse(
                        now()->format('Y-m-d') . ' ' . $route->pickup_time
                    );
                }

                $status = 9; // Scheduled
            }

            // $deliveryTime =
            //     Carbon::parse($request->delivery_datetime);

            // if ($deliveryTime <= $pickupDatetime) {
            //     return back()->with(
            //         'error',
            //         'Delivery must be after pickup time'
            //     );
            // }

            // if (
            //     $deliveryTime <=
            //     $pickupDatetime->copy()->addMinutes(30)
            // ) {

            //     return back()->with(
            //         'error',
            //         'Delivery must be at least 30 minutes after pickup'
            //     );
            // }

            $pickupFullPhone = $request->pickup_phone
                ? '+' . $request->pickup_country_code . $request->pickup_phone
                : null;

            $dropoffFullPhone = $request->dropoff_contact
                ? '+' . $request->dropoff_country_code . $request->dropoff_contact
                : null;


            $order = Order::create([

                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'daily_pickup' => $request->boolean('daily_pickup'),

                'pickup_country_code' => $request->pickup_country_code,
                'dropoff_country_code' => $request->dropoff_country_code,

                'pickup_facility_id' => $request->pickup_facility_id,
                'dropoff_facility_id' => $request->dropoff_facility_id,
                'pickup_department' => $request->pickup_department,
                'dropoff_department' => $request->dropoff_department,
                'contact_name' => $request->contact_name,
                'recipient_name' => $request->recipient_name,

                'signature_required' => $request->signature_required,
                'photo_required' => $request->photo_required,
                'temperature_required' => $request->temperature_required,

                'pickup_address' => $request->pickup_address,
                'pickup_phone' => $request->pickup_phone,
                'pickup_contact' => $request->pickup_contact,
                'pickup_datetime' => $pickupDatetime,
                'pickup' => $request->pickup,

                'pickup_steps' => $pickupSteps,

                'item_type_id' => $request->item_type_id,
                'temperature_option_id' => $request->temperature_option_id,
                'package_count' => $request->package_count,

                'dropoff_address' => $request->dropoff_address,
                'dropoff_phone' => $request->dropoff_phone,
                'dropoff_contact' => $request->dropoff_contact,
                'dropoff_steps' => $dropoffSteps,
                // 'delivery_option_id' => $request->delivery_option_id,
                // 'delivery_datetime' => $request->delivery_datetime,

                'industry_id' => $request->industry_id,
                'service_id' => $request->service_id,
                // 'payment_method' => $request->payment_method,
                'order_type' => $request->order_type,
                'cod_amount' => $request->order_type == 'cod'
                    ? $request->cod_amount
                    : 0,

                'placed_by' =>
                auth()->user()->role == 'admin'
                    ? 'admin'
                    : 'user',

                'notes' => $request->notes,
                'attachments' => json_encode($attachments),

                'status' => $status,

                'distance' => $request->distance,

                'base_fare' => $setting->base_fare,
                'rate_per_km' => $setting->price_per_km,
                'fuel_surcharge' => $setting->fuel_surcharge,

                'total_amount' => $request->total_amount ?? $totalAmount,
                'commission_amount' => $commissionAmount,
                'driver_amount' => $driverAmount,

                'pickup_lat' => $request->pickup_lat,
                'pickup_lng' => $request->pickup_lng,
                'dropoff_lat' => $request->dropoff_lat,
                'dropoff_lng' => $request->dropoff_lng,
            ]);


            Invoice::create([
                'invoice_number' =>
                'INV-' . date('Ymd') . '-' .
                    str_pad($order->id, 4, '0', STR_PAD_LEFT),

                'order_id' => $order->id,
                'customer_name' => auth()->user()->name ?? 'Customer',
                'pickup_address' => $order->pickup_address,
                'dropoff_address' => $order->dropoff_address,
                'parcel_type' =>
                optional($order->itemType)->name ?? 'N/A',
                'delivery_datetime' => $order->delivery_datetime,
                'amount' => $order->total_amount,
                // 'status' => 'Pending',
                'status' =>

                strtolower($order->order_type) == 'prepaid'

                    ? 'Paid'

                    : 'Pending',
            ]);


            Alert::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'type' => 'alert',
                'title' => 'New Order Created',
                'message' =>
                'Order #' . $order->id . ' has been created',
                'is_read' => 0
            ]);

            if (

                strtolower($order->order_type)

                == 'cod'

            ) {

                Alert::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'type' => 'invoice_reminder',
                    'title' => 'Invoice Reminder',
                    'message' =>
                    'Payment pending for invoice #' .
                        $order->id,
                    'is_read' => 0
                ]);
            }


            if (

                strtolower($order->order_type)

                == 'prepaid'

            ) {

                Alert::create([

                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'type' => 'billing_alert',
                    'title' => 'Billing Alert',
                    'message' =>
                    'billing generated for order #' .
                        $order->id,

                    'is_read' => 0
                ]);
            }


            return back()->with(
                'success',
                'Order placed successfully 🎉'
            );
        } catch (\Exception $e) {

            Log::error('Order Creation Failed:', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with(
                    'error',
                    $e->getMessage()
                )
                ->withInput();
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        if ($order->status === Order::CANCELLED) {
            return back()->with('error', 'Order is cancelled. No further updates allowed.');
        }

        if ($order->isCompleted()) {
            return back()->with('error', 'Order already delivered.');
        }

        $nextStatus = $order->nextStage();

        if (! $nextStatus) {
            return back()->with('error', 'No further status available.');
        }

        $order->update(['status' => $nextStatus]);

        OrderActivity::create([
            'order_id'      => $order->id,
            'status'        => $nextStatus,
            'notes'         => $request->notes,
            'activity_time' => now(),
        ]);

        return back()->with('success', "Order status updated to: $nextStatus");
    }

    public function cancelOrder(Order $order)
    {
        if ($order->status === Order::CANCELLED || $order->status === 'Delivered') {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update(['status' => Order::CANCELLED]);

        OrderActivity::create([
            'order_id'      => $order->id,
            'status'        => Order::CANCELLED,
            'notes'         => 'Order cancelled',
            'activity_time' => now(),
        ]);

        return back()->with('success', 'Order successfully cancelled.');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // Delete order
        $order->delete();

        return redirect()
            ->back()
            ->with('success', 'Order deleted successfully.');
    }


    public function getStates($countryId)
    {
        return response()->json(
            State::where('country_id', $countryId)
                ->orderBy('name')
                ->get()
        );
    }

    /**
     * Get cities by state
     */
    public function getCities($stateId)
    {
        return response()->json(
            City::where('state_id', $stateId)
                ->orderBy('name')
                ->get()
        );
    }

    public function track($id)
    {
        $order = Order::with('driver')->findOrFail($id);

        return view('web_pages/orders-track', compact('order'));
    }

    public function orderhistory()
    {
        $orders = Order::latest()->get();

        foreach ($orders as $order) {

            // Delivered time (from activity or column)
            $delivered = \App\Models\OrderActivity::where('order_id', $order->id)
                ->where('status', '6')
                            ->latest('activity_time')
            ->value('activity_time');



            $order->delivered_at = $delivered;

            // SLA logic (example: within 30 mins)
            if ($delivered) {
                $minutes = \Carbon\Carbon::parse($order->created_at)
                    ->diffInMinutes($delivered);

                $order->sla_met = $minutes <= 30;
            } else {
                $order->sla_met = false;
            }

            // Temp compliance
            $order->temp_compliance = $order->temperature_logger ? false : true;

            $location = Location::where('driver_id', $order->driver_id)
            ->latest()
            ->first();

            $order->driver_latitude = $location->latitude ?? null;

            $order->driver_longitude = $location->longitude ?? null;
        }
        $temperatures = OrderTemperature::all();
        $facilities = Facilitie::all();
        return view('web_pages/order-history', compact('orders', 'facilities', 'temperatures'));
    }

    public function driverLocation($id)
    {
        $order = Order::findOrFail($id);

        // Get latest driver location
        $location = Location::where('driver_id', $order->driver_id)
            ->latest()
            ->first();

        return response()->json([
            'lat' => $location->latitude ?? $order->pickup_lat,
            'lng' => $location->longitude ?? $order->pickup_lng,
            'eta' => rand(5, 20)
        ]);
    }

    // public function downloadPod($id)
    // {
    //     $order = Order::findOrFail($id);

    //     // You can generate PDF OR simple download
    //     return view('pod.download', compact('order'));
    // }

    public function downloadPod($id)
{
    $order = Order::with([
        'user',
        'driver',
        'pickupFacility',
        'dropoffFacility',
        'itemType',
        'temperature',
        'service',
        'activities',
    ])->findOrFail($id);

    $deliveredAt = OrderActivity::where('order_id', $order->id)
        ->whereIn('status', [Order::STATUS_DELIVERED, Order::STATUS_COMPLETED])
        ->latest('activity_time')
        ->value('activity_time') ?? $order->delivered_at;

    $pdf = Pdf::loadView('pod.download', compact('order', 'deliveredAt'))
        ->setPaper('a4', 'portrait');

    $fileName = 'POD-' . ($order->order_number ?? $order->id) . '.pdf';

    return $pdf->download($fileName);
}

}
