<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ── Stats ──────────────────────────────────────────────────────
        // Numbers shown on the 4 stat cards at the top of the admin dashboard
        $stats = [
            // Count only non-admin users (excludes admin accounts from total)
            'total_users'    => User::where('is_admin', false)->count(),

            // All vehicles across all users
            'total_vehicles' => Vehicle::count(),

            // All maintenance records ever logged
            'total_services' => MaintenanceRecord::count(),

            // Sum of cost on records with payment_status = 'paid'
            'total_revenue'  => MaintenanceRecord::paid()->sum('cost'),

            // Sum of cost on records with payment_status = 'unpaid' (shown in the alert banner)
            'pending_payments' => MaintenanceRecord::unpaid()->sum('cost'),

            // Count of unpaid records (used to decide whether to show the alert banner)
            'unpaid_count'     => MaintenanceRecord::unpaid()->count(),
        ];

        // ── Recent Users ───────────────────────────────────────────────
        // 5 most recently registered non-admin users for the Recent Users panel
        // withCount('vehicles') adds a vehicles_count property to each user
        // the nested with() eager loads their vehicles with record counts attached
        $recentUsers = User::where('is_admin', false)
            ->withCount('vehicles')
            ->with(['vehicles' => fn($q) => $q->withCount('maintenanceRecords')])
            ->latest()
            ->take(5)
            ->get();

        // ── Recent Services ────────────────────────────────────────────
        // Records that still need admin action — shown in the Recent Services panel
        // Includes:
        //   - pending records (not started yet)
        //   - in_progress records (currently being worked on)
        //   - completed but unpaid records (done but payment not recorded)
        // Excludes completed + paid/waived records since those need no action
        $recentServices = MaintenanceRecord::with(['vehicle.user', 'serviceType'])
            ->where(function ($q) {
                $q->whereIn('status', ['pending', 'in_progress'])
                  ->orWhere(function ($q2) {
                      $q2->where('status', 'completed')
                         ->where('payment_status', 'unpaid');
                  });
            })
            ->latest('service_date')
            ->take(8)
            ->get();

        // ── Pending Payments ───────────────────────────────────────────
        // Up to 10 unpaid records ordered by most recent service date
        // Separate from $recentServices — used if you want a dedicated
        // payments panel or need to reference unpaid records elsewhere in the view
        $pendingPayments = MaintenanceRecord::with(['vehicle.user', 'serviceType'])
            ->unpaid()
            ->latest('service_date')
            ->take(10)
            ->get();

        // Pass everything to the admin dashboard view
        return view('admin.dashboard', compact(
            'stats', 'recentUsers', 'recentServices', 'pendingPayments'
        ));
    }
}