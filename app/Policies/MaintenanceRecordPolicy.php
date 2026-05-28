<?php

namespace App\Policies;

use App\Models\MaintenanceRecord;
use App\Models\User;

class MaintenanceRecordPolicy
{
    public function update(User $user, MaintenanceRecord $record): bool
    {
        return $user->id === $record->vehicle->user_id;
    }

    public function delete(User $user, MaintenanceRecord $record): bool
    {
        return $user->id === $record->vehicle->user_id;
    }
}