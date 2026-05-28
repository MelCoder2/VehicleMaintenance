<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Vehicle listing is not used — redirects straight to the dashboard instead.
     */
    public function index(Request $request)
    {
        return redirect()->route('dashboard');
    }

    /**
     * Show the form for adding a new vehicle.
     */
    public function create()
    {
        return view('vehicles.create');
    }

    /**
     * Validate and store a new vehicle under the authenticated user.
     * Year is dynamically capped at one year ahead of the current year.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nickname'        => 'nullable|string|max:100',
            'make'            => 'required|string|max:100',
            'model'           => 'required|string|max:100',
            'year'            => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'plate_number'    => 'nullable|string|max:20',
            'color'           => 'nullable|string|max:50',
            'current_mileage' => 'required|integer|min:0',
        ]);

        $request->user()->vehicles()->create($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle added successfully!');
    }

    /**
     * Display a vehicle's details along with its paginated maintenance records and due services.
     *
     * FIX: Admins are now allowed to view any vehicle, not just their own.
     */
    public function show(Vehicle $vehicle)
    {
        // FIX: allow admins to view any vehicle
        abort_if($vehicle->user_id !== auth()->id() && !auth()->user()->is_admin, 403);

        // Fetch paginated maintenance records with their service type, sorted by most recent
        $records = $vehicle->maintenanceRecords()
            ->with('serviceType')
            ->latest('service_date')
            ->paginate(10);

        $dueServices = $vehicle->dueServices();

        return view('vehicles.show', compact('vehicle', 'records', 'dueServices'));
    }

    /**
     * Show the form for editing an existing vehicle.
     *
     * FIX: Admins are now allowed to edit any vehicle, not just their own.
     */
    public function edit(Vehicle $vehicle)
    {
        // FIX: allow admins to edit any vehicle
        abort_if($vehicle->user_id !== auth()->id() && !auth()->user()->is_admin, 403);
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Validate and apply updates to an existing vehicle.
     *
     * FIX: Admins are now allowed to update any vehicle, not just their own.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        // FIX: allow admins to update any vehicle
        abort_if($vehicle->user_id !== auth()->id() && !auth()->user()->is_admin, 403);

        $validated = $request->validate([
            'nickname'        => 'nullable|string|max:100',
            'make'            => 'required|string|max:100',
            'model'           => 'required|string|max:100',
            'year'            => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'plate_number'    => 'nullable|string|max:20',
            'color'           => 'nullable|string|max:50',
            'current_mileage' => 'required|integer|min:0',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle updated successfully!');
    }

    /**
     * Delete a vehicle. Accessible by the owner or an admin.
     * Uses a soft delete under the hood due to a model-level change.
     */
    public function destroy(Vehicle $vehicle)
    {
        abort_if($vehicle->user_id !== auth()->id() && !auth()->user()->is_admin, 403);
        $vehicle->delete(); // now a soft delete thanks to the model change

        return redirect()->route('dashboard')
            ->with('success', 'Vehicle removed.');
    }
}