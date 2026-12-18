<?php

namespace App\Http\Controllers;

use App\Models\OrderDelivery;
use App\Models\OrderIndustry;
use App\Models\OrderItemType;
use App\Models\OrderService;
use App\Models\Facilitie;
use App\Models\Country;
use App\Models\OrderTemperature;

class CreateOrder extends Controller
{
    public function createorder()
    {
        $industries         = OrderIndustry::all();
        $services           = OrderService::all();
        $itemTypes          = OrderItemType::all();
        $temperatureOptions = OrderTemperature::all();
        $deliveryOptions    = OrderDelivery::all();
        $countries = Country::all();
        $pickupFacilities = Facilitie::where('type', 'pickup')->get();
        $dropoffFacilities = Facilitie::where('type', 'dropoff')->get(); // or != pickup

        return view('web_pages.create_order', compact(
            'industries',
            'services',
            'itemTypes',
            'temperatureOptions',
            'deliveryOptions',
            'pickupFacilities',
            'dropoffFacilities',
            'countries' // ✅ ADD THIS

        ));
    }
}
