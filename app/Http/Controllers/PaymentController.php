<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRecord;
use Illuminate\Http\Request;

class PaymentController extends Controller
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
     * Show the payment page for a specific maintenance record.
     * Aborts with 403 if the user is not the owner or admin.
     * Aborts with 422 if the record is already paid.
     */
    public function show(MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);
        abort_if($maintenance->isPaid(), 422, 'This record is already paid.');

        return view('payments.show', compact('maintenance'));
    }

    /**
     * Process the payment for a maintenance record.
     * Validates the payment method and optional reference number,
     * then marks the record as paid with a timestamp.
     * Redirects admin to the dashboard, and the vehicle owner to their vehicle page.
     */
    public function pay(Request $request, MaintenanceRecord $maintenance)
    {
        abort_if(!$this->isAdminOrOwner($maintenance), 403);

        $validated = $request->validate([
            'payment_method'    => 'required|in:cash,card,gcash,maya,bank_transfer,other',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        $maintenance->update([
            'payment_status'    => 'paid',
            'paid_at'           => now(),
            'payment_method'    => $validated['payment_method'],
            'payment_reference' => $validated['payment_reference'] ?? null,
        ]);

        // Redirect to admin dashboard if admin, otherwise to the vehicle's page
        return redirect()->route(
            auth()->user()->is_admin ? 'admin.dashboard' : 'vehicles.show',
            auth()->user()->is_admin ? [] : [$maintenance->vehicle_id]
        )->with('success', 'Payment recorded successfully!');
    }

    /**
     * Reverse a payment on a maintenance record (admin only).
     * Clears all payment-related fields and sets status back to unpaid.
     */
    public function unpay(MaintenanceRecord $maintenance)
    {
        abort_if(!auth()->user()->is_admin, 403);

        $maintenance->update([
            'payment_status'    => 'unpaid',
            'paid_at'           => null,
            'payment_method'    => null,
            'payment_reference' => null,
        ]);

        return redirect()->back()->with('success', 'Payment reversed.');
    }

    /**
     * Waive the payment for a maintenance record (admin only).
     * Marks the record as waived and sets the paid_at timestamp to now.
     */
    public function waive(MaintenanceRecord $maintenance)
    {
        abort_if(!auth()->user()->is_admin, 403);

        $maintenance->update([
            'payment_status' => 'waived',
            'paid_at'        => now(),
        ]);

        return redirect()->back()->with('success', 'Payment waived.');
    }
}