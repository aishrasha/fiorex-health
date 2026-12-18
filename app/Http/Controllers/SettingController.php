<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;


class SettingController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'pricing_type'       => 'required|in:FIXED,DISTANCE,INCREMENTAL',
            // 'commission_percent' => 'required|numeric|min:0|max:100',
            'driver_percent'     => 'required|numeric|min:0|max:100',
        ]);

        $pricingConfig = $this->preparePricingConfig($request);

        $setting = Setting::create([
            'pricing_type'       => $request->pricing_type,
            'pricing_config'     => $pricingConfig,
            // 'commission_percent' => $request->commission_percent,
            'driver_percent'     => $request->driver_percent,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Setting saved successfully',
            'data'    => $setting
        ]);
    }


    public function index(Request $request)
    {
        $distance = (float) $request->distance;

        if (!$distance) {
            return response()->json([
                'status'  => false,
                'message' => 'Distance is required'
            ]);
        }

        $setting = Setting::latest()->first();

        if (!$setting) {
            return response()->json([
                'status'  => false,
                'message' => 'Pricing setting not found'
            ]);
        }

        $config = is_array($setting->pricing_config)
            ? $setting->pricing_config
            : json_decode($setting->pricing_config, true);

        $price = 0;

        // FIXED
        if ($setting->pricing_type == 'FIXED') {
            $price = $config['rate'] ?? 0;
        }

        // DISTANCE
        if ($setting->pricing_type == 'DISTANCE') {

            foreach ($config['slabs'] ?? [] as $slab) {

                if (
                    $distance >= $slab['from_distance'] &&
                    $distance <= $slab['to_distance']
                ) {
                    $price = $slab['rate'];
                    break;
                }
            }
        }

        // INCREMENTAL
        if ($setting->pricing_type == 'INCREMENTAL') {

            $baseDistance = $config['base_distance'] ?? 0;
            $baseRate = $config['base_rate'] ?? 0;
            $extraRate = $config['extra_rate_per_km'] ?? 0;

            if ($distance <= $baseDistance) {
                $price = $baseRate;
            } else {

                $extraKm = $distance - $baseDistance;

                $price = $baseRate +
                    ($extraKm * $extraRate);
            }
        }

        return response()->json([
            'status'  => true,
            'message' => 'Pricing fetched successfully',
            'data'    => [
                'distance' => $distance,
                'price'    => round($price, 2),
                'pricing_type' => $setting->pricing_type,
                // 'commission_percent' =>
                // $setting->commission_percent,
                'driver_percent' =>
                $setting->driver_percent
            ]
        ]);
    }

    public function settings()
    {
        $settings = Setting::latest()->get();
        return view('web_pages.settings', compact('settings'));
    }



    public function storedata(Request $request)
    {
        $request->validate([
            'pricing_type'       => 'required',
            // 'commission_percent' => 'required|numeric',
            'driver_percent'     => 'required|numeric',
        ]);

        Setting::create([
            'pricing_type'       => $request->pricing_type,
            'pricing_config'     =>
            $this->preparePricingConfig($request),
            // 'commission_percent' =>
            // $request->commission_percent,
            'driver_percent'     =>
            $request->driver_percent,
        ]);

        return redirect()
            ->route('settings')
            ->with(
                'success',
                'Setting Created Successfully'
            );
    }


    public function update(
        Request $request,
        $id
    ) {
        $setting = Setting::findOrFail($id);

        $request->validate([
            'pricing_type'       => 'required',
            // 'commission_percent' => 'required|numeric',
            'driver_percent'     => 'required|numeric',
        ]);

        $setting->update([
            'pricing_type'       =>
            $request->pricing_type,

            'pricing_config'     =>
            $this->preparePricingConfig($request),

            // 'commission_percent' =>
            //     $request->commission_percent,

            'driver_percent'     =>
            $request->driver_percent,
        ]);

        return redirect()
            ->route('settings')
            ->with(
                'success',
                'Setting Updated Successfully'
            );
    }



    public function destroy($id)
    {
        $setting = Setting::findOrFail($id);

        $setting->delete();

        return redirect()
            ->route('settings')
            ->with('success', 'Setting Deleted Successfully');
    }

    private function preparePricingConfig($request)
    {
        if ($request->pricing_type == 'FIXED') {

            return [
                'rate' => $request->rate
            ];
        }

        if ($request->pricing_type == 'DISTANCE') {

            return [
                'slabs' => $request->slabs ?? []
            ];
        }

        if ($request->pricing_type == 'INCREMENTAL') {

            return [
                'base_distance' =>
                $request->base_distance,

                'base_rate' =>
                $request->base_rate,

                'extra_rate_per_km' =>
                $request->extra_rate_per_km,
            ];
        }

        return [];
    }
}
