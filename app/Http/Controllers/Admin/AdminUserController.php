<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)
            ->withCount('vehicles')
            ->withCount('maintenanceRecords')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load([
            'vehicles.maintenanceRecords.serviceType'
        ]);

        $totalSpent = $user->maintenanceRecords()->sum('cost');

        return view('admin.users.show', compact('user', 'totalSpent'));
    }
}