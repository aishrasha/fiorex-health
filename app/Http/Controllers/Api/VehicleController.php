<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
     /**
     * Get all vehicles
     */
    public function index()
    {
        return response()->json(Vehicle::with('assignedDriver')->get());
    }

    /**
     * Show single vehicle
     */
    public function show($id)
    {
        $vehicle = Vehicle::with('assignedDriver')->find($id);

        return $vehicle
            ? response()->json($vehicle)
            : response()->json(['error' => 'Vehicle not found'], 404);
    }

    /**
     * Store new vehicle
     */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_name'       => 'required|string|max:255',
            'vehicle_number'     => 'required|string|max:50|unique:vehicles,vehicle_number',
            'vehicle_type'       => 'required|string',
            'manufacturer'       => 'required|string',
            'vehicle_model'      => 'nullable|string',
            'vehicle_color'      => 'nullable|string',
            'year'               => 'required|integer|min:1990|max:' . date('Y'),
            'current_km'         => 'nullable|integer',
            'assigned_driver_id' => 'nullable|exists:drivers,id',
            'notes'              => 'nullable|string',
            'status'             => 'required|string',
            'vehicle_picture'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload image if exists
        $filePath = $request->hasFile('vehicle_picture')
            ? $request->file('vehicle_picture')->store('vehicles', 'public')
            : null;

        // Create vehicle using individual fields
        $vehicle = Vehicle::create([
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
            'vehicle_picture'    => $filePath,
        ]);

        return response()->json([
            'message' => 'Vehicle added successfully!',
            'data'    => $vehicle,
        ], 201);
    }

    /**
     * Update vehicle
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::find($id);

        if (!$vehicle) {
            return response()->json(['error' => 'Vehicle not found'], 404);
        }

        $request->validate([
            'vehicle_name'       => 'required|string|max:255',
            'vehicle_number'     => "required|string|max:50|unique:vehicles,vehicle_number,$id",
            'vehicle_type'       => 'required|string',
            'manufacturer'       => 'required|string',
            'vehicle_model'      => 'nullable|string',
            'vehicle_color'      => 'nullable|string',
            'year'               => 'required|integer|min:1990|max:' . date('Y'),
            'current_km'         => 'nullable|integer',
            'assigned_driver_id' => 'nullable|exists:drivers,id',
            'notes'              => 'nullable|string',
            'status'             => 'required|string',
            'vehicle_picture'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Store image if new uploaded
        $filePath = $vehicle->vehicle_picture;

        if ($request->hasFile('vehicle_picture')) {
            if ($vehicle->vehicle_picture && Storage::disk('public')->exists($vehicle->vehicle_picture)) {
                Storage::disk('public')->delete($vehicle->vehicle_picture);
            }

            $filePath = $request->file('vehicle_picture')->store('vehicles', 'public');
        }

        // Update values manually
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
            'vehicle_picture'    => $filePath,
        ]);

        return response()->json([
            'message' => 'Vehicle updated successfully!',
            'data'    => $vehicle,
        ]);
    }

    /**
     * Delete vehicle
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::find($id);

        if (!$vehicle) {
            return response()->json(['error' => 'Vehicle not found'], 404);
        }

        if ($vehicle->vehicle_picture) {
            Storage::disk('public')->delete($vehicle->vehicle_picture);
        }

        $vehicle->delete();

        return response()->json(['message' => 'Vehicle deleted successfully.']);
    }
}
