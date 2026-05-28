<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Illuminate\Http\Request;

class AdminServiceTypeController extends Controller
{
    /**
     * Display a list of all service types, ordered alphabetically by name.
     */
    public function index()
    {
        $serviceTypes = ServiceType::orderBy('name')->get();
        return view('admin.service-types.index', compact('serviceTypes'));
    }

    /**
     * Show the form for creating a new service type.
     */
    public function create()
    {
        return view('admin.service-types.create');
    }

    /**
     * Validate and store a newly created service type in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:100|unique:service_types,name',
            'description'    => 'nullable|string',
            'interval_miles' => 'nullable|integer|min:0',
            'interval_days'  => 'nullable|integer|min:0',
            'price'          => 'required|numeric|min:0',
        ]);

        ServiceType::create($validated);

        return redirect()->route('admin.service-types.index')
            ->with('success', 'Service type created!');
    }

    /**
     * Show the form for editing an existing service type.
     */
    public function edit(ServiceType $serviceType)
    {
        return view('admin.service-types.edit', compact('serviceType', 'serviceTypes'));
    }

    /**
     * Validate and update the specified service type in the database.
     * The unique rule ignores the current record to allow saving without changing the name.
     */
    public function update(Request $request, ServiceType $serviceType)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:100|unique:service_types,name,' . $serviceType->id,
            'description'    => 'nullable|string',
            'interval_miles' => 'nullable|integer|min:0',
            'interval_days'  => 'nullable|integer|min:0',
            'price'          => 'required|numeric|min:0',
        ]);

        $serviceType->update($validated);

        return redirect()->route('admin.service-types.index')
            ->with('success', 'Service type updated!');
    }

    /**
     * Delete the specified service type from the database.
     */
    public function destroy(ServiceType $serviceType)
    {
        $serviceType->delete();

        return redirect()->route('admin.service-types.index')
            ->with('success', 'Service type deleted.');
    }
}