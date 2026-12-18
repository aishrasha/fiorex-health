<?php

namespace App\Http\Controllers;

use App\Models\RecurringRoute;
use App\Models\Facilitie;
use App\Models\OrderTemperature;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RecurringRouteController extends Controller
{
    public function routes()
    {
        $routes = RecurringRoute::latest()->get();
        $facilities = Facilitie::all();
        $temperatures = OrderTemperature::all();
        return view('web_pages/routes', compact('routes', 'facilities', 'temperatures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'facility_id'       => 'required',
            'pickup_time'       => 'required',
            'days'              => 'required|array',
            'drop_location'     => 'required',
            'temperature_type'  => 'required',
            'sla'               => 'required|numeric',
        ]);

        $days = implode(',', $request->days);

        $selectedDays = $request->days;

        $map = [
            'Sun' => 0,
            'Mon' => 1,
            'Tue' => 2,
            'Wed' => 3,
            'Thu' => 4,
            'Fri' => 5,
            'Sat' => 6,
        ];

        $todayNumber = now()->dayOfWeek;

        $nextRun = null;

        // If today selected → today
        foreach ($selectedDays as $day) {
            if ($map[$day] == $todayNumber) {
                $nextRun = now()->format('Y-m-d');
                break;
            }
        }

        // Else find next selected day
        if (!$nextRun) {

            for ($i = 1; $i <= 7; $i++) {

                $checkDay = now()->copy()->addDays($i)->dayOfWeek;

                foreach ($selectedDays as $day) {

                    if ($map[$day] == $checkDay) {
                        $nextRun = now()->copy()->addDays($i)->format('Y-m-d');
                        break 2;
                    }
                }
            }
        }

        RecurringRoute::create([
            'facility_id'       => $request->facility_id,
            'facility_name'     => Facilitie::find($request->facility_id)->name,
            // 'pickup_time'       => $request->pickup_time,
            'pickup_time' => \Carbon\Carbon::createFromFormat(
                'h:i A',
                $request->pickup_time
            )->format('H:i:s'),
            'days'              => $days,
            'drop_location'     => $request->drop_location,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'temperature_type'  => $request->temperature_type,
            'sla'               => $request->sla,
            'next_run_date'     => $nextRun,
            'status'            => 'active'
        ]);

        return back()->with('success', 'Recurring Route Created Successfully!');
    }

    /**
     * Pause Route
     */
    public function pause($id)
    {
        $route = RecurringRoute::findOrFail($id);
        $route->status = 'paused';
        $route->save();

        return back()->with('success', 'Route Paused');
    }

    /**
     * Cancel Route
     */
    public function cancel($id)
    {
        $route = RecurringRoute::findOrFail($id);
        $route->status = 'cancelled';
        $route->save();

        return back()->with('success', 'Route Cancelled');
    }

    /**
     * Edit Route
     */
    public function edit($id)
    {
        $route = RecurringRoute::findOrFail($id);
        $facilities = Facilitie::all();

        return view('recurring_routes.edit', compact('route', 'facilities'));
    }

    /**
     * Update Route
     */
    // public function update(Request $request, $id)
    // {
    //     $route = RecurringRoute::findOrFail($id);

    //     $route->update([
    //         'pickup_time' => $request->pickup_time,
    //         'days' => implode(',', $request->days),
    //         'drop_location' => $request->drop_location,
    //         'temperature_type' => $request->temperature_type,
    //         'sla' => $request->sla,
    //     ]);
    //      return back()->with('success', 'Recurring Route Updated Successfully!');
    // }

    public function update(Request $request, $id)
{
    $request->validate([
        'facility_id'       => 'required',
        'pickup_time'       => 'required',
        'days'              => 'required|array',
        'drop_location'     => 'required',
        'temperature_type'  => 'required',
        'sla'               => 'required|numeric',
    ]);

    $route = RecurringRoute::findOrFail($id);

    $pickupTime = Carbon::createFromFormat(
        'h:i A',
        $request->pickup_time
    )->format('H:i:s');

    $route->update([
        'facility_id'       => $request->facility_id,
        'facility_name'     => Facilitie::find($request->facility_id)->name,
        'pickup_time'       => $pickupTime,
        'days'              => implode(',', $request->days),
        'drop_location'     => $request->drop_location,
        'latitude'          => $request->latitude,
        'longitude'         => $request->longitude,
        'temperature_type'  => $request->temperature_type,
        'sla'               => $request->sla,
    ]);

    return back()->with('success', 'Recurring Route Updated Successfully!');
}

}
