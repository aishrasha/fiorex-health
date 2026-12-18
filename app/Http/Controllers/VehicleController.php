<?php
namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class VehicleController extends Controller
{
    public function newdata()
    {

        return view('web_pages/newdata');
    }

    public function addVehicle()
    {
        $drivers = Driver::whereDoesntHave('vehicle')->get();
        return view('web_pages/add-vehicle', compact('drivers'));
    }

    public function vehicles()
    {
         $vehicles = Vehicle::with('assignedDriver')->get();
        return view('web_pages/vehicles', compact('vehicles'));
    }

    public function store(Request $request)
    {
        Log::info($request->all());
        $request->validate([
            'vehicle_name'       => 'required|string|max:255',
            'vehicle_number'     => 'required|string|max:50|unique:vehicles,vehicle_number',
            'vehicle_type'       => 'required|string',
            'manufacturer'       => 'required|string',
            'vehicle_model'      => 'nullable|string',
            'vehicle_color'      => 'nullable|string',
            'year'               => 'required|integer|min:1990|max:' . date('Y'),
            'current_km'         => 'nullable|integer',
            'notes'              => 'nullable|string',
            'assigned_driver_id' => 'nullable|exists:drivers,id',
            'status'             => 'required|string',
            'vehicle_picture'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Image Upload
        $filePath = null;
        if ($request->hasFile('vehicle_picture')) {
            $filePath = $request->file('vehicle_picture')->store('vehicles', 'public');
        }

        // Manual Insert
        Vehicle::create([
            'vehicle_name'       => $request->vehicle_name,
            'vehicle_number'     => $request->vehicle_number,
            'vehicle_type'       => $request->vehicle_type,
            'manufacturer'       => $request->manufacturer,
            'vehicle_model'      => $request->vehicle_model,
            'vehicle_color'      => $request->vehicle_color,
            'year'               => $request->year,
            'current_km'         => $request->current_km,
            'assigned_driver_id' => $request->assigned_driver_id,
            'notes'              => $request->notes,
            'status'             => $request->status,
            'vehicle_picture'    => $filePath, // <-- 🔥 STORED HERE
        ]);

        // return redirect()->back()->with('success', '🚚 Vehicle added successfully!');
        return redirect()->route('vehicles')->with('success', '🚚 Vehicle added successfully!');

    }

    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        // Show driver list, including the already assigned one
        $drivers = Driver::whereDoesntHave('vehicle')
            ->orWhere('id', $vehicle->assigned_driver_id)
            ->get();

        return view('web_pages.vehicle-edit', compact('vehicle', 'drivers'));
    }

    /**
     * Update vehicle
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $request->validate([
            'vehicle_name'       => 'required|string|max:255',
            'vehicle_number'     => "required|string|max:50|unique:vehicles,vehicle_number,$id",
            'vehicle_type'       => 'required|string',
            'manufacturer'       => 'required|string',
            'vehicle_model'      => 'nullable|string',
            'vehicle_color'      => 'nullable|string',
            'year'               => 'required|integer|min:1990|max:' . date('Y'),
            'current_km'         => 'nullable|integer',
            'notes'              => 'nullable|string',
            'assigned_driver_id' => 'nullable|exists:drivers,id',
            'status'             => 'required|string',
            'vehicle_picture'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

                                               // 🔥 Upload new image if exists
        $filePath = $vehicle->vehicle_picture; // keep old image if no new one uploaded

        if ($request->hasFile('vehicle_picture')) {

            // Delete old image if exists
            if ($vehicle->vehicle_picture && Storage::disk('public')->exists($vehicle->vehicle_picture)) {
                Storage::disk('public')->delete($vehicle->vehicle_picture);
            }

            // Store new one
            $filePath = $request->file('vehicle_picture')->store('vehicles', 'public');
        }

        // 🔥 Manual update format (same style as store)
        $vehicle->update([
            'vehicle_name'       => $request->vehicle_name,
            'vehicle_number'     => $request->vehicle_number,
            'vehicle_type'       => $request->vehicle_type,
            'manufacturer'       => $request->manufacturer,
            'vehicle_model'      => $request->vehicle_model,
            'vehicle_color'      => $request->vehicle_color,
            'year'               => $request->year,
            'current_km'         => $request->current_km,
            'assigned_driver_id' => $request->assigned_driver_id,
            'notes'              => $request->notes,
            'status'             => $request->status,
            'vehicle_picture'    => $filePath, // 🔥 Always saved here
        ]);

       return redirect()->route('vehicles')->with('success', 'Vehicle updated successfully.');

    }

    /**
     * Delete vehicle
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();

        return back()->with('success', 'Vehicle deleted successfully.');
    }
}
