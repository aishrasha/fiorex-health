<?php

namespace App\Http\Controllers;

use App\Models\Facilitie;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function facilities_list()
    {
        $pickupFacilities = Facilitie::where('type', 'pickup')->get();
        $dropoffFacilities = Facilitie::where('type', 'dropoff')->get();

        return view('web_pages.facilities-list', compact('pickupFacilities', 'dropoffFacilities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'type' => 'required',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $facility = new Facilitie();

        $facility->name = $request->name;
        $facility->address = $request->address;
        $facility->type = $request->type;

        // OPTIONAL FIELDS (SAFE)
        $facility->departments = $request->departments;
        $facility->temp_requirement = $request->temp_requirement;
        $facility->service_type = $request->service_type;

        // ✅ LATITUDE & LONGITUDE
        $facility->latitude = $request->latitude;
        $facility->longitude = $request->longitude;

        // ✅ SAVE
        $facility->save();

        return redirect()->back()->with('success', 'Facility Added');
    }

    public function edit($id)
    {
        $facility = Facilitie::findOrFail($id);
        return response()->json($facility);
    }

    public function update(Request $request, $id)
    {
        // ✅ VALIDATION
        $request->validate([
            'name'      => 'required|string|max:255',
            'address'   => 'required|string',
            'type'      => 'required|in:pickup,dropoff',

            // ✅ LAT LONG
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // ✅ FIND RECORD
        $facility = Facilitie::findOrFail($id);

        // ✅ STEP-BY-STEP UPDATE
        $facility->name = $request->name;
        $facility->address = $request->address;
        $facility->type = $request->type;

        // OPTIONAL FIELDS
        $facility->departments = $request->departments;
        $facility->temp_requirement = $request->temp_requirement;
        $facility->service_type = $request->service_type;

        // ✅ LAT LONG UPDATE
        $facility->latitude = $request->latitude;
        $facility->longitude = $request->longitude;

        // ✅ SAVE
        $facility->save();

        return redirect()->back()->with('success', 'Facility Updated');
    }

    public function destroy($id)
    {
        Facilitie::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Facility Deleted');
    }
}
