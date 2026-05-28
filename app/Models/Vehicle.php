<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use SoftDeletes; // ← ADD THIS (requires migration below)

    protected $fillable = [
        'user_id', 'nickname', 'make', 'model',
        'year', 'plate_number', 'color', 'current_mileage',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function latestRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class)
            ->with('serviceType')
            ->latest('service_date');
    }

    public function dueServices()
    {
        return $this->maintenanceRecords()
            ->with('serviceType')
            ->where('status', '!=', 'completed') // FIX: was whereNull('completed_at')
            ->where(function ($query) {
                $query->where('next_service_date', '<=', now()->addDays(30))
                      ->orWhere('next_service_mileage', '<=', $this->current_mileage + 500);
            })
            ->latest('service_date')
            ->get()
            ->unique('service_type_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->nickname ?? "{$this->year} {$this->make} {$this->model}";
    }
}