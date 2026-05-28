<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = $request->user()
            ->vehicles()
            ->with(['maintenanceRecords.serviceType'])
            ->get();

        // Collect all due/overdue services across all vehicles
        $dueServices = $vehicles->flatMap(function ($vehicle) {
            return $vehicle->dueServices()->map(function ($record) use ($vehicle) {
                $record->vehicle_display = $vehicle->display_name;
                return $record;
            });
        });

        // Recent records across all vehicles (last 5)
        $recentRecords = $request->user()
            ->vehicles()
            ->with(['maintenanceRecords' => fn($q) => $q->with('serviceType')->latest('service_date')->limit(5)])
            ->get()
            ->flatMap(fn($v) => $v->maintenanceRecords)
            ->sortByDesc('service_date')
            ->take(5);

        return view('dashboard', compact('vehicles', 'dueServices', 'recentRecords'));
    }
}