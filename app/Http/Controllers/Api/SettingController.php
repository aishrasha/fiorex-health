<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;


class SettingController extends Controller
{
     public function store(Request $request)
    {
        $request->validate([
            'base_fare'       => 'required|numeric',
            'price_per_km'    => 'required|numeric',
            'minimum_charge'  => 'required|numeric',
            'fuel_surcharge'  => 'required|numeric',
        ]);

        $settings = Setting::first();

        if (!$settings) {
            $settings = Setting::create($request->all());
        } else {
            $settings->update($request->all());
        }

        return response()->json([
            'status' => true,
            'message' => 'Settings saved successfully',
            'data' => $settings
        ]);
    }


    public function index()
    {
        $settings = Setting::all();  // returns all rate rows

        return response()->json([
            'status' => true,
            'message' => 'Settings fetched successfully',
            'data' => $settings
        ]);
    }
}
