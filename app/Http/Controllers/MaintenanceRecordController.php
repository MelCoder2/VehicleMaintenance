<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use App\Models\ServiceType;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    /**
     * Check if the authenticated user is either an admin
     * or the owner of the vehicle tied to the maintenance record.
     */
    private function isAdminOrOwner(MaintenanceRecord $maintenance): bool
    {
        return auth()->user()->is_admin
            || $maintenance->vehicle->user_id === auth()->id();
    }

    /**
     * Show the form for logging a new maintenance record.
     * Fetches the user's vehicles, all service types, and an optional
     * pre-selected vehicle from the query string.
     */
    public function create(Request $request)
    {
        $vehicles        = $request->user()->vehicles()->get();
        $serviceTypes    = ServiceType::orderBy('name')->get();
        $selectedVehicle = $request->query('vehicle_id');

        return view('maintenance.create', compact('vehicles', 'serviceTypes', 'selectedVehicle'));
    }

    /**
     * Validate and store a new maintenance record.
     * If no cost is provided, it falls back to the service type's default price.
     * Also updates the vehicle's current mileage if the service mileage is higher.
     * New records are always initialized with a pending status and unpaid payment status.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id'           => 'required|exists:vehicles,id',
            'service_type_id'      => 'required|exists:service_types,id',
            'service_date'         => 'required|date',
            'mileage_at_service'   => 'required|integer|min:0',
            'cost'                 => 'nullable|numeric|min:0',
            'shop_name'            => 'nullable|string|max:150',
            'notes'                => 'nullable|string', 
            'next_service_date'    => 'nullable|date|after:service_date',
            'next_service_mileage' => 'nullable|integer|min:0',
        ]);

        $vehicle = $request->user()->vehicles()->findOrFail($validated['vehicle_id']);

        // Fall back to the service type's default price if no cost was provided
        if (empty($validated['cost'])) {
            $serviceType       = ServiceType::find($validated['service_type_id']);
            $validated['cost'] = $serviceType->price;
        }

        // Keep the vehicle's mileage up to date if this service was done at a higher mileage
        if ($validated['mileage_at_service'] > $vehicle->current_mileage) {
            $vehicle->update(['current_mileage' => $validated['mileage_at_service']]);
        }

        MaintenanceRecord::create(array_merge($validated, [
            'status'         => 'pending',
            'payment_status' => 'unpaid',
        ]));

        return redirect()->route('vehicles.show', $validated['vehicle_id'])
            ->with('success', 'Service logged!');
    }

    /**
     * Show the form for editing an existing maintenance record.
     * Only accessible by the record owner or an admin.
     */
    public function edit(MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);

        $serviceTypes = ServiceType::orderBy('name')->get();

        return view('maintenance.edit', compact('maintenance', 'serviceTypes'));
    }

    /**
     * Validate and apply updates to an existing maintenance record.
     * Only accessible by the record owner or an admin.
     */
    public function update(Request $request, MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);

        $validated = $request->validate([
            'service_type_id'      => 'required|exists:service_types,id',
            'service_date'         => 'required|date',
            'mileage_at_service'   => 'required|integer|min:0',
            'cost'                 => 'nullable|numeric|min:0',
            'shop_name'            => 'nullable|string|max:150',
            'notes'                => 'nullable|string',
            'next_service_date'    => 'nullable|date|after:service_date',
            'next_service_mileage' => 'nullable|integer|min:0',
        ]);

        $maintenance->update($validated);

        return redirect()->route('vehicles.show', $maintenance->vehicle_id)
            ->with('success', 'Record updated successfully!');
    }

    /**
     * Delete a maintenance record.
     * Stores the vehicle ID before deletion so we can redirect back to the vehicle page.
     * Only accessible by the record owner or an admin.
     */
    public function destroy(MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);

        // Store vehicle ID before deletion since it won't be accessible after
        $vehicleId = $maintenance->vehicle_id;
        $maintenance->delete();

        return redirect()->route('vehicles.show', $vehicleId)
            ->with('success', 'Record deleted.');
    }

    /**
     * Transition a maintenance record from pending → in_progress.
     *
     * FIX: allow owner too (not just admin) so users can track their own work.
     * Previously used abort_if() which would crash with a 422 — now redirects gracefully instead.
     */
    public function inProgress(MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);

        // BEFORE: abort_if(!$maintenance->isPending(), 422, 'Service is not in pending state.');
        // AFTER: redirect gracefully instead of crashing
        if (!$maintenance->isPending()) {
            return redirect()->back()->with('info', 'Service is already in progress or completed.');
        }

        $maintenance->update(['status' => 'in_progress']);

        return redirect()->back()->with('success', 'Service marked as in progress.');
    }

    /**
     * Transition a maintenance record from in_progress → completed.
     * Records the completion timestamp and redirects to the payment page if still unpaid.
     *
     * Previously used abort_if() for state checks — now redirects gracefully instead.
     */
    public function complete(Request $request, MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);

        // BEFORE: abort_if($maintenance->isCompleted(), 422, ...)
        // AFTER: same deal, redirect gracefully
        if ($maintenance->isCompleted()) {
            return redirect()->back()->with('info', 'Service is already completed.');
        }

        if (!$maintenance->isInProgress()) {
            return redirect()->back()->with('info', 'Service must be in progress before completing.');
        }

        $maintenance->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);

        // If payment hasn't been recorded yet, redirect to the payment page
        if ($maintenance->isUnpaid()) {
            return redirect()->route('payments.show', $maintenance)
                ->with('info', 'Service completed! Now record the payment.');
        }

        return redirect()->back()->with('success', 'Service marked as completed!');
    }
}