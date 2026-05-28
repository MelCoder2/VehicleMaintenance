<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'vehicle_id',
        'service_type_id',
        'service_date',
        'mileage_at_service',
        'cost',
        'shop_name',
        'notes',
        'next_service_date',
        'next_service_mileage',
        'status',
        'completed_at',
        'payment_status',
        'paid_at',
        'payment_method',
        'payment_reference',
    ];

    protected $casts = [
        'service_date'      => 'date',
        'next_service_date' => 'date',
        'completed_at'      => 'datetime',
        'paid_at'           => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────
    public function vehicle()     { return $this->belongsTo(Vehicle::class); }
    public function serviceType() { return $this->belongsTo(ServiceType::class); }

    // ── Status scopes ──────────────────────────────────────
    public function scopePending($query)    { return $query->where('status', 'pending'); }
    public function scopeInProgress($query) { return $query->where('status', 'in_progress'); }
    public function scopeCompleted($query)  { return $query->where('status', 'completed'); }

    // ── Payment scopes ─────────────────────────────────────
    public function scopePaid($query)   { return $query->where('payment_status', 'paid'); }
    public function scopeUnpaid($query) { return $query->where('payment_status', 'unpaid'); }
    public function scopeWaived($query) { return $query->where('payment_status', 'waived'); }

    // ── Status helpers ─────────────────────────────────────
    public function isPending():    bool { return $this->status === 'pending'; }
    public function isInProgress(): bool { return $this->status === 'in_progress'; }
    public function isCompleted():  bool { return $this->status === 'completed'; }

    // ── Payment helpers ────────────────────────────────────
    public function isPaid():   bool { return $this->payment_status === 'paid'; }
    public function isUnpaid(): bool { return $this->payment_status === 'unpaid'; }
    public function isWaived(): bool { return $this->payment_status === 'waived'; }

    // ── Labels & colors for UI ─────────────────────────────
    public function statusLabel(): string
    {
        return match($this->status) {
            'in_progress' => 'In Progress',
            'completed'   => 'Completed',
            default       => 'Pending',
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'in_progress' => '#fbbf24',
            'completed'   => '#4ade80',
            default       => '#60a5fa',
        };
    }

    public function paymentStatusLabel(): string
    {
        return match($this->payment_status) {
            'paid'   => 'Paid',
            'waived' => 'Waived',
            default  => 'Unpaid',
        };
    }

    public function paymentStatusColor(): string
    {
        return match($this->payment_status) {
            'paid'   => '#4ade80',
            'waived' => '#fbbf24',
            default  => '#f87171',
        };
    }

    // Add these two methods to the model

public function isOverdueByDate(): bool
{
    return $this->next_service_date && $this->next_service_date->isPast();
}

public function isOverdueByMileage(): bool
{
    return $this->next_service_mileage
        && $this->vehicle
        && $this->next_service_mileage <= $this->vehicle->current_mileage;
}

}